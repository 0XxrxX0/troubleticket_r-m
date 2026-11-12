<?php

namespace App\Http\Controllers;

use App\Exports\TicketReportExport;
use App\Models\AuditLog;
use App\Models\Machine;
use App\Models\Plant;
use App\Models\ProblemCategory;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $plants = Plant::where('is_active', true)->get();
        $categories = ProblemCategory::all();

        $query = Ticket::with(['machine.plant', 'reporter', 'activeAssignment.technician', 'problemCategory']);

        if ($request->filled('plant_id')) {
            $query->whereHas('machine', fn($q) => $q->where('plant_id', $request->plant_id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $tickets = $query->latest()->paginate(20)->withQueryString();

        // Top troublesome machines
        $frequentBreakdownMachines = Machine::withCount('tickets')
            ->orderByDesc('tickets_count')
            ->take(5)
            ->get();

        return view('reports.index', compact('tickets', 'plants', 'categories', 'frequentBreakdownMachines'));
    }

    public function exportExcel(Request $request)
    {
        $this->authorizeAdmin();

        $filename = 'Laporan_Trouble_Ticket_SIMWT_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new TicketReportExport($request->all()), $filename);
    }

    public function exportCsv(Request $request)
    {
        $this->authorizeAdmin();

        $filename = 'Laporan_Trouble_Ticket_SIMWT_' . date('Ymd_His') . '.csv';
        return Excel::download(new TicketReportExport($request->all()), $filename, \Maatwebsite\Excel\Excel::CSV);
    }

    public function auditLogs(Request $request)
    {
        $this->authorizeAdmin();

        $query = AuditLog::with('user');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('action', 'LIKE', "%{$s}%")
                  ->orWhere('reason', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'LIKE', "%{$s}%"));
            });
        }

        $logs = $query->latest('id')->paginate(25)->withQueryString();

        return view('reports.audit_logs', compact('logs'));
    }

    private function authorizeAdmin()
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Akses terbatas untuk Administrator.');
        }
    }
}
