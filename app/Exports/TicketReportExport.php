<?php

namespace App\Exports;

use App\Models\Ticket;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TicketReportExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @param  array<string, mixed>  $request
     */
    public function __construct(protected array $request) {}

    public function collection(): Enumerable
    {
        $query = Ticket::with(['machine.plant', 'machine.department', 'reporter', 'creator', 'activeAssignment.technician', 'problemCategory', 'repairReport', 'feedback']);

        if (! empty($this->request['plant_id'])) {
            $query->whereHas('machine', fn ($q) => $q->where('plant_id', $this->request['plant_id']));
        }

        if (! empty($this->request['line_area'])) {
            $query->whereHas('machine', fn ($q) => $q->where('line_area', $this->request['line_area']));
        }

        if (! empty($this->request['status'])) {
            $query->where('status', $this->request['status']);
        }

        if (! empty($this->request['priority'])) {
            $query->where('priority', $this->request['priority']);
        }

        if (! empty($this->request['date'])) {
            $query->whereDate('created_at', $this->request['date']);
        } else {
            if (! empty($this->request['start_date'])) {
                $query->whereDate('created_at', '>=', $this->request['start_date']);
            }

            if (! empty($this->request['end_date'])) {
                $query->whereDate('created_at', '<=', $this->request['end_date']);
            }
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Nomor Tiket',
            'Plant',
            'Kode Mesin',
            'Nama Mesin',
            'Kategori Masalah',
            'Prioritas',
            'Status',
            'Pelapor (Reporter)',
            'Pembuat Tiket (Created By)',
            'Teknisi Terakhir',
            'Deskripsi Gangguan',
            'Alasan Pending',
            'Temuan Teknisi',
            'Tindakan Perbaikan',
            'Rating User (1-5)',
            'Feedback User',
            'Waktu Lapor',
            'Waktu Selesai (Resolved)',
            'Waktu Ditutup (Closed)',
        ];
    }

    public function map($ticket): array
    {
        return [
            $ticket->ticket_number,
            $ticket->machine?->plant?->name ?? '-',
            $ticket->machine?->asset_code ?? '-',
            $ticket->machine?->name ?? '-',
            $ticket->problemCategory?->name ?? '-',
            strtoupper($ticket->priority),
            strtoupper(str_replace('_', ' ', $ticket->status)),
            $ticket->reporter?->name ?? '-',
            $ticket->creator?->name ?? '-',
            $ticket->activeAssignment?->technician?->name ?? '-',
            $ticket->description,
            $ticket->pending_reason.($ticket->pending_notes ? " ({$ticket->pending_notes})" : ''),
            $ticket->repairReport?->findings_analysis ?? '-',
            $ticket->repairReport?->action_taken ?? '-',
            $ticket->feedback?->rating ?? '-',
            $ticket->feedback?->notes ?? '-',
            $ticket->created_at?->format('d/m/Y H:i'),
            $ticket->resolved_at?->format('d/m/Y H:i') ?? '-',
            $ticket->closed_at?->format('d/m/Y H:i') ?? '-',
        ];
    }
}
