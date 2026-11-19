<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Machine;
use App\Models\Plant;
use App\Models\ProblemCategory;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard($request);
        } elseif ($user->isTechnician()) {
            return $this->technicianDashboard($request);
        } else {
            return redirect()->route('tickets.create');
        }
    }

    private function adminDashboard(Request $request)
    {
        $plantId = $request->query('plant_id');
        $period = $request->query('period', 'all');

        $ticketQuery = Ticket::with(['machine.plant', 'reporter', 'activeAssignment.technician', 'problemCategory']);

        if ($plantId) {
            $ticketQuery->whereHas('machine', fn ($q) => $q->where('plant_id', $plantId));
        }

        // Period filter
        if ($period === 'today') {
            $ticketQuery->whereDate('created_at', today());
        } elseif ($period === 'this_week') {
            $ticketQuery->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'this_month') {
            $ticketQuery->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
        }

        // SLA threshold: open > 2 hours without claim, or in_progress/pending > 24 hours
        $overdueSlaCount = (clone $ticketQuery)->where(function ($q) {
            $q->where(function ($openQ) {
                $openQ->where('status', 'open')->where('created_at', '<=', now()->subHours(2));
            })->orWhere(function ($activeQ) {
                $activeQ->whereIn('status', ['in_progress', 'pending'])->where('created_at', '<=', now()->subHours(24));
            });
        })->count();

        $stats = [
            'total' => (clone $ticketQuery)->count(),
            'open' => (clone $ticketQuery)->where('status', 'open')->count(),
            'in_progress' => (clone $ticketQuery)->where('status', 'in_progress')->count(),
            'pending' => (clone $ticketQuery)->where('status', 'pending')->count(),
            'resolved' => (clone $ticketQuery)->where('status', 'resolved')->count(),
            'closed' => (clone $ticketQuery)->where('status', 'closed')->count(),
            'critical' => (clone $ticketQuery)->where('priority', 'critical')->whereNotIn('status', ['closed'])->count(),
            'sla_overdue' => $overdueSlaCount,
            'active_machines' => Machine::where('status', 'operational')->count(),
            'total_machines' => Machine::where('status', '!=', 'inactive')->count(),
            'available_techs' => User::where('role', 'technician')->where('is_active', true)->count(),
        ];

        $recentTickets = (clone $ticketQuery)->latest()->take(10)->get();
        $plants = Plant::where('is_active', true)->get();

        // Technician workloads
        $technicianWorkloads = User::where('role', 'technician')
            ->where('is_active', true)
            ->withCount(['assignments as active_jobs_count' => function ($q) {
                $q->where('status', 'active')->whereHas('ticket', function ($tq) {
                    $tq->whereIn('status', ['in_progress', 'pending']);
                });
            }])
            ->get();

        return view('dashboards.admin', compact('stats', 'recentTickets', 'plants', 'plantId', 'period', 'technicianWorkloads'));
    }

    private function technicianDashboard(Request $request)
    {
        $technician = auth()->user();
        $priorityFilter = $request->query('priority', 'all');
        $search = $request->query('search', '');

        // Priority ordering: critical first, then high, medium, low (cross-database compatible)
        $priorityOrder = "CASE priority WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END";

        // 1. Antrean tiket Open (unclaimed)
        $openQuery = Ticket::with(['machine.plant', 'reporter', 'problemCategory', 'damageAttachments'])
            ->where('status', 'open')
            ->orderByRaw($priorityOrder)
            ->latest();

        if ($search) {
            $openQuery->where(function ($q) use ($search) {
                $q->where('ticket_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('machine', fn ($mq) => $mq->where('asset_code', 'LIKE', "%{$search}%")
                        ->orWhere('name', 'LIKE', "%{$search}%"));
            });
        }

        $allOpenTickets = $openQuery->get();

        // Stats per priority (based on all open tickets, unfiltered by priority tab)
        $priorityCounts = [
            'all' => $allOpenTickets->count(),
            'critical' => $allOpenTickets->where('priority', 'critical')->count(),
            'high' => $allOpenTickets->where('priority', 'high')->count(),
            'medium' => $allOpenTickets->where('priority', 'medium')->count(),
            'low' => $allOpenTickets->where('priority', 'low')->count(),
        ];

        // Apply priority tab filter
        $openTickets = $priorityFilter !== 'all'
            ? $allOpenTickets->where('priority', $priorityFilter)->values()
            : $allOpenTickets;

        // 2. Pekerjaan Aktif Teknisi Ini (In Progress & Pending)
        $activeTickets = Ticket::with(['machine.plant', 'reporter', 'problemCategory', 'damageAttachments'])
            ->whereIn('status', ['in_progress', 'pending'])
            ->whereHas('assignments', function ($q) use ($technician) {
                $q->where('technician_id', $technician->id)
                    ->where('status', 'active');
            })
            ->orderByRaw($priorityOrder)
            ->latest()
            ->get();

        // 3. Riwayat Selesai (Khusus Teknisi yang Login)
        $historySearch = $request->query('history_search', '');
        $historyFrom = $request->query('history_from', '');
        $historyTo = $request->query('history_to', '');
        $historyReview = $request->query('history_review', $request->query('history_status', 'all'));

        $completedBaseQuery = Ticket::with(['machine.plant', 'machine.department', 'repairReport.technician', 'assignments.technician', 'feedback'])
            ->whereIn('status', ['closed', 'resolved'])
            ->whereHas('assignments', function ($q) use ($technician) {
                $q->where('technician_id', $technician->id);
            });

        $totalCompletedAll = (clone $completedBaseQuery)->count();
        $reviewedCount = (clone $completedBaseQuery)->whereHas('feedback', fn ($q) => $q->whereNotNull('rating'))->count();
        $unreviewedCount = (clone $completedBaseQuery)->whereDoesntHave('feedback', fn ($q) => $q->whereNotNull('rating'))->count();

        // Bulan ini count (khusus teknisi ini)
        $thisMonthCompletedCount = (clone $completedBaseQuery)
            ->where(function ($q) {
                $q->whereMonth('closed_at', now()->month)->whereYear('closed_at', now()->year)
                    ->orWhere(function ($q2) {
                        $q2->whereNull('closed_at')
                            ->whereMonth('resolved_at', now()->month)
                            ->whereYear('resolved_at', now()->year);
                    })
                    ->orWhere(function ($q3) {
                        $q3->whereNull('closed_at')
                            ->whereNull('resolved_at')
                            ->whereMonth('updated_at', now()->month)
                            ->whereYear('updated_at', now()->year);
                    });
            })
            ->count();

        $completedQuery = clone $completedBaseQuery;

        if ($historyReview === 'reviewed') {
            $completedQuery->whereHas('feedback', fn ($q) => $q->whereNotNull('rating'));
        } elseif ($historyReview === 'unreviewed') {
            $completedQuery->whereDoesntHave('feedback', fn ($q) => $q->whereNotNull('rating'));
        }

        if ($historySearch) {
            $completedQuery->where(function ($q) use ($historySearch) {
                $q->where('ticket_number', 'LIKE', "%{$historySearch}%")
                    ->orWhereHas('machine', fn ($mq) => $mq->where('asset_code', 'LIKE', "%{$historySearch}%")
                        ->orWhere('name', 'LIKE', "%{$historySearch}%"));
            });
        }

        if ($historyFrom) {
            $completedQuery->where(function ($q) use ($historyFrom) {
                $q->whereDate('closed_at', '>=', $historyFrom)
                    ->orWhereDate('resolved_at', '>=', $historyFrom)
                    ->orWhereDate('updated_at', '>=', $historyFrom);
            });
        }

        if ($historyTo) {
            $completedQuery->where(function ($q) use ($historyTo) {
                $q->whereDate('closed_at', '<=', $historyTo)
                    ->orWhereDate('resolved_at', '<=', $historyTo)
                    ->orWhereDate('updated_at', '<=', $historyTo);
            });
        }

        $completedTickets = $completedQuery
            ->orderByRaw('COALESCE(closed_at, resolved_at, updated_at) DESC')
            ->get();

        $myCompletedTickets = $completedTickets;

        $stats = [
            'open_queue' => $priorityCounts['all'],
            'critical_count' => $priorityCounts['critical'],
            'high_count' => $priorityCounts['high'],
            'active_jobs' => $activeTickets->whereIn('status', ['in_progress', 'pending'])->count(),
            'completed_jobs' => $totalCompletedAll,
        ];

        $ratingCount = $technician->rating_count;
        $averageRating = $technician->average_rating;

        return view('dashboards.technician', compact(
            'openTickets', 'activeTickets', 'completedTickets', 'myCompletedTickets',
            'stats', 'priorityCounts', 'priorityFilter', 'search',
            'totalCompletedAll', 'thisMonthCompletedCount', 'reviewedCount', 'unreviewedCount',
            'historySearch', 'historyFrom', 'historyTo', 'historyReview',
            'ratingCount', 'averageRating'
        ));
    }

    private function operatorDashboard(Request $request)
    {
        $operator = auth()->user();

        $machines = Machine::where('status', '!=', 'inactive')->with(['plant', 'department'])->get();
        $categories = ProblemCategory::where('is_active', true)->get();
        $plants = Plant::where('is_active', true)->get();
        $departments = Department::all();
        $preselectedMachineId = $request->query('machine_id');

        $tickets = Ticket::with(['machine', 'problemCategory', 'activeAssignment.technician', 'repairReport', 'feedback'])
            ->where('reporter_id', $operator->id)
            ->latest()
            ->paginate(10);

        $stats = [
            'open' => Ticket::where('reporter_id', $operator->id)->where('status', 'open')->count(),
            'in_progress' => Ticket::where('reporter_id', $operator->id)->where('status', 'in_progress')->count(),
            'pending' => Ticket::where('reporter_id', $operator->id)->where('status', 'pending')->count(),
            'resolved' => Ticket::where('reporter_id', $operator->id)->where('status', 'resolved')->count(),
            'closed' => Ticket::where('reporter_id', $operator->id)->where('status', 'closed')->count(),
        ];

        return view('dashboards.operator', compact(
            'machines',
            'categories',
            'plants',
            'departments',
            'preselectedMachineId',
            'tickets',
            'stats'
        ));
    }
}
