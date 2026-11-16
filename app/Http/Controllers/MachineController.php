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
        $tab = $request->get('tab');
        if (! $tab) {
            if ($request->get('role') === 'technician' || $request->filled('search_tech')) {
                $tab = 'teknisi';
            } elseif ($request->get('role') === 'operator' || $request->filled('search_user')) {
                $tab = 'pengguna';
            } else {
                $tab = 'mesin';
            }
        }

        // 1. Query Mesin
        $machineQuery = Machine::with(['plant', 'department'])->withCount(['tickets', 'activeTickets']);
        if ($request->filled('search') && $tab === 'mesin') {
            $s = $request->search;
            $machineQuery->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('asset_code', 'LIKE', "%{$s}%")
                  ->orWhere('line_area', 'LIKE', "%{$s}%");
            });
        }
        if ($request->filled('plant_id') && $tab === 'mesin') {
            $machineQuery->where('plant_id', $request->plant_id);
        }
        if ($request->filled('status') && $tab === 'mesin') {
            $machineQuery->where('status', $request->status);
        }
        $machines = $machineQuery->paginate(10)->withQueryString();

        // 2. Query Pengguna (Operator & Admin)
        $userQuery = \App\Models\User::with(['plant', 'department'])->withCount(['reportedTickets']);
        $searchUser = $request->get('search_user') ?? ($tab === 'pengguna' ? $request->get('search') : null);
        if ($searchUser) {
            $userQuery->where(function ($q) use ($searchUser) {
                $q->where('name', 'LIKE', "%{$searchUser}%")
                  ->orWhere('nik', 'LIKE', "%{$searchUser}%")
                  ->orWhere('username', 'LIKE', "%{$searchUser}%")
                  ->orWhere('email', 'LIKE', "%{$searchUser}%");
            });
        }
        if ($request->filled('user_role')) {
            $userQuery->where('role', $request->user_role);
        } elseif ($request->get('role') === 'operator') {
            $userQuery->where('role', 'operator');
        } else {
            $userQuery->whereIn('role', ['operator', 'admin']);
        }
        $userPlant = $request->get('user_plant_id') ?? ($tab === 'pengguna' ? $request->get('plant_id') : null);
        if ($userPlant) {
            $userQuery->where('plant_id', $userPlant);
        }
        $userStatus = $request->get('user_status') ?? ($tab === 'pengguna' ? $request->get('status') : null);
        if ($userStatus) {
            $userQuery->where('is_active', $userStatus === 'active');
        }
        $operators = $userQuery->latest()->get();

        // 3. Query Teknisi R&M
        $techQuery = \App\Models\User::with(['plant', 'department'])->where('role', 'technician')->withCount(['assignments']);
        $searchTech = $request->get('search_tech') ?? ($tab === 'teknisi' ? $request->get('search') : null);
        if ($searchTech) {
            $techQuery->where(function ($q) use ($searchTech) {
                $q->where('name', 'LIKE', "%{$searchTech}%")
                  ->orWhere('nik', 'LIKE', "%{$searchTech}%")
                  ->orWhere('username', 'LIKE', "%{$searchTech}%")
                  ->orWhere('email', 'LIKE', "%{$searchTech}%");
            });
        }
        $techPlant = $request->get('tech_plant_id') ?? ($tab === 'teknisi' ? $request->get('plant_id') : null);
        if ($techPlant) {
            $techQuery->where('plant_id', $techPlant);
        }
        $techStatus = $request->get('tech_status') ?? ($tab === 'teknisi' ? $request->get('status') : null);
        if ($techStatus) {
            $techQuery->where('is_active', $techStatus === 'active');
        }
        $technicians = $techQuery->latest()->get();

        // Global users collection for compatibility with tests
        $users = \App\Models\User::with(['plant', 'department'])->latest()->paginate(20)->withQueryString();

        $plants = Plant::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();

        $stats = [
            'total' => \App\Models\User::count(),
            'admin' => \App\Models\User::where('role', 'admin')->count(),
            'technician' => \App\Models\User::where('role', 'technician')->count(),
            'technicians_total' => \App\Models\User::where('role', 'technician')->count(),
            'technicians_active' => \App\Models\User::where('role', 'technician')->where('is_active', true)->count(),
            'technicians_inactive' => \App\Models\User::where('role', 'technician')->where('is_active', false)->count(),
            'operator' => \App\Models\User::where('role', 'operator')->count(),
            'operators' => \App\Models\User::where('role', 'operator')->count(),
            'inactive' => \App\Models\User::where('is_active', false)->count(),
        ];

        return view('machines.index', compact(
            'machines',
            'plants',
            'departments',
            'technicians',
            'operators',
            'users',
            'stats',
            'tab'
        ));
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
