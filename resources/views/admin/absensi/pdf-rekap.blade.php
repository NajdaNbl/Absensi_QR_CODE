<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi Seluruh Anggota</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: Arial, 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 22px;
            font-weight: 900;
            margin: 0;
            letter-spacing: 2px;
            color: #1e293b;
            text-transform: uppercase;
        }
        .header p {
            font-size: 11px;
            margin: 2px 0 0;
            color: #475569;
            font-weight: 500;
        }
        .header .line {
            width: 120px;
            height: 3px;
            background: #2563EB;
            margin: 8px auto 0;
        }

        .info-section {
            margin-bottom: 18px;
        }
        .info-section table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-section td {
            padding: 3px 6px 3px 0;
            border: none;
            vertical-align: top;
            font-size: 11px;
        }
        .info-section .label {
            font-weight: 700;
            width: 100px;
            color: #1e293b;
        }
        .info-section .sep {
            width: 8px;
            padding: 0;
        }
        .info-section .value {
            color: #334155;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        table.data thead th {
            background: #2563EB;
            color: #fff;
            font-weight: 700;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 5px;
            border: 1px solid #1d4ed8;
            text-align: center;
        }
        table.data tbody td {
            padding: 5px;
            border: 1px solid #e2e8f0;
            font-size: 10px;
            vertical-align: middle;
            text-align: center;
        }
        table.data tbody td.kiri {
            text-align: left;
            font-weight: 600;
        }
        table.data tbody tr:nth-child(even) {
            background: #f1f5f9;
        }
        table.data tbody tr:nth-child(odd) {
            background: #fff;
        }

        .footer {
            position: fixed;
            bottom: 8px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
        .footer strong {
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>REKAP PRESENSI</h1>
        <p>Absensi HMPS Bisnis Digital</p>
        <div class="line"></div>
    </div>

    <div class="info-section">
        <table>
            <tr>
                <td class="label">Total Anggota</td>
                <td class="sep">:</td>
                <td class="value">{{ $anggota->count() }} orang</td>
            </tr>
            <tr>
                <td class="label">Total Kegiatan</td>
                <td class="sep">:</td>
                <td class="value">{{ \App\Models\Kegiatan::count() }} kegiatan</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:24px;">No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Departemen</th>
                <th style="width:40px;">Hadir</th>
                <th style="width:40px;">Izin</th>
                <th style="width:40px;">Sakit</th>
                <th style="width:40px;">Alfa</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($anggota as $item)
            @php
                $hadir = $item->absensis->where('status', 'hadir')->count();
                $izin = $item->absensis->where('status', 'izin')->count();
                $sakit = $item->absensis->where('status', 'sakit')->count();
                $alfa = $item->absensis->where('status', 'alfa')->count();
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nim ?? '-' }}</td>
                <td class="kiri">{{ $item->name }}</td>
                <td>{{ $item->departemen ?? '-' }}</td>
                <td>{{ $hadir }}</td>
                <td>{{ $izin }}</td>
                <td>{{ $sakit }}</td>
                <td>{{ $alfa }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:20px;color:#94a3b8;">
                    Belum ada anggota yang terdaftar.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->isoFormat('DD MMMM YYYY, HH:mm') }} WIB<br>
        Generate oleh: <strong>Absensi HMPS Bisnis Digital</strong>
    </div>

</body>
</html>
