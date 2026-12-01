<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Machine;
use App\Models\Plant;
use App\Models\ProblemCategory;
use App\Models\RepairReport;
use App\Models\Ticket;
use App\Models\TicketAssignment;
use App\Models\TicketFeedback;
use App\Models\TicketStatusHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Plants
        $plant1 = Plant::create([
            'code' => 'PLT-01',
            'name' => 'Plant 1 - Kawasan Industri MM2100 Cikarang',
            'address' => 'Jl. Bali I Blok J-1, Cikarang Barat, Bekasi',
            'is_active' => true,
        ]);

        $plant2 = Plant::create([
            'code' => 'PLT-02',
            'name' => 'Plant 2 - Bandung',
            'address' => 'JL. Raya Nanjung, Sukawangi Kidul Kp N, Jelegong, Kec. Soreang, Kabupaten Bandung',
            'is_active' => true,
        ]);

        $plant3 = Plant::create([
            'code' => 'PLT-03',
            'name' => 'Plant 3 - Cikarang',
            'address' => 'Jl. Bali I Blok J-1, Cikarang Barat, Bekasi',
            'is_active' => true,
        ]);

        $plant4 = Plant::create([
            'code' => 'PLT-04',
            'name' => 'Plant 4 - Cikarang',
            'address' => 'Jl. Bali I Blok J-1, Cikarang Barat, Bekasi',
            'is_active' => true,
        ]);

        // 2. Departments
        $deptStamping = Department::create([
            'code' => 'PRODUKSI',
            'name' => 'Produksi Stamping & Press',
            'description' => 'Divisi pengerjaan komponen plat baja stamping',
        ]);

        $deptWelding = Department::create([
            'code' => 'QUALITY CONTROL',
            'name' => 'QC',
            'description' => 'Divisi pengecekan kualitas',
        ]);

        $deptMaintenance = Department::create([
            'code' => 'RM',
            'name' => 'Repair & Maintenance (R&M)',
            'description' => 'Divisi pemeliharaan dan perbaikan mesin pabrik',
        ]);

        $deptQc = Department::create([
            'code' => 'MKT',
            'name' => 'MARKETING',
            'description' => 'Divisi pemasaran produk',
        ]);

        // 3. Problem Categories
        $catMekanik = ProblemCategory::create([
            'name' => 'Kerusakan Mekanikal',
            'description' => 'Masalah pada gear, rantai, bearing, die, atau shaft macet',
        ]);

        $catElektrik = ProblemCategory::create([
            'name' => 'Kerusakan Elektrikal',
            'description' => 'Kelistrikan, inverter, kontaktor, relay, atau kabel putus',
        ]);

        $catHidrolik = ProblemCategory::create([
            'name' => 'Sistem Hidrolik & Pneumatik',
            'description' => 'Kebocoran seal silinder, tekanan pompa drop, katup solenoid macet',
        ]);

        $catSensor = ProblemCategory::create([
            'name' => 'Sensor, PLC & Otomasi',
            'description' => 'Sensor error, PLC alarm, touch panel / HMI blank',
        ]);

        $catOverheat = ProblemCategory::create([
            'name' => 'Overheat & Sistem Pendingin',
            'description' => 'Suhu motor tinggi, chiller mati, sirkulasi oli pendingin terhambat',
        ]);

        // 4. Machines
        $mc1 = Machine::create([
            'asset_code' => 'MC-STP-01',
            'name' => 'Press Stamping Machine Aida 300T',
            'category' => 'Press Machine',
            'plant_id' => $plant1->id,
            'department_id' => $deptStamping->id,
            'line_area' => 'Line Stamping A',
            'specific_location' => 'Bay 3 Sisi Utara',
            'status' => 'operational',
        ]);

        $mc2 = Machine::create([
            'asset_code' => 'MC-STP-02',
            'name' => 'Press Stamping Machine Komatsu 500T',
            'category' => 'Press Machine',
            'plant_id' => $plant1->id,
            'department_id' => $deptStamping->id,
            'line_area' => 'Line Stamping B',
            'specific_location' => 'Bay 4 Sisi Timur',
            'status' => 'under_maintenance',
        ]);

        $mc3 = Machine::create([
            'asset_code' => 'MC-WLD-01',
            'name' => 'Robotic Welder Fanuc Arc Mate 120i',
            'category' => 'Robotics',
            'plant_id' => $plant1->id,
            'department_id' => $deptWelding->id,
            'line_area' => 'Welding Cell 2',
            'specific_location' => 'Stasiun 3',
            'status' => 'operational',
        ]);

        $mc4 = Machine::create([
            'asset_code' => 'MC-CNC-01',
            'name' => 'CNC Milling Mazak VCN-530C',
            'category' => 'CNC Machining',
            'plant_id' => $plant2->id,
            'department_id' => $deptMaintenance->id,
            'line_area' => 'Tooling & Workshop',
            'specific_location' => 'Workshop Blok C',
            'status' => 'operational',
        ]);

        // 5. Users
        $admin = User::create([
            'nik' => 'ADM001',
            'username' => 'admin',
            'name' => 'Super Administrator (Admin R&M)',
            'email' => 'admin@madawikri.co.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'plant_id' => $plant1->id,
            'department_id' => $deptMaintenance->id,
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        $operator1 = User::create([
            'nik' => 'OPR001',
            'username' => 'operator1',
            'name' => 'Thanos Babi (Operator Stamping)',
            'email' => 'thanos.operator@madawikri.co.id',
            'password' => Hash::make('password'),
            'role' => 'operator',
            'plant_id' => $plant1->id,
            'department_id' => $deptStamping->id,
            'phone' => '081298765431',
            'is_active' => true,
        ]);

        $operator2 = User::create([
            'nik' => 'OPR002',
            'username' => 'operator2',
            'name' => 'Kunyuk Jawa (Operator Welding)',
            'email' => 'ahmad.operator@madawikri.co.id',
            'password' => Hash::make('password'),
            'role' => 'operator',
            'plant_id' => $plant1->id,
            'department_id' => $deptWelding->id,
            'phone' => '081298765432',
            'is_active' => true,
        ]);

        $teknisi1 = User::create([
            'nik' => 'TEK001',
            'username' => 'teknisi1',
            'name' => 'Balmong Putra (Teknisi Hidrolik & Mekanik)',
            'email' => 'balmond.teknisi@madawikri.co.id',
            'password' => Hash::make('password'),
            'role' => 'technician',
            'plant_id' => $plant1->id,
            'department_id' => $deptMaintenance->id,
            'phone' => '085612345671',
            'is_active' => true,
        ]);

        $teknisi2 = User::create([
            'nik' => 'TEK002',
            'username' => 'teknisi2',
            'name' => 'Cikur Kebakar (Teknisi Listrik & PLC)',
            'email' => 'cikur.teknisi@madawikri.co.id',
            'password' => Hash::make('password'),
            'role' => 'technician',
            'plant_id' => $plant1->id,
            'department_id' => $deptMaintenance->id,
            'phone' => '085612345672',
            'is_active' => true,
        ]);

        // 6. Sample Tickets
        // Tiket 1: Open (menunggu klaim teknisi)
        $t1 = Ticket::create([
            'ticket_number' => 'TRB-'.date('Y').'-0001',
            'created_by' => $operator1->id,
            'reporter_id' => $operator1->id,
            'machine_id' => $mc1->id,
            'problem_category_id' => $catMekanik->id,
            'priority' => 'high',
            'status' => 'open',
            'description' => 'Terdengar bunyi gesekan kasar abnormal pada slide guide mesin Press Aida saat stroke turun.',
            'created_at' => now()->subHours(3),
        ]);

        TicketStatusHistory::create([
            'ticket_id' => $t1->id,
            'changed_by' => $operator1->id,
            'from_status' => 'none',
            'to_status' => 'open',
            'reason' => 'Tiket baru diajukan oleh Operator',
            'notes' => 'Laporan awal kerusakan',
            'created_at' => now()->subHours(3),
        ]);

        // Tiket 2: In Progress (diklaim oleh Teknisi 1)
        $t2 = Ticket::create([
            'ticket_number' => 'TRB-'.date('Y').'-0002',
            'created_by' => $operator2->id,
            'reporter_id' => $operator2->id,
            'machine_id' => $mc3->id,
            'problem_category_id' => $catSensor->id,
            'priority' => 'critical',
            'status' => 'in_progress',
            'description' => 'Robotic welding berhenti mendadak dengan indikator Error Alarm 402 Servo Overload di Axis 3.',
            'claimed_at' => now()->subHours(2),
            'created_at' => now()->subHours(4),
        ]);

        TicketAssignment::create([
            'ticket_id' => $t2->id,
            'technician_id' => $teknisi2->id,
            'assigned_by' => $teknisi2->id,
            'type' => 'claimed',
            'status' => 'active',
            'reason' => 'Teknisi mengklaim tiket dari antrean pekerjaan terbuka',
            'assigned_at' => now()->subHours(2),
            'accepted_at' => now()->subHours(2),
        ]);

        TicketStatusHistory::create([
            'ticket_id' => $t2->id,
            'changed_by' => $teknisi2->id,
            'from_status' => 'open',
            'to_status' => 'in_progress',
            'reason' => 'Tiket diklaim teknisi dan mulai diperiksa di lapangan',
            'created_at' => now()->subHours(2),
        ]);

        // Tiket 3: Pending Sparepart
        $t3 = Ticket::create([
            'ticket_number' => 'TRB-'.date('Y').'-0003',
            'created_by' => $admin->id,
            'reporter_id' => $operator1->id,
            'machine_id' => $mc2->id,
            'problem_category_id' => $catHidrolik->id,
            'priority' => 'high',
            'status' => 'pending',
            'pending_reason' => 'Menunggu Sparepart (Pending Sparepart)',
            'pending_notes' => 'Menunggu delivery Oil Seal Silinder Utama diameter 180mm dari vendor Parker.',
            'description' => 'Tekanan oli drop dari 210 bar ke 120 bar, terdapat rembesan oli di leher silinder hidrolik utama.',
            'claimed_at' => now()->subDays(1),
            'created_at' => now()->subDays(1)->subHours(2),
        ]);

        TicketAssignment::create([
            'ticket_id' => $t3->id,
            'technician_id' => $teknisi1->id,
            'assigned_by' => $admin->id,
            'type' => 'assigned',
            'status' => 'active',
            'reason' => 'Ditugaskan oleh Admin Maintenance kepada teknisi spesialis hidrolik',
            'assigned_at' => now()->subDays(1),
            'accepted_at' => now()->subDays(1),
        ]);

        TicketStatusHistory::create([
            'ticket_id' => $t3->id,
            'changed_by' => $teknisi1->id,
            'from_status' => 'in_progress',
            'to_status' => 'pending',
            'reason' => 'Pending Sparepart: Oil Seal 180mm stok habis di gudang, sedang PO darurat.',
            'created_at' => now()->subHours(18),
        ]);

        // Tiket 4: Resolved (menunggu konfirmasi & rating dari Operator)
        $t4 = Ticket::create([
            'ticket_number' => 'TRB-'.date('Y').'-0004',
            'created_by' => $operator1->id,
            'reporter_id' => $operator1->id,
            'machine_id' => $mc1->id,
            'problem_category_id' => $catElektrik->id,
            'priority' => 'medium',
            'status' => 'resolved',
            'description' => 'Tombol emergency stop di panel kontrol sebelah kiri tidak merespons saat ditekan.',
            'claimed_at' => now()->subHours(8),
            'resolved_at' => now()->subHour(),
            'created_at' => now()->subHours(10),
        ]);

        TicketAssignment::create([
            'ticket_id' => $t4->id,
            'technician_id' => $teknisi2->id,
            'assigned_by' => $teknisi2->id,
            'type' => 'claimed',
            'status' => 'completed',
            'assigned_at' => now()->subHours(8),
            'accepted_at' => now()->subHours(8),
        ]);

        RepairReport::create([
            'ticket_id' => $t4->id,
            'technician_id' => $teknisi2->id,
            'findings_analysis' => 'Kontak normally-closed (NC) pada switch Emergency Stop korosi dan kabel jumper longgar.',
            'action_taken' => 'Penggantian 1 unit contact block NC Schneider Electric 22mm, pengencangan terminal kabel, dan uji fungsi 5x berturut-turut aman.',
            'spareparts_used' => [
                ['name' => 'Contact Block NC 22mm Schneider', 'qty' => 1, 'unit' => 'pcs'],
            ],
            'additional_notes' => 'Sistem emergency berfungsi normal kembali. Disarankan pengecekan berkala bulanan.',
            'started_at' => now()->subHours(8),
            'finished_at' => now()->subHour(),
        ]);

        TicketStatusHistory::create([
            'ticket_id' => $t4->id,
            'changed_by' => $teknisi2->id,
            'from_status' => 'in_progress',
            'to_status' => 'resolved',
            'reason' => 'Perbaikan selesai dan diuji coba dengan hasil normal.',
            'created_at' => now()->subHour(),
        ]);

        // Tiket 5: Closed (selesai & dinilai oleh Operator)
        $t5 = Ticket::create([
            'ticket_number' => 'TRB-'.date('Y').'-0005',
            'created_by' => $operator2->id,
            'reporter_id' => $operator2->id,
            'machine_id' => $mc4->id,
            'problem_category_id' => $catOverheat->id,
            'priority' => 'low',
            'status' => 'closed',
            'description' => 'Level oli pelumas spindel berkurang dan suhu mencapai 55 derajat celcius.',
            'claimed_at' => now()->subDays(3),
            'resolved_at' => now()->subDays(2),
            'closed_at' => now()->subDays(2)->addHours(2),
            'created_at' => now()->subDays(3)->subHours(3),
        ]);

        TicketAssignment::create([
            'ticket_id' => $t5->id,
            'technician_id' => $teknisi1->id,
            'assigned_by' => $teknisi1->id,
            'type' => 'claimed',
            'status' => 'completed',
            'assigned_at' => now()->subDays(3),
            'accepted_at' => now()->subDays(3),
        ]);

        RepairReport::create([
            'ticket_id' => $t5->id,
            'technician_id' => $teknisi1->id,
            'findings_analysis' => 'Filter oli pendingin kotor tersumbat serpihan gram besi halus.',
            'action_taken' => 'Pembersihan filter oli spindle, pengurasan dan pengisian oli pelumas Shell Tellus S2 V46 sebanyak 5 Liter.',
            'spareparts_used' => [
                ['name' => 'Oli Shell Tellus S2 V46', 'qty' => 5, 'unit' => 'Liter'],
            ],
            'additional_notes' => 'Suhu stabil di kisaran 38-42 derajat celcius saat putaran 10.000 RPM.',
            'started_at' => now()->subDays(3),
            'finished_at' => now()->subDays(2),
        ]);

        TicketFeedback::create([
            'ticket_id' => $t5->id,
            'user_id' => $operator2->id,
            'rating' => 5,
            'notes' => 'Respon teknisi sangat cepat dan mesin langsung bisa digunakan untuk produksi kembali dengan lancar.',
            'is_accepted' => true,
            'confirmed_at' => now()->subDays(2)->addHours(2),
        ]);

        TicketStatusHistory::create([
            'ticket_id' => $t5->id,
            'changed_by' => $operator2->id,
            'from_status' => 'resolved',
            'to_status' => 'closed',
            'reason' => 'Operator menerima hasil perbaikan dan menutup tiket.',
            'created_at' => now()->subDays(2)->addHours(2),
        ]);

        // Audit Log Sample
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'seed_initial_data',
            'auditable_type' => 'System',
            'auditable_id' => 1,
            'old_values' => null,
            'new_values' => ['message' => 'Initial SIMWT database seeded successfully'],
            'reason' => 'System initialization',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Seeder Script',
            'created_at' => now(),
        ]);
    }
}
