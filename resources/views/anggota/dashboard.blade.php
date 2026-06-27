@extends('layouts.anggota')
@section('title', 'Dashboard')

@section('content')

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-main stat-box h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--emerald-soft);color:var(--emerald);">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $totalHadir }}</div>
                        <div class="stat-lbl" style="color:var(--emerald);">Hadir</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-main stat-box h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--blue-soft);color:var(--blue);">
                        <i class="bi bi-file-text"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $totalIzin }}</div>
                        <div class="stat-lbl" style="color:var(--blue);">Izin</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-main stat-box h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--amber-soft);color:var(--amber);">
                        <i class="bi bi-thermometer-half"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $totalSakit }}</div>
                        <div class="stat-lbl" style="color:var(--amber);">Sakit</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-main stat-box h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--violet-soft);color:var(--violet);">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <div>
                        <div class="stat-num">{{ $kegiatanCount }}</div>
                        <div class="stat-lbl" style="color:var(--violet);">Kegiatan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-main profile-card mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="fw-bold mb-0" style="color:var(--text);font-size:16px;">
                    <i class="bi bi-person-badge me-1" style="color:var(--blue);"></i> Profil Kamu
                </h5>
                <small style="color:var(--text-muted);">Informasi akun anggota</small>
            </div>
            <a href="{{ route('anggota.password.edit') }}" class="btn-soft text-decoration-none d-inline-flex align-items-center gap-1" style="padding:8px 16px;">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:#f8fafc;">
                    <div style="width:40px;height:40px;border-radius:12px;background:var(--blue-soft);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-person-circle" style="color:var(--blue);font-size:20px;"></i>
                    </div>
                    <div style="min-width:0;">
                        <small style="color:var(--text-muted);display:block;line-height:1.2;font-size:12px;">Nama</small>
                        <span style="font-weight:600;color:var(--text);font-size:14px;word-wrap:break-word;">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:#f8fafc;">
                    <div style="width:40px;height:40px;border-radius:12px;background:var(--blue-soft);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-envelope" style="color:var(--blue);font-size:20px;"></i>
                    </div>
                    <div style="min-width:0;">
                        <small style="color:var(--text-muted);display:block;line-height:1.2;font-size:12px;">Email</small>
                        <span style="font-weight:600;color:var(--text);font-size:14px;word-wrap:break-word;">{{ auth()->user()->email }}</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:#f8fafc;">
                    <div style="width:40px;height:40px;border-radius:12px;background:var(--emerald-soft);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-credit-card" style="color:var(--emerald);font-size:20px;"></i>
                    </div>
                    <div style="min-width:0;">
                        <small style="color:var(--text-muted);display:block;line-height:1.2;font-size:12px;">NIM</small>
                        <span style="font-weight:600;color:var(--text);font-size:14px;word-wrap:break-word;">{{ auth()->user()->nim ?? '-' }}</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:#f8fafc;">
                    <div style="width:40px;height:40px;border-radius:12px;background:var(--violet-soft);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-building" style="color:var(--violet);font-size:20px;"></i>
                    </div>
                    <div style="min-width:0;">
                        <small style="color:var(--text-muted);display:block;line-height:1.2;font-size:12px;">Departemen</small>
                        <span style="font-weight:600;color:var(--text);font-size:14px;word-wrap:break-word;">{{ auth()->user()->departemen ?? '-' }}</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:#f8fafc;">
                    <div style="width:40px;height:40px;border-radius:12px;background:var(--amber-soft);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-briefcase" style="color:var(--amber);font-size:20px;"></i>
                    </div>
                    <div style="min-width:0;">
                        <small style="color:var(--text-muted);display:block;line-height:1.2;font-size:12px;">Jabatan</small>
                        <span style="font-weight:600;color:var(--text);font-size:14px;word-wrap:break-word;">{{ auth()->user()->jabatan ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-main p-3 p-md-4" style="min-height:250px;">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="fw-bold mb-0" style="color:var(--text);font-size:16px;">
                    <i class="bi bi-clock-history me-1" style="color:var(--blue);"></i> Absensi Terakhir
                </h5>
                <small style="color:var(--text-muted);">Riwayat absensi terbaru kamu</small>
            </div>
            <a href="{{ route('anggota.absensi.index') }}" class="btn-soft text-decoration-none d-inline-flex align-items-center gap-1" style="padding:8px 16px;font-size:13px;">
                Lihat Semua <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        @if ($absensiTerakhir->count() > 0)
            <div class="table-responsive">
                <table class="table tbl mb-0">
                    <thead>
                        <tr>
                            <th>Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($absensiTerakhir as $absensi)
                            <tr>
                                <td style="font-weight:600;">{{ $absensi->kegiatan->nama_kegiatan }}</td>
                                <td>{{ \Carbon\Carbon::parse($absensi->waktu_absen)->isoFormat('DD MMM YYYY') }}</td>
                                <td style="color:var(--text-muted);">{{ \Carbon\Carbon::parse($absensi->waktu_absen)->format('H:i') }} WIB</td>
                                <td class="text-center">
                                    <x-status-badge :status="$absensi->status" icon="true" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-st" style="min-height:200px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                <i class="bi bi-inbox"></i>
                <h6>Belum Ada Riwayat</h6>
                <p>Kamu belum melakukan absensi apapun.</p>
            </div>
        @endif
    </div>

@endsection
