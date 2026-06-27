@extends('layouts.admin')

@section('title', 'Detail Absensi - ' . $kegiatan->nama_kegiatan)

@section('content')

    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
        <div class="ptitle mb-0">
            <h2 class="ptitle-h"><i class="bi bi-eye"></i> Detail Absensi</h2>
            <p class="ptitle-p">{{ $kegiatan->nama_kegiatan }} &middot; {{ \Carbon\Carbon::parse($kegiatan->tanggal)->isoFormat('DD MMM YYYY') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.absensi.pdf', $kegiatan->id) }}" class="btn-main" style="text-decoration:none;">
                <i class="bi bi-file-pdf"></i> Download PDF
            </a>
            <a href="{{ route('admin.absensi.index') }}" class="btn-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @php
        $totalHadir = $absensis->where('status', 'hadir')->count();
        $totalIzin = $absensis->where('status', 'izin')->count();
        $totalSakit = $absensis->where('status', 'sakit')->count();
        $totalAlfa = $absensis->where('status', 'alfa')->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-main p-3 text-center">
                <div class="fw-bold" style="font-size:24px;color:var(--emerald);">{{ $totalHadir }}</div>
                <small style="color:var(--text-muted);">Hadir</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-main p-3 text-center">
                <div class="fw-bold" style="font-size:24px;color:var(--blue);">{{ $totalIzin }}</div>
                <small style="color:var(--text-muted);">Izin</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-main p-3 text-center">
                <div class="fw-bold" style="font-size:24px;color:var(--amber);">{{ $totalSakit }}</div>
                <small style="color:var(--text-muted);">Sakit</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-main p-3 text-center">
                <div class="fw-bold" style="font-size:24px;color:var(--rose);">{{ $totalAlfa }}</div>
                <small style="color:var(--text-muted);">Alfa</small>
            </div>
        </div>
    </div>

    <div class="card-main p-3 p-md-4">
        <div class="table-responsive">
            <table class="table tbl mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensis as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="font-weight:600;">{{ $item->user->name }}</td>
                        <td>{{ $item->user->nim ?? '-' }}</td>
                        <td>{{ $item->user->departemen ?? '-' }}</td>
                        <td>{{ $item->user->jabatan ?? '-' }}</td>
                        <td>
                            <x-status-badge :status="$item->status" />
                        </td>
                        <td style="color:var(--text-muted);">{{ $item->keterangan ?? '-' }}</td>
                        <td style="color:var(--text-muted);">{{ \Carbon\Carbon::parse($item->waktu_absen)->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-st">
                                <i class="bi bi-inbox"></i>
                                <h6>Belum Ada Absensi</h6>
                                <p>Belum ada anggota yang melakukan absensi.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
