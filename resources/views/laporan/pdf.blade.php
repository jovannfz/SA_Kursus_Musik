<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judulLaporan }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        .header {
            border-bottom: 2px solid #0B1D3A;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #0B1D3A;
        }
        .header p {
            margin: 4px 0 0 0;
            font-size: 11px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f1f5f9;
            font-size: 10px;
            text-transform: uppercase;
            color: #334155;
        }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SA Kursus Musik — {{ $judulLaporan }}</h1>
        <p>
            Dicetak pada: {{ date('d/m/Y H:i') }}
            @if ($tanggalMulai || $tanggalSelesai)
                | Periode: {{ $tanggalMulai ?? '...' }} s/d {{ $tanggalSelesai ?? '...' }}
            @endif
            @if ($status)
                | Status: {{ ucfirst(str_replace('_', ' ', $status)) }}
            @endif
        </p>
    </div>

    @include('laporan._table', ['jenis' => $jenis, 'data' => $data])
</body>
</html>
