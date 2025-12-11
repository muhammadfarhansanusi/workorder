<?php

namespace App\Exports;

use App\Models\WorkOrderHistory;
use Maatwebsite\Excel\Concerns\FromQuery;    // 👈 Perubahan: Menggunakan FromQuery
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping; // 👈 Perubahan: Menggunakan WithMapping

class WorkOrdersHistoryExport implements FromQuery, WithHeadings, WithMapping
{
    protected $start;
    protected $end;
    protected $search;

    public function __construct($start = null, $end = null, $search = null)
    {
        $this->start = $start;
        $this->end = $end;
        $this->search = $search;
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Builder
     * Metode ini mengembalikan Query Builder, BUKAN Collection
     */
    public function query()
    {
        $query = WorkOrderHistory::query()
            ->with(['workOrder', 'user']) // Eager Load relasi
            ->when($this->start, fn($q) => $q->whereDate('created_at', '>=', $this->start))
            ->when($this->end, fn($q) => $q->whereDate('created_at', '<=', $this->end))
            ->when($this->search, fn($q) => $q->where(fn($sub) =>
                $sub->where('status', 'LIKE', "%{$this->search}%")
                    ->orWhere('note', 'LIKE', "%{$this->search}%")
                    // Menggunakan orWhereHas untuk pencarian relasi
                    ->orWhereHas('workOrder', fn($w) => $w->where('title', 'LIKE', "%{$this->search}%"))
            ))
            ->latest();

        return $query; // 🚨 PENTING: Return query builder, JANGAN panggil ->get()
    }

    /**
     * @param WorkOrderHistory $history
     * Metode ini memetakan setiap baris data dari query ke array baris Excel
     */
    public function map($history): array
    {
        // 🚨 Pastikan properti dan relasi ini benar
        return [
            $history->work_order_id,
            optional($history->workOrder)->title,
            $history->status,
            $history->note,
            optional($history->user)->name ?? 'System',
            $history->created_at->format('d-m-Y H:i'),
        ];
    }

    /**
     * @return array
     * Metode ini mendefinisikan header kolom Excel
     */
    public function headings(): array
    {
        return ['WO ID', 'Judul WO', 'Status', 'Catatan', 'Oleh', 'Waktu'];
    }
}