<?php

namespace App\Exports;

use App\Models\Keuangan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KeuanganExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        protected ?string $startDate = null,
        protected ?string $endDate = null,
        protected ?string $type = null
    ) {}

    public function collection(): Collection
    {
        $query = Keuangan::query()->with(['booking', 'creator'])->orderBy('transaction_date', 'desc');

        if ($this->startDate) {
            $query->whereDate('transaction_date', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('transaction_date', '<=', $this->endDate);
        }
        if ($this->type && in_array($this->type, ['pemasukan', 'pengeluaran'])) {
            $query->where('type', $this->type);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tanggal',
            'Tipe',
            'Kategori',
            'Jumlah (IDR)',
            'Keterangan',
            'Kode Booking Terkait',
            'Dicatat Oleh',
        ];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->transaction_date ? $row->transaction_date->format('d/m/Y') : '-',
            ucfirst($row->type),
            $row->category,
            $row->amount,
            $row->description ?? '-',
            $row->booking?->booking_code ?? '-',
            $row->creator?->name ?? 'Sistem',
        ];
    }
}
