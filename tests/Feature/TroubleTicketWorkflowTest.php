<?php

namespace Tests\Feature;

use App\Models\AuditLog;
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
        $this->assertStringStartsWith('TRB-' . date('Y') . '-', $ticket->ticket_number);
        $this->assertCount(1, $ticket->damageAttachments);

        // Step 2: Technician 1 claims the ticket (Atomic Claim)
        $claimResponse = $this->actingAs($this->technician1)->post(route('tickets.claim', $ticket));
        $claimResponse->assertRedirect(route('tickets.show', $ticket));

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
        $this->assertEquals('resolved', $ticket->status);
        $this->assertNotNull($ticket->repairReport);
        $this->assertCount(1, $ticket->repairAttachments);

        // Step 6: Operator reviews and confirms closed with 5-star rating
        $closeResponse = $this->actingAs($this->operator)->post(route('tickets.close', $ticket), [
            'rating' => 5,
            'notes' => 'Mesin sudah dapat beroperasi dengan normal kembali.',
        ]);

        $ticket->refresh();
        $this->assertEquals('closed', $ticket->status);
        $this->assertEquals(5, $ticket->feedback->rating);
        $this->assertTrue($ticket->feedback->is_accepted);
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
    }
}
