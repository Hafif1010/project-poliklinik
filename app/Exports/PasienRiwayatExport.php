<?php

namespace App\Exports;

use App\Models\DaftarPoli;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PasienRiwayatExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected int $pasienId;

    public function __construct(int $pasienId)
    {
        $this->pasienId = $pasienId;
    }

    public function collection()
    {
        return DaftarPoli::with(['jadwalPeriksa.dokter.poli', 'periksas'])
            ->where('id_pasien', $this->pasienId)
            ->latest()
            ->orderByDesc('id')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Poli', 'Dokter', 'Jadwal', 'Tgl Daftar', 'No. Antrian', 'Status'];
    }

    public function map($daftar): array
    {
        static $no = 0;
        $no++;

        $jadwal = $daftar->jadwalPeriksa;
        $dokter = $jadwal?->dokter;
        $poli   = $dokter?->poli;
        $jadwalText = $jadwal ? ($jadwal->hari . ' (' . $jadwal->jam_mulai . ' - ' . $jadwal->jam_selesai . ')') : '-';

        return [
            $no,
            $poli->nama_poli ?? '-',
            $dokter->nama ?? '-',
            $jadwalText,
            $daftar->created_at?->format('d/m/Y') ?? '-',
            $daftar->no_antrian,
            $daftar->periksas->isNotEmpty() ? 'Sudah Diperiksa' : 'Menunggu',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
