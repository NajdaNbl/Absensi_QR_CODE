<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi - {{ $kegiatan->nama_kegiatan }}</title>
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
            width: 80px;
            color: #1e293b;
        }
        .info-section .sep {
            width: 8px;
            padding: 0;
        }
        .info-section .value {
            color: #334155;
        }
        .info-section .stats {
            background: #f8fafc;
            padding: 6px 10px;
            margin-top: 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
            color: #2563EB;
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
        }
        table.data tbody tr:nth-child(even) {
            background: #f1f5f9;
        }
        table.data tbody tr:nth-child(odd) {
            background: #fff;
        }

        .b-hadir { font-weight: 700; color: #059669; }
        .b-izin { font-weight: 700; color: #2563EB; }
        .b-sakit { font-weight: 700; color: #d97706; }
        .b-alfa { font-weight: 700; color: #dc2626; }
        .b-tanpa-keterangan { font-weight: 700; color: #94a3b8; font-style: italic; }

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
                <td class="label">Kegiatan</td>
                <td class="sep">:</td>
                <td class="value">{{ $kegiatan->nama_kegiatan }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal</td>
                <td class="sep">:</td>
                <td class="value">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->isoFormat('DD MMMM YYYY') }}</td>
            </tr>
            @if ($kegiatan->lokasi)
            <tr>
                <td class="label">Lokasi</td>
                <td class="sep">:</td>
                <td class="value">{{ $kegiatan->lokasi }}</td>
            </tr>
            @endif
        </table>
        <div class="stats">
            Hadir: {{ $totalHadir }} | Total: {{ $totalAnggota }} anggota
        </div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:24px;">No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Departemen</th>
                <th style="width:64px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $item)
            <tr>
                <td style="text-align:center;">{{ $loop->iteration }}</td>
                <td style="text-align:center;">{{ $item->user->nim ?? '-' }}</td>
                <td style="font-weight:600;">{{ $item->user->name }}</td>
                <td>{{ $item->user->departemen ?? '-' }}</td>
                <td style="text-align:center;" class="b-{{ $item->status }}">{{ $item->status === 'tanpa keterangan' ? 'Tanpa Keterangan' : ucfirst($item->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:20px;color:#94a3b8;">
                    Belum ada anggota terdaftar.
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
