<?php

namespace App\Http\Controllers;

use App\Models\Machine;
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
            return $this->operatorDashboard($request);
        }
    }

    private function adminDashboard(Request $request)
    {
        $plantId = $request->query('plant_id');

        $ticketQuery = Ticket::with(['machine.plant', 'reporter', 'activeAssignment.technician']);
        if ($plantId) {
            $ticketQuery->whereHas('machine', fn($q) => $q->where('plant_id', $plantId));
        }

        $stats = [
            'total' => (clone $ticketQuery)->count(),
            'open' => (clone $ticketQuery)->where('status', 'open')->count(),
            'in_progress' => (clone $ticketQuery)->where('status', 'in_progress')->count(),
            'pending' => (clone $ticketQuery)->where('status', 'pending')->count(),
            'resolved' => (clone $ticketQuery)->where('status', 'resolved')->count(),
            'closed' => (clone $ticketQuery)->where('status', 'closed')->count(),
            'critical' => (clone $ticketQuery)->where('priority', 'critical')->whereNotIn('status', ['closed'])->count(),
            'active_machines' => Machine::where('status', 'operational')->count(),
            'available_techs' => User::where('role', 'technician')->where('is_active', true)->count(),
        ];

        $recentTickets = (clone $ticketQuery)->latest()->take(10)->get();

        return view('dashboards.admin', compact('stats', 'recentTickets', 'plantId'));
    }

    private function technicianDashboard(Request $request)
    {
        $technician = auth()->user();

        // 1. Antrean tiket Open
        $openTickets = Ticket::with(['machine.plant', 'reporter', 'problemCategory'])
            ->where('status', 'open')
            ->latest()
            ->get();

        // 2. Pekerjaan Aktif Teknisi Ini (In Progress & Pending)
        $activeTickets = Ticket::with(['machine.plant', 'reporter', 'problemCategory'])
            ->whereIn('status', ['in_progress', 'pending'])
            ->whereHas('assignments', function ($q) use ($technician) {
                $q->where('technician_id', $technician->id)
                  ->where('status', 'active');
            })
            ->latest()
            ->get();

        // 3. Pekerjaan Selesai
        $completedTickets = Ticket::with(['machine', 'feedback'])
            ->whereIn('status', ['resolved', 'closed'])
            ->whereHas('assignments', function ($q) use ($technician) {
                $q->where('technician_id', $technician->id);
            })
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'open_queue' => $openTickets->count(),
            'active_jobs' => $activeTickets->where('status', 'in_progress')->count(),
            'pending_jobs' => $activeTickets->where('status', 'pending')->count(),
            'completed_jobs' => $completedTickets->count(),
        ];

        return view('dashboards.technician', compact('openTickets', 'activeTickets', 'completedTickets', 'stats'));
    }

    private function operatorDashboard(Request $request)
    {
        $operator = auth()->user();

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

        return view('dashboards.operator', compact('tickets', 'stats'));
    }
}
