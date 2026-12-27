<?php

namespace App\Exports;

use App\Models\DaftarPoli;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PeriksaPasienExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected int $dokterId;

    public function __construct(int $dokterId)
    {
        $this->dokterId = $dokterId;
    }

    public function collection()
    {
        return DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) {
                $query->where('id_dokter', $this->dokterId);
            })
            ->orderBy('no_antrian')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'No Antrian', 'Nama Pasien', 'No. RM', 'Jadwal', 'Keluhan', 'Status'];
    }

    public function map($daftar): array
    {
        static $no = 0;
        $no++;

        $jadwal = $daftar->jadwalPeriksa;
        $jadwalText = $jadwal ? ($jadwal->hari . ' (' . $jadwal->jam_mulai . ' - ' . $jadwal->jam_selesai . ')') : '-';

        return [
            $no,
            $daftar->no_antrian,
            $daftar->pasien->nama ?? '-',
            $daftar->pasien->no_rm ?? '-',
            $jadwalText,
            $daftar->keluhan ?? '-',
            $daftar->periksas->isNotEmpty() ? 'Sudah Diperiksa' : 'Menunggu',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
