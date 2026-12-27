@extends('exports.layout')

@section('title', 'Laporan Verifikasi Pembayaran')
@section('heading', 'Laporan Data Pembayaran Pasien - Poliklinik')

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Pasien</th>
                <th>No. RM</th>
                <th>Poli</th>
                <th>Dokter</th>
                <th>Tgl Periksa</th>
                <th class="text-right">Biaya</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihans as $index => $periksa)
            @php
                $daftar = $periksa->daftarPoli;
                $pasien = $daftar?->pasien;
                $dokter = $daftar?->jadwalPeriksa?->dokter;
                $poli   = $dokter?->poli;
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $pasien->nama ?? '-' }}</td>
                <td>{{ $pasien->no_rm ?? '-' }}</td>
                <td>{{ $poli->nama_poli ?? '-' }}</td>
                <td>{{ $dokter->nama ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</td>
                <td class="text-right">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</td>
                <td class="text-center">{{ ucwords(str_replace('_', ' ', $periksa->status_pembayaran ?? 'belum_bayar')) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada data pembayaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('footer')
    Total Transaksi: {{ $tagihans->count() }}
@endsection
