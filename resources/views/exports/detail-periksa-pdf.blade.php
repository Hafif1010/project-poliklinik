@extends('exports.layout')

@section('title', 'Detail Hasil Pemeriksaan')
@section('heading', 'Detail Hasil Pemeriksaan & Resep Obat')

@section('content')
    @php
        $daftar = $periksa->daftarPoli;
        $pasien = $daftar?->pasien;
        $jadwal = $daftar?->jadwalPeriksa;
        $dokter = $jadwal?->dokter;
        $poli   = $dokter?->poli;
    @endphp

    <div class="meta">
        <table>
            <tr>
                <td style="width: 120px;"><strong>Nama Pasien</strong></td>
                <td>: {{ $pasien->nama ?? '-' }}</td>
                <td style="width: 120px;"><strong>Poli</strong></td>
                <td>: {{ $poli->nama_poli ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>No. Rekam Medis</strong></td>
                <td>: {{ $pasien->no_rm ?? '-' }}</td>
                <td><strong>Dokter</strong></td>
                <td>: {{ $dokter->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>No. Antrian</strong></td>
                <td>: {{ $daftar->no_antrian ?? '-' }}</td>
                <td><strong>Jadwal</strong></td>
                <td>: {{ $jadwal->hari ?? '-' }}, {{ $jadwal->jam_mulai ?? '' }} - {{ $jadwal->jam_selesai ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Periksa</strong></td>
                <td>: {{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</td>
                <td><strong>Keluhan</strong></td>
                <td>: {{ $daftar->keluhan ?: '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="section-title">Catatan Dokter</div>
    <div class="box">
        {{ $periksa->catatan ?: 'Tidak ada catatan dokter.' }}
    </div>

    <div class="section-title">Daftar Obat yang Diresepkan</div>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($periksa->detailPeriksas as $index => $detail)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $detail->obat->nama_obat ?? '-' }}</td>
                <td>{{ $detail->obat->kemasan ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($detail->obat->harga ?? 0, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Tidak ada obat yang diresepkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        Total Biaya Pemeriksaan (Termasuk Jasa Dokter): Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
    </div>
@endsection
