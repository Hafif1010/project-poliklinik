@extends('exports.layout')

@section('title', 'Jadwal Periksa Dokter')
@section('heading', 'Laporan Jadwal Periksa Dokter - Poliklinik')
@section('subheading', 'Dokter: ' . ($dokter->nama ?? '-') . ' (' . ($dokter->poli->nama_poli ?? '-') . ') | Dicetak: ' . now()->format('d/m/Y H:i'))

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwals as $index => $jadwal)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $jadwal->hari }}</td>
                <td>{{ date('H:i', strtotime($jadwal->jam_mulai)) }}</td>
                <td>{{ date('H:i', strtotime($jadwal->jam_selesai)) }}</td>
                <td class="text-center">{{ ucfirst($jadwal->status ?? 'aktif') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada jadwal periksa.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('footer')
    Total Jadwal: {{ $jadwals->count() }}
@endsection
