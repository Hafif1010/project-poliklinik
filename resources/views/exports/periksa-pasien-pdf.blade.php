@extends('exports.layout')

@section('title', 'Daftar Antrian Periksa Pasien')
@section('heading', 'Daftar Pasien Periksa - Poliklinik')
@section('subheading', 'Dokter: ' . ($dokter->nama ?? '-') . ' | Dicetak: ' . now()->format('d/m/Y H:i'))

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th class="text-center">No. Antrian</th>
                <th>Nama Pasien</th>
                <th>No. RM</th>
                <th>Jadwal</th>
                <th>Keluhan</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarPasien as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $item->no_antrian }}</td>
                <td>{{ $item->pasien->nama ?? '-' }}</td>
                <td>{{ $item->pasien->no_rm ?? '-' }}</td>
                <td>{{ $item->jadwalPeriksa->hari ?? '-' }} ({{ $item->jadwalPeriksa->jam_mulai ?? '' }} - {{ $item->jadwalPeriksa->jam_selesai ?? '' }})</td>
                <td>{{ $item->keluhan ?? '-' }}</td>
                <td class="text-center">{{ $item->periksas->isNotEmpty() ? 'Sudah Diperiksa' : 'Menunggu' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada pasien yang mendaftar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('footer')
    Total Pendaftar: {{ $daftarPasien->count() }}
@endsection
