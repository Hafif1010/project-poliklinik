<?php

namespace App\Exports;

use App\Models\Periksa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PasienPembayaranExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected int $pasienId;

    public function __construct(int $pasienId)
    {
        $this->pasienId = $pasienId;
    }

    public function collection()
    {
        return Periksa::with(['daftarPoli.jadwalPeriksa.dokter.poli'])
            ->whereHas('daftarPoli', function ($q) {
                $q->where('id_pasien', $this->pasienId);
            })
            ->latest('tgl_periksa')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Poli', 'Dokter', 'Tgl Periksa', 'Biaya (Rp)', 'Status Pembayaran'];
    }

    public function map($periksa): array
    {
        static $no = 0;
        $no++;

        $daftar = $periksa->daftarPoli;
        $dokter = $daftar?->jadwalPeriksa?->dokter;
        $poli   = $dokter?->poli;

        return [
            $no,
            $poli->nama_poli ?? '-',
            $dokter->nama ?? '-',
            \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i'),
            $periksa->biaya_periksa,
            ucwords(str_replace('_', ' ', $periksa->status_pembayaran ?? 'belum_bayar')),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
