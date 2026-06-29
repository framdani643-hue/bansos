<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 12px; }
        .title { font-size: 18px; font-weight: 700; }
        .meta { margin-top: 6px; font-size: 11px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; vertical-align: top; }
        th { background: #f3f4f6; text-align: left; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 10px; color: #666; text-align: right; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 999px; background: #eef2ff; color: #3730a3; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ $title }}</div>
        <div class="meta">
            @if(!empty($filters['tanggal_mulai']) && !empty($filters['tanggal_sampai']))
                Periode: {{ $filters['tanggal_mulai'] }} s/d {{ $filters['tanggal_sampai'] }}
            @endif
            @if(!empty($filters['periode']))
                | Periode SAW: {{ $filters['periode'] }}
            @endif
        </div>
    </div>

    @yield('content')

    <div class="footer">
        Dicetak: {{ now()->format('d M Y H:i') }}
    </div>
</body>
</html>

