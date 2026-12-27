@extends('exports.layout')

@section('title', 'Riwayat Pendaftaran Poli')
@section('heading', 'Riwayat Pendaftaran Poli Pasien - Poliklinik')
@section('subheading', 'Pasien: ' . ($pasien->nama ?? '-') . ' (No. RM: ' . ($pasien->no_rm ?? '-') . ') | Dicetak: ' . now()->format('d/m/Y H:i'))

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Poli</th>
                <th>Dokter</th>
                <th>Jadwal</th>
                <th>Tgl Daftar</th>
                <th class="text-center">No. Antrian</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarPolis as $index => $daftar)
            @php
                $jadwal = $daftar->jadwalPeriksa;
                $dokter = $jadwal?->dokter;
                $poli   = $dokter?->poli;
                $sudah  = $daftar->periksas->isNotEmpty();
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $poli->nama_poli ?? '-' }}</td>
                <td>{{ $dokter->nama ?? '-' }}</td>
                <td>{{ $jadwal->hari ?? '-' }} ({{ $jadwal->jam_mulai ?? '' }} - {{ $jadwal->jam_selesai ?? '' }})</td>
                <td>{{ $daftar->created_at?->format('d/m/Y') ?? '-' }}</td>
                <td class="text-center">{{ $daftar->no_antrian }}</td>
                <td class="text-center">{{ $sudah ? 'Sudah Diperiksa' : 'Menunggu' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada riwayat pendaftaran poli.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('footer')
    Total Pendaftaran: {{ $daftarPolis->count() }}
@endsection
