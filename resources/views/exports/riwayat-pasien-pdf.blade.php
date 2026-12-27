@extends('exports.layout')

@section('title', 'Riwayat Pemeriksaan Pasien')
@section('heading', 'Laporan Riwayat Pemeriksaan Pasien - Poliklinik')
@section('subheading', 'Dokter: ' . ($dokter->nama ?? '-') . ' (' . ($dokter->poli->nama_poli ?? '-') . ') | Dicetak: ' . now()->format('d/m/Y H:i'))

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th class="text-center">Antrian</th>
                <th>Nama Pasien</th>
                <th>Keluhan</th>
                <th>Tgl Periksa</th>
                <th>Catatan Dokter</th>
                <th>Obat</th>
                <th class="text-right">Biaya</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayatPasien as $index => $periksa)
            @php
                $daftar = $periksa->daftarPoli;
                $obatNames = $periksa->detailPeriksas
                    ->map(fn($d) => $d->obat->nama_obat ?? '')
                    ->filter()
                    ->implode(', ');
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $daftar->no_antrian ?? '-' }}</td>
                <td>{{ $daftar->pasien->nama ?? '-' }}</td>
                <td>{{ $daftar->keluhan ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</td>
                <td>{{ $periksa->catatan ?: '-' }}</td>
                <td>{{ $obatNames ?: '-' }}</td>
                <td class="text-right">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada riwayat pemeriksaan pasien.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('footer')
    Total Pemeriksaan: {{ $riwayatPasien->count() }}
@endsection
