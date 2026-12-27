<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Laporan Poliklinik')</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #2d4499; padding-bottom: 10px; }
        .header h2 { margin: 0 0 4px 0; color: #1e293b; font-size: 16px; }
        .header p { margin: 0; color: #64748b; font-size: 10px; }
        .meta { margin-bottom: 12px; font-size: 10px; color: #475569; }
        .meta table { width: 100%; border: none; margin: 0; }
        .meta td { border: none; padding: 2px 4px; background: transparent !important; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #2d4499; color: #ffffff; font-size: 10px; text-transform: uppercase; }
        tr:nth-child(even) td { background-color: #f8fafc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .section-title { font-size: 12px; font-weight: bold; color: #2d4499; margin: 14px 0 6px 0; }
        .box { border: 1px solid #cbd5e1; background: #f8fafc; padding: 8px 10px; border-radius: 4px; }
        .total-box { margin-top: 12px; border: 1px solid #2d4499; background: #eef2ff; padding: 10px 12px; text-align: right; font-size: 13px; font-weight: bold; color: #1e3a8a; }
        .footer { margin-top: 16px; font-size: 9px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>@yield('heading', 'Laporan Poliklinik')</h2>
        <p>@yield('subheading', 'Dicetak pada: ' . now()->format('d/m/Y H:i'))</p>
    </div>

    @yield('content')

    @hasSection('footer')
    <div class="footer">
        @yield('footer')
    </div>
    @endif
</body>
</html>
