<?php

namespace App\Exports;

use App\Models\Poli;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PoliExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Poli::all();
    }

    public function headings(): array
    {
        return ['No', 'Nama Poli', 'Keterangan'];
    }

    public function map($poli): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $poli->nama_poli,
            $poli->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
