<?php

namespace App\Exports;

use App\Models\Periksa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminPembayaranExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Periksa::with(['daftarPoli.pasien', 'daftarPoli.jadwalPeriksa.dokter.poli'])
            ->latest('tgl_periksa')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama Pasien', 'No. RM', 'Poli', 'Dokter', 'Tgl Periksa', 'Biaya (Rp)', 'Status'];
    }

    public function map($periksa): array
    {
        static $no = 0;
        $no++;

        $daftar = $periksa->daftarPoli;
        $pasien = $daftar?->pasien;
        $dokter = $daftar?->jadwalPeriksa?->dokter;
        $poli   = $dokter?->poli;

        return [
            $no,
            $pasien->nama ?? '-',
            $pasien->no_rm ?? '-',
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
