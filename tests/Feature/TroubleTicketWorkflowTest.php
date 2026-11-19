<?php

namespace Tests\Feature;

use App\Exports\TicketReportExport;
use App\Models\Machine;
use App\Models\Plant;
use App\Models\ProblemCategory;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TroubleTicketWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;

    protected User $technician1;

    protected User $technician2;

    protected User $admin;

    protected Machine $machine;

    protected ProblemCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $plant = Plant::create(['code' => 'PLT-01', 'name' => 'Plant Cikarang']);
        $this->machine = Machine::create([
            'asset_code' => 'MC-01',
            'name' => 'Press Machine 500T',
            'plant_id' => $plant->id,
            'status' => 'operational',
        ]);
        $this->category = ProblemCategory::create(['name' => 'Kerusakan Elektrikal']);

        $this->operator = User::create([
            'nik' => 'OPR01',
            'username' => 'operator1',
            'name' => 'Operator Lapangan',
            'email' => 'opr@example.com',
            'password' => bcrypt('password'),
            'role' => 'operator',
        ]);

        $this->technician1 = User::create([
            'nik' => 'TEK01',
            'username' => 'tek1',
            'name' => 'Teknisi Satu',
            'email' => 'tek1@example.com',
            'password' => bcrypt('password'),
            'role' => 'technician',
        ]);

        $this->technician2 = User::create([
            'nik' => 'TEK02',
            'username' => 'tek2',
            'name' => 'Teknisi Dua',
            'email' => 'tek2@example.com',
            'password' => bcrypt('password'),
            'role' => 'technician',
        ]);

        $this->admin = User::create([
            'nik' => 'ADM01',
            'username' => 'admin1',
            'name' => 'Admin R&M',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    public function test_complete_end_to_end_trouble_ticket_workflow(): void
    {
        Storage::fake('public');

        // Step 1: Operator creates a trouble ticket
        $response = $this->actingAs($this->operator)->post(route('tickets.store'), [
            'machine_id' => $this->machine->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'high',
            'description' => 'Motor penggerak utama macet dan mengeluarkan asap tipis.',
            'damage_photos' => [UploadedFile::fake()->image('rusak.jpg')],
        ]);

        $this->assertDatabaseHas('tickets', [
            'machine_id' => $this->machine->id,
            'status' => 'open',
            'priority' => 'high',
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
        ]);

        $ticket = Ticket::first();
        $this->assertStringStartsWith('TRB-'.date('Y').'-', $ticket->ticket_number);
        $this->assertCount(1, $ticket->damageAttachments);

        // Step 2: Technician 1 claims the ticket (Atomic Claim)
        $claimResponse = $this->actingAs($this->technician1)->post(route('tickets.claim', $ticket));
        $claimResponse->assertRedirect(route('tickets.work', $ticket));

        $ticket->refresh();
        $this->assertEquals('in_progress', $ticket->status);
        $this->assertEquals($this->technician1->id, $ticket->activeAssignment->technician_id);

        // Step 3: Technician 2 tries to claim the same ticket -> should fail
        $claimFail = $this->actingAs($this->technician2)->post(route('tickets.claim', $ticket));
        $ticket->refresh();
        $this->assertEquals($this->technician1->id, $ticket->activeAssignment->technician_id);

        // Step 4: Technician updates status to Pending Sparepart
        $pendingResponse = $this->actingAs($this->technician1)->post(route('tickets.update-status', $ticket), [
            'status' => 'pending',
            'pending_reason' => 'Menunggu Sparepart (Pending Sparepart)',
            'pending_notes' => 'Menunggu kontaktor 40A',
        ]);
        $ticket->refresh();
        $this->assertEquals('pending', $ticket->status);

        // Step 5: Technician resumes work and submits repair report
        $repairResponse = $this->actingAs($this->technician1)->post(route('tickets.submit-repair', $ticket), [
            'findings_analysis' => 'Kontaktor utama hangus akibat lonjakan beban arus.',
            'action_taken' => 'Penggantian kontaktor 40A Schneider dan pengukuran voltase fasa.',
            'spareparts' => [
                ['name' => 'Kontaktor 40A Schneider', 'qty' => 1, 'unit' => 'pcs'],
            ],
            'repair_photos' => [UploadedFile::fake()->image('bukti_perbaikan.jpg')],
        ]);

        $ticket->refresh();
        $this->assertEquals('closed', $ticket->status);
        $this->assertNotNull($ticket->closed_at);
        $this->assertNotNull($ticket->repairReport);
        $this->assertCount(1, $ticket->repairAttachments);

        // Step 6: Operator gives optional rating on the already-closed ticket
        $closeResponse = $this->actingAs($this->operator)->post(route('tickets.close', $ticket), [
            'rating' => 5,
            'notes' => 'Mesin sudah dapat beroperasi dengan normal kembali.',
        ]);

        $ticket->refresh();
        $this->assertEquals('closed', $ticket->status);
        $this->assertEquals(5, $ticket->feedback->rating);
        $this->assertTrue($ticket->feedback->is_accepted);

        // Step 7: Technician views dashboard & profile and sees their rating & operator feedback
        $techDashResponse = $this->actingAs($this->technician1)->get(route('dashboard', ['tab' => 'riwayat']));
        $techDashResponse->assertOk();
        $techDashResponse->assertSee('5.0');
        $techDashResponse->assertSee('Mesin sudah dapat beroperasi dengan normal kembali.');

        $techProfileResponse = $this->actingAs($this->technician1)->get(route('profile.edit'));
        $techProfileResponse->assertOk();
        $techProfileResponse->assertSee('5.0');
    }

    public function test_admin_intervention_records_audit_trail(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-2026-9999',
            'created_by' => $this->operator->id,
            'reporter_id' => $this->operator->id,
            'machine_id' => $this->machine->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'low',
            'status' => 'open',
            'description' => 'Test intervensi deskripsi gangguan.',
        ]);

        $response = $this->actingAs($this->admin)->post(route('tickets.intervene', $ticket), [
            'action_type' => 'change_priority',
            'new_priority' => 'critical',
            'reason' => 'Target produksi mendesak dari Plant Manager',
        ]);

        $ticket->refresh();
        $this->assertEquals('critical', $ticket->priority);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'intervention_change_priority',
            'reason' => 'Target produksi mendesak dari Plant Manager',
        ]);

        // Test change priority without explicit reason (optional reason from quick button)
        $responseNoReason = $this->actingAs($this->admin)->post(route('tickets.intervene', $ticket), [
            'action_type' => 'change_priority',
            'new_priority' => 'high',
        ]);
        $responseNoReason->assertRedirect(route('tickets.show', $ticket));
        $ticket->refresh();
        $this->assertEquals('high', $ticket->priority);

        // Test /tickets/manage redirects to latest ticket show
        $manageResponse = $this->actingAs($this->admin)->get(route('tickets.manage'));
        $manageResponse->assertRedirect(route('tickets.show', $ticket));
    }

    public function test_admin_can_create_ticket_on_behalf_of_operator(): void
    {
        $response = $this->actingAs($this->admin)->post(route('tickets.store'), [
            'machine_id' => $this->machine->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'critical',
            'description' => 'Laporan masuk via telepon dari operator shift 2 mengenai hidrolik bocor.',
            'reporter_id' => $this->operator->id,
            'initial_technician_id' => $this->technician1->id,
        ]);

        $ticket = Ticket::where('priority', 'critical')->first();
        $this->assertNotNull($ticket);
        $this->assertEquals($this->admin->id, $ticket->created_by);
        $this->assertEquals($this->operator->id, $ticket->reporter_id);
        $this->assertEquals('open', $ticket->status);
        $this->assertEquals($this->technician1->id, $ticket->activeAssignment->technician_id);
    }

    public function test_admin_can_manage_organization_master_data(): void
    {
        // 1. Create new plant
        $plantRes = $this->actingAs($this->admin)->post(route('organization.plants.store'), [
            'code' => 'PLT-02',
            'name' => 'Plant Karawang',
            'address' => 'Kawasan KIIC Karawang Barat',
        ]);
        $plantRes->assertRedirect(route('organization.index', ['tab' => 'plants']));
        $this->assertDatabaseHas('plants', ['code' => 'PLT-02', 'name' => 'Plant Karawang']);

        // 2. Create new department
        $deptRes = $this->actingAs($this->admin)->post(route('organization.departments.store'), [
            'code' => 'DEPT-WLD',
            'name' => 'Departemen Robotic Welding',
            'description' => 'Area pengelasan bodi presisi',
        ]);
        $deptRes->assertRedirect(route('organization.index', ['tab' => 'departments']));
        $this->assertDatabaseHas('departments', ['code' => 'DEPT-WLD']);

        // 3. Create new problem category
        $catRes = $this->actingAs($this->admin)->post(route('organization.categories.store'), [
            'name' => 'Kerusakan Pneumatik & Kompresor',
            'description' => 'Tekanan angin drop / bocor',
        ]);
        $catRes->assertRedirect(route('organization.index', ['tab' => 'categories']));
        $this->assertDatabaseHas('problem_categories', ['name' => 'Kerusakan Pneumatik & Kompresor']);
    }

    public function test_admin_intervention_reassign_and_internal_notes(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-2026-8888',
            'created_by' => $this->operator->id,
            'reporter_id' => $this->operator->id,
            'machine_id' => $this->machine->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'medium',
            'status' => 'in_progress',
            'description' => 'Sensor proximity error.',
        ]);

        // Reassign
        $reassignRes = $this->actingAs($this->admin)->post(route('tickets.intervene', $ticket), [
            'action_type' => 'reassign_technician',
            'new_technician_id' => $this->technician2->id,
            'reason' => 'Teknisi 1 ditugaskan ke line darurat',
        ]);
        $ticket->refresh();
        $this->assertEquals($this->technician2->id, $ticket->activeAssignment->technician_id);

        // Escalation
        $escalateRes = $this->actingAs($this->admin)->post(route('tickets.intervene', $ticket), [
            'action_type' => 'escalate',
            'escalation_level' => 'Level 2 - Manager Maintenance & Engineering',
            'reason' => 'Tiket butuh koordinasi departemen tooling',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'intervention_escalate',
        ]);

        // Internal note
        $noteRes = $this->actingAs($this->admin)->post(route('tickets.intervene', $ticket), [
            'action_type' => 'internal_note',
            'reason' => 'Periksa apakah kabel grounding terlepas',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'intervention_internal_note',
        ]);
    }

    public function test_admin_can_view_users_management_page_and_filter(): void
    {
        $response = $this->actingAs($this->admin)->get(route('users.index'));
        $response->assertOk();
        $response->assertViewHas(['users', 'technicians', 'operators', 'stats', 'plants']);
        $response->assertSee('Pengguna');
        $response->assertSee('Akun Teknisi');
        $response->assertSee('Akun User / Operator');

        // Test filter by role technician
        $techResponse = $this->actingAs($this->admin)->get(route('users.index', ['role' => 'technician']));
        $techResponse->assertOk();
        $techResponse->assertSee($this->technician1->name);

        // Test filter by role operator
        $opResponse = $this->actingAs($this->admin)->get(route('users.index', ['role' => 'operator']));
        $opResponse->assertOk();
        $opResponse->assertSee($this->operator->name);
    }

    public function test_admin_can_view_reports_page_and_export(): void
    {
        $response = $this->actingAs($this->admin)->get(route('reports.index'));
        $response->assertOk();
        $response->assertViewHas(['tickets', 'plants', 'categories', 'stats', 'locations']);
        $response->assertSee('Riwayat &amp; Rekap Data', false);
        $response->assertSee('Total Tiket Bulan Ini');
        $response->assertSee('Ekspor Rekap Laporan');
        $response->assertSee('Ekspor Laporan');
        $response->assertSee('Export Excel');
        $response->assertSee('Export CSV');

        // Test export CSV
        $csvResponse = $this->actingAs($this->admin)->get(route('reports.export-csv'));
        $csvResponse->assertOk();
    }

    public function test_admin_can_export_reports_with_specific_date_and_date_range(): void
    {
        $ticketPast = Ticket::create([
            'ticket_number' => 'TRB-2026-00010',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'low',
            'status' => 'open',
            'description' => 'Tiket masa lalu',
        ]);
        $ticketPast->created_at = now()->subDays(10);
        $ticketPast->save();

        $ticketTarget = Ticket::create([
            'ticket_number' => 'TRB-2026-00011',
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'high',
            'status' => 'open',
            'description' => 'Tiket target',
        ]);
        $ticketTarget->created_at = now()->subDays(2);
        $ticketTarget->save();

        $targetDate = now()->subDays(2)->format('Y-m-d');

        // Test export with single specific date
        $singleDateResponse = $this->actingAs($this->admin)->get(route('reports.export-csv', ['date' => $targetDate]));
        $singleDateResponse->assertOk();
        $this->assertStringContainsString(str_replace('-', '', $targetDate), $singleDateResponse->headers->get('content-disposition'));

        // Test export with date range
        $startDate = now()->subDays(3)->format('Y-m-d');
        $endDate = now()->format('Y-m-d');
        $rangeResponse = $this->actingAs($this->admin)->get(route('reports.export-excel', [
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));
        $rangeResponse->assertOk();
        $this->assertStringContainsString(str_replace('-', '', $startDate), $rangeResponse->headers->get('content-disposition'));

        // Test export collection directly filters records by date
        $exportSingle = new TicketReportExport(['date' => $targetDate]);
        $collectionSingle = $exportSingle->collection();
        $this->assertTrue($collectionSingle->contains('id', $ticketTarget->id));
        $this->assertFalse($collectionSingle->contains('id', $ticketPast->id));
    }

    public function test_admin_can_view_monitoring_tiket_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('tickets.index'));
        $response->assertOk();
        $response->assertViewHas(['tickets', 'plants', 'stats', 'claimActivities']);
        $response->assertSee('Monitoring Tiket');
        $response->assertSee('Pencarian Tiket');
        $response->assertSee('Daftar Seluruh Tiket');
        $response->assertSee('Respons Klaim Teknisi');
    }

    public function test_admin_can_view_data_master_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('machines.index'));
        $response->assertOk();
        $response->assertViewHas(['machines', 'plants', 'technicians', 'operators']);
        $response->assertSee('Manajemen Data Master');
        $response->assertSee('Data Mesin');
        $response->assertSee('Data Pengguna');
        $response->assertSee('Data Teknisi');
        // Ensure "Pengguna & Teknisi" is removed from the sidebar navigation
        $response->assertDontSee('Pengguna &amp; Teknisi', false);

        // Test viewing Data Pengguna tab
        $userTabResponse = $this->actingAs($this->admin)->get(route('machines.index', ['tab' => 'pengguna']));
        $userTabResponse->assertOk();
        $userTabResponse->assertSee($this->operator->name);

        // Test viewing Data Teknisi tab
        $techTabResponse = $this->actingAs($this->admin)->get(route('machines.index', ['tab' => 'teknisi']));
        $techTabResponse->assertOk();
        $techTabResponse->assertSee($this->technician1->name);
    }

    public function test_public_user_can_access_ticket_creation_form_without_login_via_qr(): void
    {
        $response = $this->get(route('tickets.create', ['machine_id' => $this->machine->id]));
        $response->assertOk();
        $response->assertViewIs('tickets.public_create');
        $response->assertViewHas(['machines', 'categories', 'plants', 'departments', 'employees']);
        $response->assertSee('Pengajuan Trouble Ticket');
        $response->assertSee('Ketik nama atau NIK karyawan');
        $response->assertSee($this->machine->asset_code);
        // Ensure no sidebar / dashboard / logout drawer is present
        $response->assertDontSee('OPERATOR PORTAL');
        $response->assertDontSee('ADMIN CONSOLE');
        $response->assertDontSee('Keluar');
    }

    public function test_public_guest_can_submit_trouble_ticket_selecting_employee_from_database(): void
    {
        $response = $this->post(route('tickets.store'), [
            'machine_id' => $this->machine->id,
            'problem_category_id' => $this->category->id,
            'problem_type' => 'Gangguan Mesin (Breakdown)',
            'priority' => 'high',
            'description' => 'Suara berderit kencang pada bearing spindle utama mesin.',
            'reporter_id' => $this->operator->id,
            'captcha_expected' => '1234',
            'captcha_input' => '1234',
        ]);

        $ticket = Ticket::first();
        $response->assertRedirect(route('tickets.track', $ticket));

        $this->assertDatabaseHas('tickets', [
            'machine_id' => $this->machine->id,
            'reporter_id' => $this->operator->id,
            'created_by' => $this->operator->id,
            'priority' => 'high',
            'status' => 'open',
        ]);

        // Follow redirect to Pantau Status Tiket tracking page
        $trackResponse = $this->get(route('tickets.track', $ticket));
        $trackResponse->assertOk();
        $trackResponse->assertSee('Pantau Status Tiket');
        $trackResponse->assertSee($ticket->ticket_number);
        $trackResponse->assertSee('Perjalanan Tiket');
        $trackResponse->assertSee('Open');
        $trackResponse->assertSee('UPDATE TERAKHIR');
    }

    public function test_public_guest_submission_fails_if_reporter_not_in_database(): void
    {
        $response = $this->post(route('tickets.store'), [
            'machine_id' => $this->machine->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'medium',
            'description' => 'Ada kebocoran oli pelumas hidrolik di bagian bawah mesin.',
            'reporter_id' => 999999, // non-existent user
        ]);

        $response->assertSessionHasErrors(['reporter_id']);
    }

    public function test_public_guest_can_view_feedback_page_and_submit_rating(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-TEST-0099',
            'created_by' => $this->operator->id,
            'reporter_id' => $this->operator->id,
            'machine_id' => $this->machine->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'medium',
            'status' => 'resolved',
            'description' => 'Kerusakan bearing pompa telah diperbaiki.',
        ]);

        $response = $this->get(route('tickets.feedback', $ticket));
        $response->assertOk();
        $response->assertSee('Konfirmasi & Feedback');
        $response->assertSee('Perbaikan telah selesai');
        $response->assertSee('Laporan Hasil Perbaikan');
        $response->assertSee('Bagaimana pengalaman perbaikannya?');

        // Submit feedback from public view
        $postResponse = $this->post(route('tickets.close', $ticket), [
            'rating' => 5,
            'notes' => 'Mesin sudah kembali normal, terima kasih tim R&M.',
            'from_public' => 1,
        ]);

        $postResponse->assertRedirect(route('tickets.track', $ticket));
        $this->assertDatabaseHas('ticket_feedbacks', [
            'ticket_id' => $ticket->id,
            'rating' => 5,
        ]);

        $ticket->refresh();
        $this->assertEquals('closed', $ticket->status);
    }

    public function test_user_cannot_rate_when_ticket_is_not_resolved(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-TEST-0100',
            'created_by' => $this->operator->id,
            'reporter_id' => $this->operator->id,
            'machine_id' => $this->machine->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'high',
            'status' => 'in_progress',
            'description' => 'Motor fan bergetar abnormal.',
        ]);

        // Feedback page should show locked notice
        $response = $this->get(route('tickets.feedback', $ticket));
        $response->assertOk();
        $response->assertSee('Perbaikan Sedang Berlangsung');
        $response->assertSee('Rating Belum Tersedia');
        $response->assertDontSee('Kirim Feedback');

        // Attempting to post rating directly should fail and redirect back
        $postResponse = $this->from(route('tickets.feedback', $ticket))->post(route('tickets.close', $ticket), [
            'rating' => 5,
            'notes' => 'Mencoba memberi rating sebelum selesai.',
            'from_public' => 1,
        ]);

        $postResponse->assertRedirect(route('tickets.feedback', $ticket));
        $postResponse->assertSessionHas('error');

        $ticket->refresh();
        $this->assertEquals('in_progress', $ticket->status);
        $this->assertDatabaseMissing('ticket_feedbacks', [
            'ticket_id' => $ticket->id,
        ]);
    }

    public function test_logged_in_technician_cannot_submit_feedback_for_ticket(): void
    {
        $ticket = Ticket::create([
            'ticket_number' => 'TRB-TEST-0101',
            'created_by' => $this->operator->id,
            'reporter_id' => $this->operator->id,
            'machine_id' => $this->machine->id,
            'problem_category_id' => $this->category->id,
            'priority' => 'high',
            'status' => 'resolved',
            'description' => 'Motor fan telah selesai diperbaiki.',
            'resolved_at' => now(),
        ]);

        // Feedback page as technician should show notice that account cannot rate
        $response = $this->actingAs($this->technician1)->get(route('tickets.feedback', $ticket));
        $response->assertOk();
        $response->assertSee('Akun Tidak Memiliki Akses Penilaian');
        $response->assertDontSee('Kirim Feedback');

        // Attempting to post rating as technician should fail gracefully
        $postResponse = $this->actingAs($this->technician1)
            ->from(route('tickets.feedback', $ticket))
            ->post(route('tickets.close', $ticket), [
                'rating' => 5,
                'notes' => 'Teknisi mencoba menilai pekerjaannya sendiri.',
                'from_public' => 1,
            ]);

        $postResponse->assertRedirect(route('tickets.feedback', $ticket));
        $postResponse->assertSessionHas('error');

        $ticket->refresh();
        $this->assertEquals('resolved', $ticket->status);
        $this->assertDatabaseMissing('ticket_feedbacks', [
            'ticket_id' => $ticket->id,
        ]);
    }
}
