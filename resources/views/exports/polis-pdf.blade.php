@extends('exports.layout')

@section('title', 'Laporan Data Poli')
@section('heading', 'Laporan Data Poli - Poliklinik')

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th>Nama Poli</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($polis as $index => $poli)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $poli->nama_poli }}</td>
                <td>{{ $poli->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Belum ada data poli.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('footer')
    Total Poli: {{ $polis->count() }}
@endsection
