<?php

namespace Tests\Feature;

use App\Models\Machine;
use App\Models\Plant;
use App\Models\ProblemCategory;
use App\Models\Ticket;
use App\Models\TicketAssignment;
use App\Models\TicketFeedback;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechnicianWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    protected User $technician;

    protected User $operator;

    protected Machine $machine;

    protected ProblemCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $plant = Plant::create(['code' => 'PLT-01', 'name' => 'Plant Karawang']);
        $this->machine = Machine::create([
            'asset_code' => 'MC-KRW-01',
            'name' => 'CNC Milling Mazak',
            'plant_id' => $plant->id,
            'status' => 'operational',
            'line_area' => 'Line 3 Machining',
        ]);

        $this->category = ProblemCategory::create(['name' => 'Mechanical']);

        $this->operator = User::create([
            'nik' => 'OPR99',
            'username' => 'operator99',
            'name' => 'Operator Sembilan',
            'email' => 'opr99@example.com',
            'password' => bcrypt('password'),
            'role' => 'operator',
        ]);

        $this->technician = User::create([
            'nik' => 'TEK99',
            'username' => 'technician99',
            'name' => 'Teknisi Handal',
            'email' => 'tek99@example.com',
            'password' => bcrypt('password'),
            'role' => 'technician',
        ]);
    }

    public function test_technician_can_view_workspace_dashboard_with_sidebar_and_kpi(): void
    {
        $response = $this->actingAs($this->technician)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('TEKNISI WORKSPACE');
        $response->assertSee('Workspace Teknisi');
        $response->assertSee('Antrean Terbuka');
        $response->assertSee('Pekerjaan Saya');
        $response->assertSee('Riwayat Selesai');
        $response->assertDontSee('Data Master');
        $response->assertSee('Profil Saya');
        $response->assertDontSee('<span>Ringkasan</span>', false);
    }

    public function test_technician_can_view_open_queue_tab_with_claim_buttons(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-2026-00099',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'critical',
            'status' => 'open',
            'description' => 'Motor spindle overheating tiba-tiba berhenti',
        ]);

        $response = $this->actingAs($this->technician)->get(route('dashboard', ['tab' => 'masuk']));

        $response->assertOk();
        $response->assertSee($ticket->ticket_number);
        $response->assertSee('CNC Milling Mazak');
        $response->assertSee('CRITICAL');
        $response->assertSee('Klaim Tiket');
        $response->assertSee('Low');
    }

    public function test_technician_can_view_my_jobs_tab(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-2026-00100',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'high',
            'status' => 'in_progress',
            'description' => 'Sedang diganti belt spindle',
            'claimed_at' => now(),
        ]);

        TicketAssignment::create([
            'ticket_id' => $ticket->id,
            'technician_id' => $this->technician->id,
            'assigned_by' => $this->technician->id,
            'status' => 'active',
            'assigned_at' => now(),
        ]);

        $response = $this->actingAs($this->technician)->get(route('dashboard', ['tab' => 'pekerjaan']));

        $response->assertOk();
        $response->assertSee($ticket->ticket_number);
        $response->assertSee('IN PROGRESS');
        $response->assertSee('Detail Pekerjaan');
        $response->assertSee('Pending');
    }

    public function test_technician_can_view_work_detail_page(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-2026-00105',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'critical',
            'status' => 'in_progress',
            'description' => 'Alarm overload servo spindle',
            'claimed_at' => now(),
        ]);

        TicketAssignment::create([
            'ticket_id' => $ticket->id,
            'technician_id' => $this->technician->id,
            'assigned_by' => $this->technician->id,
            'status' => 'active',
            'assigned_at' => now(),
        ]);

        $response = $this->actingAs($this->technician)->get(route('tickets.work', $ticket));

        $response->assertOk();
        $response->assertSee($ticket->ticket_number);
        $response->assertSee('Detail Pekerjaan');
        $response->assertSee('CNC Milling Mazak');
        $response->assertSee('Analisis &amp; Temuan Akar Masalah', false);
        $response->assertSee('Tindakan Perbaikan yang Dilakukan');
        $response->assertSee('Kembali ke Pekerjaan Saya');
    }

    public function test_unassigned_technician_cannot_view_work_detail_page(): void
    {
        $otherTech = User::create([
            'nik' => 'TEK88',
            'username' => 'other_tech',
            'name' => 'Teknisi Lain',
            'email' => 'other@example.com',
            'password' => bcrypt('password'),
            'role' => 'technician',
        ]);

        $ticket = Ticket::create([
            'ticket_number' => 'TRB-2026-00106',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'low',
            'status' => 'in_progress',
            'description' => 'Pembersihan filter udara',
            'claimed_at' => now(),
        ]);

        TicketAssignment::create([
            'ticket_id' => $ticket->id,
            'technician_id' => $this->technician->id,
            'assigned_by' => $this->technician->id,
            'status' => 'active',
            'assigned_at' => now(),
        ]);

        $response = $this->actingAs($otherTech)->get(route('tickets.work', $ticket));
        $response->assertForbidden();
    }

    public function test_technician_can_close_ticket_via_submit_repair_report(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-2026-00107',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'medium',
            'status' => 'in_progress',
            'description' => 'Sensor limit switch kotor',
            'claimed_at' => now(),
        ]);

        TicketAssignment::create([
            'ticket_id' => $ticket->id,
            'technician_id' => $this->technician->id,
            'assigned_by' => $this->technician->id,
            'status' => 'active',
            'assigned_at' => now(),
        ]);

        $response = $this->actingAs($this->technician)->post(route('tickets.submit-repair', $ticket), [
            'findings_analysis' => 'Sensor limit switch kotor akibat debu produksi.',
            'action_taken' => 'Membersihkan sensor limit switch dan kalibrasi ulang.',
        ]);

        $response->assertRedirect(route('tickets.work', $ticket));
        $ticket->refresh();
        $this->assertEquals('closed', $ticket->status);
        $this->assertNotNull($ticket->closed_at);
        $this->assertNotNull($ticket->repairReport);
    }

    public function test_technician_can_view_history_tab_with_ratings(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-2026-00101',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'medium',
            'status' => 'closed',
            'description' => 'Kalibrasi sensor selesai',
            'resolved_at' => now(),
            'closed_at' => now(),
        ]);

        TicketAssignment::create([
            'ticket_id' => $ticket->id,
            'technician_id' => $this->technician->id,
            'assigned_by' => $this->technician->id,
            'status' => 'completed',
            'assigned_at' => now()->subHours(2),
        ]);

        TicketFeedback::create([
            'ticket_id' => $ticket->id,
            'user_id' => $this->operator->id,
            'rating' => 5,
            'notes' => 'Pekerjaan cepat dan sangat rapi.',
            'is_accepted' => true,
        ]);

        $response = $this->actingAs($this->technician)->get(route('dashboard', ['tab' => 'riwayat']));

        $response->assertOk();
        $response->assertSee($ticket->ticket_number);
        $response->assertSee('5.0');
        $response->assertSee('Pekerjaan cepat dan sangat rapi.');
        $response->assertSee('Filter Riwayat Pekerjaan');
    }

    public function test_technician_can_filter_history_by_review_status(): void
    {
        // 1. Tiket sudah diulas
        $reviewedTicket = Ticket::create([
            'ticket_number' => 'TRB-2026-00771',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'high',
            'status' => 'closed',
            'description' => 'Ganti bearing spindle selesai',
            'resolved_at' => now(),
            'closed_at' => now(),
        ]);
        TicketAssignment::create([
            'ticket_id' => $reviewedTicket->id,
            'technician_id' => $this->technician->id,
            'assigned_by' => $this->technician->id,
            'status' => 'completed',
            'assigned_at' => now()->subHours(4),
        ]);
        TicketFeedback::create([
            'ticket_id' => $reviewedTicket->id,
            'user_id' => $this->operator->id,
            'rating' => 5,
            'notes' => 'Mesin sudah lancar kembali.',
            'is_accepted' => true,
        ]);

        // 2. Tiket belum diulas
        $unreviewedTicket = Ticket::create([
            'ticket_number' => 'TRB-2026-00772',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'medium',
            'status' => 'closed',
            'description' => 'Pembersihan nozzle coolant',
            'resolved_at' => now(),
            'closed_at' => now(),
        ]);
        TicketAssignment::create([
            'ticket_id' => $unreviewedTicket->id,
            'technician_id' => $this->technician->id,
            'assigned_by' => $this->technician->id,
            'status' => 'completed',
            'assigned_at' => now()->subHours(3),
        ]);

        // Filter: Sudah Diulas
        $resReviewed = $this->actingAs($this->technician)->get(route('dashboard', [
            'tab' => 'riwayat',
            'history_review' => 'reviewed',
        ]));
        $resReviewed->assertOk();
        $resReviewed->assertSee('TRB-2026-00771');
        $resReviewed->assertDontSee('TRB-2026-00772');

        // Filter: Belum Diulas
        $resUnreviewed = $this->actingAs($this->technician)->get(route('dashboard', [
            'tab' => 'riwayat',
            'history_review' => 'unreviewed',
        ]));
        $resUnreviewed->assertOk();
        $resUnreviewed->assertSee('TRB-2026-00772');
        $resUnreviewed->assertDontSee('TRB-2026-00771');
    }

    public function test_technician_history_tab_shows_only_completed_tickets_from_current_technician(): void
    {
        $otherTech = User::create([
            'nik' => 'TEK88',
            'username' => 'teknisi88',
            'name' => 'Budi Teknisi',
            'email' => 'tek88@example.com',
            'password' => bcrypt('password'),
            'role' => 'technician',
        ]);

        // Tiket selesai oleh teknisi yang login
        $myTicket = Ticket::create([
            'ticket_number' => 'TRB-2026-00888',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'high',
            'status' => 'resolved',
            'description' => 'Pekerjaan saya telah selesai',
            'resolved_at' => now(),
        ]);

        TicketAssignment::create([
            'ticket_id' => $myTicket->id,
            'technician_id' => $this->technician->id,
            'assigned_by' => $this->technician->id,
            'status' => 'completed',
            'assigned_at' => now()->subHours(2),
        ]);

        // Tiket selesai oleh teknisi lain
        $otherTicket = Ticket::create([
            'ticket_number' => 'TRB-2026-00999',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'critical',
            'status' => 'resolved',
            'description' => 'Overhaul gearbox selesai oleh teknisi lain',
            'resolved_at' => now(),
        ]);

        TicketAssignment::create([
            'ticket_id' => $otherTicket->id,
            'technician_id' => $otherTech->id,
            'assigned_by' => $otherTech->id,
            'status' => 'completed',
            'assigned_at' => now()->subHours(5),
        ]);

        $response = $this->actingAs($this->technician)->get(route('dashboard', ['tab' => 'riwayat']));

        $response->assertOk();
        $response->assertSee('TRB-2026-00888');
        $response->assertDontSee('TRB-2026-00999');
    }

    public function test_technician_cannot_access_data_master_page(): void
    {
        $response = $this->actingAs($this->technician)->get(route('machines.index'));

        $response->assertForbidden();
    }

    public function test_technician_viewing_ticket_detail_does_not_see_admin_intervention_control(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-2026-00300',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'high',
            'status' => 'resolved',
            'description' => 'Sensor proximity diganti baru',
            'resolved_at' => now(),
        ]);

        TicketAssignment::create([
            'ticket_id' => $ticket->id,
            'technician_id' => $this->technician->id,
            'assigned_by' => $this->technician->id,
            'status' => 'active',
            'assigned_at' => now()->subHours(1),
        ]);

        $response = $this->actingAs($this->technician)->get(route('tickets.show', $ticket));

        $response->assertOk();
        $response->assertSee($ticket->ticket_number);
        $response->assertDontSee('Kontrol Intervensi Admin');
        $response->assertDontSee('Ubah Prioritas');
        $response->assertDontSee('Alihkan / Tetapkan Teknisi');
    }
}
