<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Dokter</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #2d4499; padding-bottom: 10px; }
        .header h2 { margin: 0 0 4px 0; color: #1e293b; font-size: 16px; }
        .header p { margin: 0; color: #64748b; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #2d4499; color: #ffffff; font-size: 10px; text-transform: uppercase; }
        tr:nth-child(even) td { background-color: #f8fafc; }
        .text-center { text-align: center; }
        .footer { margin-top: 16px; font-size: 9px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Dokter - Poliklinik</h2>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Dokter</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Poli</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokters as $index => $dokter)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $dokter->nama }}</td>
                <td>{{ $dokter->email }}</td>
                <td>{{ $dokter->no_ktp ?? '-' }}</td>
                <td>{{ $dokter->no_hp ?? '-' }}</td>
                <td>{{ $dokter->poli->nama_poli ?? '-' }}</td>
                <td>{{ $dokter->alamat ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data dokter.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Dokter: {{ $dokters->count() }}
    </div>
</body>
</html>
