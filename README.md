# SIMWT - Sistem Informasi Maintenance & Trouble Ticket
### PT Mada Wikri Tunggal

Website sistem informasi pengelolaan pelaporan gangguan/kerusakan mesin, proses penugasan & klaim teknisi Repair & Maintenance (R&M), pelaporan tindakan perbaikan, konfirmasi & rating hasil oleh pelapor, hingga kontrol manajerial Admin serta Audit Trail.

---

## 🛠️ Tech Stack
- **Framework**: Laravel 11/12 (PHP 8.3+)
- **Database**: MySQL 8.x (Database: `simwt_trouble_ticket`)
- **Frontend**: Laravel Blade + Tailwind CSS + Alpine.js
- **QR Code Engine**: `simplesoftwareio/simple-qrcode` (Scan QR & Cetak Label Mesin)
- **Reporting Engine**: `maatwebsite/excel` (Export Rekap Tiket ke .xlsx dan .csv)

---

## 👥 Akun Uji Coba (Demo Credentials)

| Role | Username / NIK | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` / `ADM001` | `password` | Akses penuh, monitoring realtime, intervensi, master data, dan audit trail |
| **Teknisi R&M** | `teknisi1` / `TEK001` | `password` | Antrean tiket, klaim atomic, pending sparepart, submit laporan perbaikan & foto |
| **Operator** | `operator1` / `OPR001` | `password` | Ajukan tiket trouble, pantau status, konfirmasi perbaikan & rating bintang 1-5 |

> **Catatan Login**: Form login mendukung input menggunakan **NIK, Username, maupun Email**.

---

## 🚀 Fitur yang Telah Diimplementasikan Sesuai Flowchart & Dokumen

1. **Alur Pelaporan Operator**:
   - Pengajuan trouble ticket dengan pemilihan mesin (mendukung prefill via QR Code), kategori masalah, prioritas, dan unggah foto kerusakan.
   - Penomoran tiket otomatis unik: `TRB-YYYY-NNNN` (contoh: `TRB-2026-0001`).
   - Monitoring tiket pribadi secara terkoordinasi.
   - Konfirmasi penutupan tiket saat status `Resolved` (Rating 1-5 bintang + ulasan) -> Status menjadi `Closed`.
   - Fasilitas tolak hasil jika perbaikan belum tuntas -> Tiket kembali ke teknisi (`In Progress`).

2. **Alur Teknisi Repair & Maintenance (R&M)**:
   - Antrean tiket masuk (`Open`) dengan klaim atomik anti double-claim (`DB::transaction` + `lockForUpdate`).
   - Daftar pekerjaan aktif teknisi (`In Progress` dan `Pending`).
   - Update status kendala ke `Pending` dengan alasan (misal: Pending Sparepart) dan catatan tindak lanjut.
   - Form laporan penyelesaian perbaikan: Analisis temuan akar masalah, tindakan perbaikan, input dinamis suku cadang (spareparts) yang dipakai, dan unggah foto bukti pekerjaan perbaikan -> Status menjadi `Resolved`.

3. **Alur Administrator**:
   - Dashboard analitik KPI (Total, Open, In Progress, Pending, Resolved, Closed, Critical, Mesin Aktif, Teknisi Tersedia).
   - Monitoring tiket real-time lintas plant dan departemen.
   - Fitur Buat Tiket atas nama Operator lapangan: mencatat `created_by` (Admin) dan `reporter_id` (Operator) secara terpisah.
   - Intervensi administratif: Override / Reassign teknisi dan ubah tingkat prioritas tiket wajib menyertakan alasan.
   - Master Data Mesin: Tambah, edit, nonaktifkan mesin, dan generate / cetak label QR Code mesin.
   - Master Data Pengguna: Manajemen akun Operator, Teknisi, dan Admin.
   - Rekap & Ekspor Laporan: Filter berdasarkan rentang tanggal, status, prioritas, plant, serta unduh file Excel (.xlsx) dan CSV.
   - Audit Trail lengkap: Merekam seluruh aksi kritis, nilai sebelum/sesudah, identitas pelaku, dan IP address.

---

## 💻 Cara Menjalankan Aplikasi

Jika Anda ingin menjalankan server lokal:

```bash
php artisan serve
```

Buka peramban di: `http://127.0.0.1:8000`
