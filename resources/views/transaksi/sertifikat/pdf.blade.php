<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat - {{ $sertifikat->nomor_sertifikat }}</title>
    <style>
        @page { margin: 24px; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }
        .outer-border {
            border: 6px solid #0B1D3A;
            padding: 12px;
        }
        .inner-border {
            border: 2px solid #2563eb;
            padding: 40px 50px;
            text-align: center;
        }
        .brand {
            font-size: 13px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: #2563eb;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .title {
            font-size: 30px;
            font-weight: bold;
            color: #0B1D3A;
            margin: 0 0 6px 0;
        }
        .nomor {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 28px;
        }
        .label {
            font-size: 13px;
            color: #475569;
            margin-bottom: 8px;
        }
        .recipient {
            font-size: 28px;
            font-weight: bold;
            color: #0B1D3A;
            border-bottom: 2px solid #cbd5e1;
            display: inline-block;
            padding: 0 30px 6px 30px;
            margin-bottom: 22px;
        }
        .desc {
            font-size: 14px;
            line-height: 1.7;
            color: #334155;
            max-width: 620px;
            margin: 0 auto 30px auto;
        }
        .footer-table {
            width: 100%;
            margin-top: 36px;
        }
        .footer-table td {
            width: 50%;
            vertical-align: bottom;
            font-size: 12px;
            color: #475569;
        }
        .sign-name {
            margin-top: 48px;
            font-weight: bold;
            color: #0f172a;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="outer-border">
        <div class="inner-border">
            <div class="brand">SA KURSUS MUSIK</div>
            <h1 class="title">SERTIFIKAT KELULUSAN</h1>
            <div class="nomor">Nomor: {{ $sertifikat->nomor_sertifikat }}</div>

            <div class="label">Diberikan dengan bangga kepada:</div>
            <div class="recipient">{{ $sertifikat->siswa->nama ?? '-' }}</div>

            <div class="desc">
                Telah menyelesaikan program <strong>{{ $sertifikat->judul_sertifikat }}</strong>
                @if ($sertifikat->alatMusik)
                    pada bidang instrumen <strong>{{ $sertifikat->alatMusik->nama_alat }}</strong>
                @endif
                tingkat <strong>{{ $sertifikat->tingkat }}</strong> dengan predikat <strong>{{ $sertifikat->predikat }}</strong>.
                @if ($sertifikat->keterangan)
                    <br><em>{{ $sertifikat->keterangan }}</em>
                @endif
            </div>

            <table class="footer-table">
                <tr>
                    <td style="text-align: left; padding-left: 30px;">
                        Diterbitkan pada:<br>
                        <strong style="color: #0f172a;">{{ $sertifikat->tanggal_terbit->format('d F Y') }}</strong>
                    </td>
                    <td style="text-align: right; padding-right: 30px;">
                        Mengetahui,
                        <div class="sign-name">{{ $sertifikat->penandatangan }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
