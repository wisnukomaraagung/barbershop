<?php

namespace App\Exports;

use App\Models\Keuangan;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KeuanganExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        protected ?string $mulai = null,
        protected ?string $selesai = null,
        protected ?string $tipe = null,
        protected ?string $kategori = null
    ) {}

    public function title(): string
    {
        return 'Laporan Keuangan';
    }

    public function collection(): Collection
    {
        $query = Keuangan::with('booking')->orderBy('tanggal')->orderBy('id');

        if ($this->mulai) {
            $query->whereDate('tanggal', '>=', $this->mulai);
        }
        if ($this->selesai) {
            $query->whereDate('tanggal', '<=', $this->selesai);
        }
        if ($this->tipe && in_array($this->tipe, ['pemasukan', 'pengeluaran'])) {
            $query->where('tipe', $this->tipe);
        }
        if ($this->kategori) {
            $query->where('kategori', $this->kategori);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Tipe', 'Kategori', 'Keterangan', 'Jumlah (Rp)', 'Sumber', 'Booking ID'];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $row->tanggal instanceof Carbon ? $row->tanggal->format('d/m/Y') : $row->tanggal,
            ucfirst($row->tipe),
            $row->kategori,
            $row->keterangan ?? '-',
            $row->jumlah,
            ucfirst($row->sumber),
            $row->booking_id ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
