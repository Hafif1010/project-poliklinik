@extends('exports.layout')

@section('title', 'Riwayat Pembayaran Pasien')
@section('heading', 'Laporan Tagihan & Pembayaran Pasien - Poliklinik')
@section('subheading', 'Pasien: ' . ($pasien->nama ?? '-') . ' (No. RM: ' . ($pasien->no_rm ?? '-') . ') | Dicetak: ' . now()->format('d/m/Y H:i'))

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Poli</th>
                <th>Dokter</th>
                <th>Tgl Periksa</th>
                <th class="text-right">Biaya</th>
                <th class="text-center">Status Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihans as $index => $periksa)
            @php
                $daftar = $periksa->daftarPoli;
                $dokter = $daftar?->jadwalPeriksa?->dokter;
                $poli   = $dokter?->poli;
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $poli->nama_poli ?? '-' }}</td>
                <td>{{ $dokter->nama ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</td>
                <td class="text-right">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</td>
                <td class="text-center">{{ ucwords(str_replace('_', ' ', $periksa->status_pembayaran ?? 'belum_bayar')) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data tagihan pembayaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('footer')
    Total Tagihan: {{ $tagihans->count() }}
@endsection
