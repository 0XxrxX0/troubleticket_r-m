<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Machine;
use App\Models\Plant;
use App\Models\ProblemCategory;
use App\Models\RepairReport;
use App\Models\Ticket;
use App\Models\TicketAssignment;
use App\Models\TicketAttachment;
use App\Models\TicketFeedback;
use App\Models\TicketStatusHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Ticket::with(['machine.plant', 'reporter', 'activeAssignment.technician', 'problemCategory']);

        // Role filtering
        if ($user->isOperator()) {
            $query->where('reporter_id', $user->id);
        } elseif ($user->isTechnician()) {
            $filterTab = $request->query('tab', 'all');
            if ($filterTab === 'open') {
                $query->where('status', 'open');
            } elseif ($filterTab === 'my_jobs') {
                $query->whereHas('assignments', fn ($q) => $q->where('technician_id', $user->id)->where('status', 'active'));
            } elseif ($filterTab === 'history') {
                $query->whereHas('assignments', fn ($q) => $q->where('technician_id', $user->id))->whereIn('status', ['resolved', 'closed']);
            }
        }

        // KPI counters use the role-scoped query, before search/filter narrowing
        $scopeQuery = clone $query;

        $stats = [
            'total' => (clone $scopeQuery)->count(),
            'open' => (clone $scopeQuery)->where('status', 'open')->count(),
            'in_progress' => (clone $scopeQuery)->where('status', 'in_progress')->count(),
            'pending' => (clone $scopeQuery)->where('status', 'pending')->count(),
            'resolved' => (clone $scopeQuery)->where('status', 'resolved')->count(),
            'closed' => (clone $scopeQuery)->where('status', 'closed')->count(),
            'critical' => (clone $scopeQuery)->where('priority', 'critical')->where('status', '!=', 'closed')->count(),
            'sla_overdue' => (clone $scopeQuery)->where(function ($q) {
                $q->where(function ($openQ) {
                    $openQ->where('status', 'open')->where('created_at', '<=', now()->subHours(2));
                })->orWhere(function ($activeQ) {
                    $activeQ->whereIn('status', ['in_progress', 'pending'])->where('created_at', '<=', now()->subHours(24));
                });
            })->count(),
        ];

        // Search & Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhereHas('machine', fn ($mq) => $mq->where('name', 'LIKE', "%{$search}%")->orWhere('asset_code', 'LIKE', "%{$search}%"))
                    ->orWhereHas('reporter', fn ($rq) => $rq->where('name', 'LIKE', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'closed') {
                $query->whereIn('status', ['closed', 'resolved']);
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('plant_id')) {
            $query->whereHas('machine', fn ($q) => $q->where('plant_id', $request->plant_id));
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $tickets = $query->latest()->paginate(15)->withQueryString();
        $plants = Plant::where('is_active', true)->get();
        $activeTab = $request->query('tab', 'all');

        // Recent technician claim/update responses for the live bottom section
        $claimActivities = TicketAssignment::with(['technician', 'ticket.machine.plant'])
            ->latest()
            ->take(3)
            ->get();

        return view('tickets.index', compact('tickets', 'plants', 'stats', 'activeTab', 'claimActivities'));
    }

    public function manage(Request $request)
    {
        $ticket = Ticket::whereIn('status', ['open', 'in_progress', 'pending'])->latest()->first()
            ?? Ticket::latest()->first();

        if ($ticket) {
            return redirect()->route('tickets.show', $ticket);
        }

        return redirect()->route('tickets.index')->with('info', 'Belum ada tiket untuk dikelola.');
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        if ($user && $user->isTechnician()) {
            abort(403, 'Teknisi tidak memiliki hak akses membuat tiket baru.');
        }

        $preselectedMachineId = $request->query('machine_id');
        $machines = Machine::where('status', '!=', 'inactive')->with('plant', 'department')->get();
        $categories = ProblemCategory::where('is_active', true)->get();
        $plants = Plant::where('is_active', true)->get();
        $departments = Department::all();
        $operators = ($user && $user->isAdmin()) ? User::where('role', 'operator')->where('is_active', true)->get() : collect();
        $technicians = ($user && $user->isAdmin()) ? User::where('role', 'technician')->where('is_active', true)->get() : collect();

        // If authenticated admin and not explicitly requesting public form (?public=1), show full admin 2-column view
        if ($user && $user->isAdmin() && ! $request->has('public')) {
            return view('tickets.create', compact('machines', 'categories', 'operators', 'technicians', 'preselectedMachineId'));
        }

        // For public scan QR / guest user / operator: return standalone public form with employee autocomplete
        $employees = User::where('is_active', true)
            ->with(['plant', 'department'])
            ->orderBy('name')
            ->get()
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'nik' => $u->nik ?? '',
                    'role' => $u->role,
                    'plant_id' => $u->plant_id,
                    'plant_name' => $u->plant?->name ?? '',
                    'department_id' => $u->department_id,
                    'department_name' => $u->department?->name ?? '',
                ];
            });

        return view('tickets.public_create', compact(
            'machines',
            'categories',
            'plants',
            'departments',
            'preselectedMachineId',
            'employees'
        ));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user && $user->isTechnician()) {
            abort(403, 'Teknisi tidak memiliki hak akses membuat tiket baru.');
        }

        // Validate captcha if sent from public form
        if ($request->filled('captcha_expected')) {
            $captchaInput = str_replace(' ', '', trim((string) $request->captcha_input));
            $captchaExpected = str_replace(' ', '', trim((string) $request->captcha_expected));

            if ($captchaInput === '' || $captchaInput !== $captchaExpected) {
                return back()->withInput()->withErrors([
                    'captcha_input' => 'Kode verifikasi keamanan salah. Silakan coba lagi.',
                ]);
            }
        }

        $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'problem_category_id' => 'required|exists:problem_categories,id',
            'priority' => 'required|in:low,medium,high,critical',
            'description' => 'required|string|min:10',
            'reporter_id' => $user ? 'nullable|exists:users,id' : 'required|exists:users,id',
            'initial_technician_id' => 'nullable|exists:users,id',
            'damage_photos.*' => 'nullable|image|max:10240', // max 10MB per file
        ], [
            'reporter_id.required' => 'Pilih nama karyawan pemohon dari database perusahaan.',
            'reporter_id.exists' => 'Data karyawan pemohon tidak valid.',
            'machine_id.required' => 'Pilih mesin yang mengalami gangguan.',
            'problem_category_id.required' => 'Pilih kategori masalah kerusakan.',
            'description.min' => 'Deskripsi gangguan minimal 10 karakter.',
        ]);

        $reporterId = $request->filled('reporter_id')
            ? (int) $request->reporter_id
            : ($user ? $user->id : null);

        if (! $reporterId) {
            return back()->withInput()->withErrors([
                'reporter_id' => 'Pilih nama karyawan pemohon dari database perusahaan.',
            ]);
        }

        $creatorId = $user ? $user->id : $reporterId;

        $description = $request->description;
        if ($request->filled('problem_type') && ! str_contains($description, $request->problem_type)) {
            $description = "[Jenis: {$request->problem_type}]\n".$description;
        }

        $ticket = DB::transaction(function () use ($request, $user, $creatorId, $reporterId, $description) {
            $ticketNumber = Ticket::generateTicketNumber();

            $ticket = Ticket::create([
                'ticket_number' => $ticketNumber,
                'created_by' => $creatorId,
                'reporter_id' => $reporterId,
                'machine_id' => $request->machine_id,
                'problem_category_id' => $request->problem_category_id,
                'priority' => $request->priority,
                'status' => 'open',
                'description' => $description,
            ]);

            // Status History
            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $creatorId,
                'from_status' => 'none',
                'to_status' => 'open',
                'reason' => 'Tiket baru dibuat',
                'notes' => ($user && $user->isAdmin())
                    ? 'Dibuat oleh Admin atas nama pelapor'
                    : 'Diajukan via portal pelaporan trouble ticket (QR / Form)',
            ]);

            // Attach damage photos
            if ($request->hasFile('damage_photos')) {
                foreach ($request->file('damage_photos') as $photo) {
                    $path = $photo->store('tickets/damage', 'public');
                    TicketAttachment::create([
                        'ticket_id' => $ticket->id,
                        'file_type' => 'damage_photo',
                        'file_path' => $path,
                        'file_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getClientMimeType(),
                        'file_size' => $photo->getSize(),
                        'uploaded_by' => $creatorId,
                    ]);
                }
            }

            // Optional direct assign by Admin
            if ($user && $user->isAdmin() && $request->filled('initial_technician_id')) {
                TicketAssignment::create([
                    'ticket_id' => $ticket->id,
                    'technician_id' => $request->initial_technician_id,
                    'assigned_by' => $user->id,
                    'type' => 'assigned',
                    'status' => 'active',
                    'reason' => 'Ditugaskan langsung oleh Admin saat pembuatan tiket',
                    'assigned_at' => now(),
                ]);
            }

            // Audit log
            AuditLog::create([
                'user_id' => $creatorId,
                'action' => 'create_ticket',
                'auditable_type' => Ticket::class,
                'auditable_id' => $ticket->id,
                'old_values' => null,
                'new_values' => $ticket->toArray(),
                'reason' => 'Pembuatan tiket trouble baru',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            return $ticket;
        });

        // If submitted by authenticated user from admin console, redirect to ticket detail
        if ($user && $user->isAdmin() && ! $request->has('from_public')) {
            return redirect()->route('tickets.show', $ticket)->with('success', "Tiket {$ticket->ticket_number} berhasil dibuat!");
        }

        // For public reporting (guest or operator): redirect directly to "Pantau Status Tiket"
        return redirect()->route('tickets.track', $ticket)->with('success', "Tiket {$ticket->ticket_number} berhasil diajukan!");
    }

    public function track(Ticket $ticket)
    {
        $ticket->load([
            'machine.plant',
            'machine.department',
            'reporter.department',
            'problemCategory',
            'activeAssignment.technician.department',
            'activeAssignment.technician.plant',
            'statusHistories.user',
            'repairReport',
        ]);

        return view('tickets.track', compact('ticket'));
    }

    public function feedback(Ticket $ticket)
    {
        $ticket->load([
            'machine.plant',
            'machine.department',
            'problemCategory',
            'reporter.department',
            'activeAssignment.technician.department',
            'repairReport.technician',
            'repairAttachments',
            'feedback',
        ]);

        return view('tickets.feedback', compact('ticket'));
    }

    public function show(Ticket $ticket)
    {
        $user = auth()->user();

        // Access check
        if ($user->isOperator() && $ticket->reporter_id !== $user->id && $ticket->created_by !== $user->id) {
            abort(403, 'Anda tidak berhak melihat tiket milik pengguna lain.');
        }

        $ticket->load([
            'machine.plant',
            'machine.department',
            'reporter',
            'creator',
            'problemCategory',
            'assignments.technician',
            'activeAssignment.technician',
            'statusHistories.user',
            'repairReport.technician',
            'damageAttachments',
            'repairAttachments',
            'feedback.user',
        ]);

        $availableTechnicians = $user->isAdmin() ? User::where('role', 'technician')->where('is_active', true)->get() : collect();

        return view('tickets.show', compact('ticket', 'availableTechnicians'));
    }

    /**
     * Technician workspace: Detail Pekerjaan (mobile standalone)
     */
    public function work(Ticket $ticket)
    {
        $user = auth()->user();

        // Only the assigned technician or admin may access this view
        if ($user->isTechnician()) {
            $isAssigned = $ticket->assignments()
                ->where('technician_id', $user->id)
                ->where('status', 'active')
                ->exists();
            if (! $isAssigned) {
                abort(403, 'Anda bukan teknisi yang menangani tiket ini.');
            }
        } elseif (! $user->isAdmin()) {
            abort(403);
        }

        $ticket->load([
            'machine.plant',
            'machine.department',
            'reporter',
            'problemCategory',
            'activeAssignment.technician',
            'statusHistories.user',
            'damageAttachments',
            'repairReport',
            'repairAttachments',
            'feedback',
        ]);

        return view('tickets.work', compact('ticket'));
    }

    /**
     * Atomic claim by Technician to prevent race condition / double-claiming.
     */
    public function claim(Ticket $ticket)
    {
        $user = auth()->user();
        if (! $user->isTechnician()) {
            abort(403, 'Hanya teknisi yang dapat mengklaim tiket.');
        }

        try {
            DB::transaction(function () use ($ticket, $user) {
                // Pessimistic lock on ticket row
                $lockedTicket = Ticket::where('id', $ticket->id)->lockForUpdate()->first();

                if ($lockedTicket->status !== 'open') {
                    throw new \Exception('Tiket ini sudah tidak berstatus Open atau telah diklaim oleh teknisi lain.');
                }

                $lockedTicket->update([
                    'status' => 'in_progress',
                    'claimed_at' => now(),
                ]);

                // Create assignment
                TicketAssignment::create([
                    'ticket_id' => $lockedTicket->id,
                    'technician_id' => $user->id,
                    'assigned_by' => $user->id,
                    'type' => 'claimed',
                    'status' => 'active',
                    'reason' => 'Klaim mandiri dari antrean pekerjaan terbuka',
                    'assigned_at' => now(),
                    'accepted_at' => now(),
                ]);

                // History
                TicketStatusHistory::create([
                    'ticket_id' => $lockedTicket->id,
                    'changed_by' => $user->id,
                    'from_status' => 'open',
                    'to_status' => 'in_progress',
                    'reason' => "Diklaim oleh teknisi {$user->name}",
                ]);

                AuditLog::log('claim_ticket', $lockedTicket, ['status' => 'open'], ['status' => 'in_progress', 'technician_id' => $user->id], "Klaim tiket oleh teknisi {$user->name}");
            });

            return redirect()->route('tickets.work', $ticket)->with('success', 'Tiket berhasil Anda klaim! Status sekarang Dalam Pengerjaan (In Progress).');
        } catch (\Exception $e) {
            return redirect()->route('tickets.show', $ticket)->with('error', $e->getMessage());
        }
    }

    /**
     * Update status to Pending (e.g. Pending Sparepart) or resume back to In Progress.
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $user = auth()->user();
        if (! $user->isTechnician() && ! $user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:in_progress,pending,resolved,closed',
            'pending_reason' => 'required_if:status,pending|nullable|string',
            'pending_notes' => 'required_if:status,pending|nullable|string',
        ]);

        $fromStatus = $ticket->status;
        $toStatus = in_array($request->status, ['resolved', 'closed']) ? 'closed' : $request->status;

        DB::transaction(function () use ($ticket, $user, $request, $fromStatus, $toStatus) {
            $updateData = [
                'status' => $toStatus,
                'pending_reason' => $toStatus === 'pending' ? $request->pending_reason : null,
                'pending_notes' => $toStatus === 'pending' ? $request->pending_notes : null,
            ];

            if ($toStatus === 'closed') {
                $updateData['resolved_at'] = now();
                $updateData['closed_at'] = now();

                $findings = $request->findings_analysis ?: ($request->notes ?: 'Pemeriksaan kerusakan mesin oleh teknisi.');
                $action = $request->action_taken ?: ($request->notes ?: 'Telah dilakukan tindakan perbaikan dan pengetesan operasional.');

                RepairReport::updateOrCreate(
                    ['ticket_id' => $ticket->id],
                    [
                        'technician_id' => $user->id,
                        'findings_analysis' => $findings,
                        'action_taken' => $action,
                        'additional_notes' => $request->additional_notes ?? null,
                    ]
                );
            }

            $ticket->update($updateData);

            $reason = match ($toStatus) {
                'pending' => $request->pending_reason ?: 'Menunggu suku cadang (Pending Sparepart)',
                'closed' => 'Pekerjaan perbaikan telah diselesaikan oleh teknisi dan tiket ditutup',
                default => 'Pekerjaan dilanjutkan kembali (In Progress)',
            };

            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'reason' => $reason,
                'notes' => $request->pending_notes ?: ($request->notes ?: $request->action_taken),
            ]);

            AuditLog::log('update_status', $ticket, ['status' => $fromStatus], ['status' => $toStatus], $request->pending_notes ?: $request->notes);
        });

        $redirectRoute = ($user->isTechnician()) ? 'tickets.work' : 'tickets.show';

        return redirect()->route($redirectRoute, $ticket)->with('success', 'Status tiket berhasil diperbarui menjadi '.strtoupper(str_replace('_', ' ', $toStatus)).'.');
    }

    /**
     * Technician submits repair report & sets status to Resolved.
     */
    public function submitRepairReport(Request $request, Ticket $ticket)
    {
        $user = auth()->user();
        if (! $user->isTechnician() && ! $user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'findings_analysis' => 'required|string|min:10',
            'action_taken' => 'required|string|min:10',
            'additional_notes' => 'nullable|string',
            'spareparts' => 'nullable|array',
            'spareparts.*.name' => 'nullable|string',
            'spareparts.*.qty' => 'nullable|numeric',
            'spareparts.*.unit' => 'nullable|string',
            'repair_photos.*' => 'nullable|image|max:5120',
        ], [
            'findings_analysis.required' => 'Isi analisis / temuan akar masalah kerusakan.',
            'action_taken.required' => 'Isi tindakan perbaikan yang telah dilakukan.',
        ]);

        // Filter valid spareparts
        $sparepartsUsed = [];
        if ($request->has('spareparts')) {
            foreach ($request->spareparts as $item) {
                if (! empty($item['name'])) {
                    $sparepartsUsed[] = [
                        'name' => $item['name'],
                        'qty' => $item['qty'] ?? 1,
                        'unit' => $item['unit'] ?? 'pcs',
                    ];
                }
            }
        }

        DB::transaction(function () use ($ticket, $user, $request, $sparepartsUsed) {
            $report = RepairReport::updateOrCreate(
                ['ticket_id' => $ticket->id],
                [
                    'technician_id' => $user->id,
                    'findings_analysis' => $request->findings_analysis,
                    'action_taken' => $request->action_taken,
                    'spareparts_used' => $sparepartsUsed,
                    'additional_notes' => $request->additional_notes,
                    'finished_at' => now(),
                ]
            );

            // Upload repair proof photos
            if ($request->hasFile('repair_photos')) {
                foreach ($request->file('repair_photos') as $photo) {
                    $path = $photo->store('tickets/repair', 'public');
                    TicketAttachment::create([
                        'ticket_id' => $ticket->id,
                        'repair_report_id' => $report->id,
                        'file_type' => 'repair_photo',
                        'file_path' => $path,
                        'file_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getClientMimeType(),
                        'file_size' => $photo->getSize(),
                        'uploaded_by' => $user->id,
                    ]);
                }
            }

            $fromStatus = $ticket->status;
            $ticket->update([
                'status' => 'closed',
                'resolved_at' => now(),
                'closed_at' => now(),
            ]);

            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => 'closed',
                'reason' => 'Laporan perbaikan diserahkan oleh teknisi dan tiket resmi selesai (Closed).',
                'notes' => $request->action_taken,
            ]);

            AuditLog::log('submit_repair_report', $ticket, ['status' => $fromStatus], ['status' => 'closed'], 'Laporan perbaikan selesai diserahkan dan tiket ditutup');
        });

        $redirectRoute = ($user->isTechnician()) ? 'tickets.work' : 'tickets.show';

        return redirect()->route($redirectRoute, $ticket)->with('success', 'Laporan perbaikan berhasil disimpan! Tiket telah resmi selesai (Closed). Pelapor kini dapat memberikan rating ulasan performa.');
    }

    /**
     * Operator / Reporter submits performance rating (1-5) and feedback on closed ticket.
     */
    public function confirmClosed(Request $request, Ticket $ticket)
    {
        $user = auth()->user();
        if ($user && ! $user->isAdmin() && $ticket->reporter_id !== $user->id) {
            $message = 'Hanya pelapor tiket ('.($ticket->reporter->name ?? 'Pemohon').') atau Admin yang dapat memberikan ulasan dan rating.';
            if ($request->has('from_public')) {
                return back()->with('error', $message);
            }
            abort(403, $message);
        }

        // Prevent rating if technician has not finished/closed the ticket
        if (! in_array($ticket->status, ['closed', 'resolved'])) {
            return back()->with('error', 'Perbaikan belum selesai. Penilaian performa hanya dapat diberikan setelah perbaikan selesai (status: Closed).');
        }

        // Prevent duplicate rating
        if ($ticket->feedback()->whereNotNull('rating')->exists()) {
            return back()->with('info', 'Ulasan dan penilaian performa untuk tiket ini sudah pernah dikirim sebelumnya.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'notes' => 'nullable|string',
        ], [
            'rating.required' => 'Berikan penilaian rating performa teknisi (bintang 1–5).',
        ]);

        $closerId = $user ? $user->id : $ticket->reporter_id;

        DB::transaction(function () use ($ticket, $closerId, $request) {
            TicketFeedback::updateOrCreate(
                ['ticket_id' => $ticket->id],
                [
                    'user_id' => $closerId,
                    'rating' => $request->rating,
                    'notes' => $request->notes,
                    'is_accepted' => true,
                    'confirmed_at' => now(),
                ]
            );

            if ($ticket->status !== 'closed') {
                $ticket->update([
                    'status' => 'closed',
                    'closed_at' => now(),
                ]);
            }

            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $closerId,
                'from_status' => $ticket->status,
                'to_status' => 'closed',
                'reason' => 'Pelapor memberikan penilaian performa & kepuasan: '.$request->rating.' bintang.',
                'notes' => $request->notes,
            ]);

            AuditLog::create([
                'user_id' => $closerId,
                'action' => 'rate_ticket',
                'auditable_type' => Ticket::class,
                'auditable_id' => $ticket->id,
                'old_values' => null,
                'new_values' => ['rating' => $request->rating, 'notes' => $request->notes],
                'reason' => 'Penilaian ulasan kepuasan dan performa oleh pelapor',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);
        });

        // If from mobile/public feedback view, redirect to tickets.track
        if ($request->has('from_public') || ! $user || $user->isOperator()) {
            return redirect()->route('tickets.track', $ticket)->with('success', 'Terima kasih! Penilaian performa dan ulasan Anda telah berhasil disimpan.');
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Terima kasih! Penilaian performa dan ulasan Anda telah tersimpan.');
    }

    /**
     * Admin Intervention: Change priority, Reassign technician, Escalate, or Add Internal Notes.
     */
    public function intervene(Request $request, Ticket $ticket)
    {
        $user = auth()->user();
        if (! $user->isAdmin()) {
            abort(403, 'Hanya Administrator yang memiliki wewenang intervensi.');
        }

        $request->validate([
            'action_type' => 'required|in:change_priority,reassign_technician,escalate,internal_note',
            'reason' => 'nullable|string',
            'new_priority' => 'required_if:action_type,change_priority|in:low,medium,high,critical',
            'new_technician_id' => 'required_if:action_type,reassign_technician|exists:users,id',
            'escalation_level' => 'required_if:action_type,escalate|string',
        ]);

        $reason = $request->reason;
        if (empty($reason)) {
            if ($request->action_type === 'change_priority') {
                $reason = 'Penyesuaian prioritas ke '.strtoupper($request->new_priority).' oleh Administrator';
            } elseif ($request->action_type === 'reassign_technician') {
                $techName = User::find($request->new_technician_id)?->name ?? 'Teknisi';
                $reason = "Penugasan teknisi ke {$techName} oleh Administrator";
            } elseif ($request->action_type === 'escalate') {
                $reason = 'Eskalasi administratif oleh Administrator';
            } else {
                $reason = 'Catatan internal Administrator';
            }
        }

        DB::transaction(function () use ($ticket, $user, $request, $reason) {
            if ($request->action_type === 'change_priority') {
                $oldPriority = $ticket->priority;
                $newPriority = $request->new_priority;

                $ticket->update(['priority' => $newPriority]);

                AuditLog::log('intervention_change_priority', $ticket, ['priority' => $oldPriority], ['priority' => $newPriority], $reason);

                TicketStatusHistory::create([
                    'ticket_id' => $ticket->id,
                    'changed_by' => $user->id,
                    'from_status' => $ticket->status,
                    'to_status' => $ticket->status,
                    'reason' => "Prioritas diubah dari {$oldPriority} ke {$newPriority} oleh Admin",
                    'notes' => $reason,
                ]);
            } elseif ($request->action_type === 'reassign_technician') {
                $newTech = User::findOrFail($request->new_technician_id);
                $oldTechId = $ticket->activeAssignment?->technician_id;

                // Deactivate previous assignment
                if ($ticket->activeAssignment) {
                    $ticket->activeAssignment->update([
                        'status' => 'reassigned',
                        'released_at' => now(),
                    ]);
                }

                // Create new assignment
                TicketAssignment::create([
                    'ticket_id' => $ticket->id,
                    'technician_id' => $newTech->id,
                    'assigned_by' => $user->id,
                    'type' => 'reassigned',
                    'status' => 'active',
                    'reason' => $reason,
                    'assigned_at' => now(),
                ]);

                AuditLog::log('intervention_reassign', $ticket, ['technician_id' => $oldTechId], ['technician_id' => $newTech->id], $reason);

                TicketStatusHistory::create([
                    'ticket_id' => $ticket->id,
                    'changed_by' => $user->id,
                    'from_status' => $ticket->status,
                    'to_status' => $ticket->status,
                    'reason' => "Penugasan teknisi dialihkan ke {$newTech->name} oleh Admin",
                    'notes' => $reason,
                ]);
            } elseif ($request->action_type === 'escalate') {
                $level = $request->escalation_level ?? 'Level 1 - Supervisor';
                AuditLog::log('intervention_escalate', $ticket, null, ['level' => $level, 'notes' => $reason], "Eskalasi tiket ke {$level}");

                TicketStatusHistory::create([
                    'ticket_id' => $ticket->id,
                    'changed_by' => $user->id,
                    'from_status' => $ticket->status,
                    'to_status' => $ticket->status,
                    'reason' => "Eskalasi administratif ke {$level} oleh Admin",
                    'notes' => $reason,
                ]);
            } elseif ($request->action_type === 'internal_note') {
                AuditLog::log('intervention_internal_note', $ticket, null, ['note' => $reason], 'Catatan internal admin ditambahkan');

                TicketStatusHistory::create([
                    'ticket_id' => $ticket->id,
                    'changed_by' => $user->id,
                    'from_status' => $ticket->status,
                    'to_status' => $ticket->status,
                    'reason' => 'Catatan Internal Administrator',
                    'notes' => $reason,
                ]);
            }
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Tindakan intervensi berhasil dieksekusi dan tercatat di Audit Log.');
    }
}
