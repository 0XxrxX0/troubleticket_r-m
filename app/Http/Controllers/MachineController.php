<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Machine;
use App\Models\Plant;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MachineController extends Controller
{
    public function index(Request $request)
    {
        $query = Machine::with(['plant', 'department'])->withCount(['tickets', 'activeTickets']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('asset_code', 'LIKE', "%{$s}%")
                  ->orWhere('line_area', 'LIKE', "%{$s}%");
            });
        }

        if ($request->filled('plant_id')) {
            $query->where('plant_id', $request->plant_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $machines = $query->paginate(10)->withQueryString();
        $plants = Plant::where('is_active', true)->get();

        // Data Teknisi & Staff for the lower table
        $userQuery = \App\Models\User::with(['plant', 'department']);
        if ($request->filled('search_user')) {
            $su = $request->search_user;
            $userQuery->where(function ($q) use ($su) {
                $q->where('name', 'LIKE', "%{$su}%")
                  ->orWhere('nik', 'LIKE', "%{$su}%")
                  ->orWhere('username', 'LIKE', "%{$su}%");
            });
        }
        $technicians = $userQuery->whereIn('role', ['technician', 'operator'])->take(10)->get();

        return view('machines.index', compact('machines', 'plants', 'technicians'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $plants = Plant::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();

        return view('machines.create', compact('plants', 'departments'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'asset_code' => 'required|string|unique:machines,asset_code',
            'name' => 'required|string',
            'category' => 'nullable|string',
            'plant_id' => 'required|exists:plants,id',
            'department_id' => 'nullable|exists:departments,id',
            'line_area' => 'nullable|string',
            'specific_location' => 'nullable|string',
            'status' => 'required|in:operational,under_maintenance,breakdown,inactive',
        ]);

        $machine = Machine::create($request->all());

        AuditLog::log('create_machine', $machine, null, $machine->toArray(), 'Penambahan data mesin baru');

        return redirect()->route('machines.index')->with('success', "Mesin {$machine->name} ({$machine->asset_code}) berhasil ditambahkan!");
    }

    public function edit(Machine $machine)
    {
        $this->authorizeAdmin();
        $plants = Plant::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();

        return view('machines.edit', compact('machine', 'plants', 'departments'));
    }

    public function update(Request $request, Machine $machine)
    {
        $this->authorizeAdmin();

        $request->validate([
            'asset_code' => "required|string|unique:machines,asset_code,{$machine->id}",
            'name' => 'required|string',
            'category' => 'nullable|string',
            'plant_id' => 'required|exists:plants,id',
            'department_id' => 'nullable|exists:departments,id',
            'line_area' => 'nullable|string',
            'specific_location' => 'nullable|string',
            'status' => 'required|in:operational,under_maintenance,breakdown,inactive',
        ]);

        $old = $machine->toArray();
        $machine->update($request->all());

        AuditLog::log('update_machine', $machine, $old, $machine->toArray(), 'Pembaruan informasi data mesin');

        return redirect()->route('machines.index')->with('success', "Data mesin {$machine->name} berhasil diperbarui!");
    }

    public function printQr(Machine $machine)
    {
        // QR Code directs to report trouble page with this machine preselected
        $reportUrl = route('tickets.create', ['machine_id' => $machine->id]);
        
        // Generate SVG QR code
        $qrSvg = QrCode::size(250)->generate($reportUrl);

        return view('machines.print_qr', compact('machine', 'reportUrl', 'qrSvg'));
    }

    public function toggleStatus(Machine $machine)
    {
        $this->authorizeAdmin();

        $newStatus = $machine->status === 'inactive' ? 'operational' : 'inactive';
        $oldStatus = $machine->status;
        $machine->update(['status' => $newStatus]);

        AuditLog::log('toggle_machine_status', $machine, ['status' => $oldStatus], ['status' => $newStatus], 'Perubahan status aktif mesin');

        return back()->with('success', "Status mesin {$machine->name} diubah menjadi {$newStatus}.");
    }

    private function authorizeAdmin()
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Akses terbatas untuk Administrator.');
        }
    }
}
