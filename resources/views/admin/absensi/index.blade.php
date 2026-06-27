@extends('layouts.admin')

@section('title', 'Daftar Absensi')

@section('content')

    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
        <div class="ptitle mb-0">
            <h2 class="ptitle-h"><i class="bi bi-clipboard-check"></i> Daftar Absensi</h2>
            <p class="ptitle-p">Lihat kehadiran anggota pada setiap kegiatan</p>
        </div>
        <a href="{{ route('admin.absensi.create-manual') }}" class="btn-main">
            <i class="bi bi-plus-circle"></i> Input Manual
        </a>
    </div>

    @if ($pending->count() > 0)
    <div class="card-main p-3 p-md-4 mb-4 border border-warning border-opacity-25">
        <h5 class="fw-bold mb-3" style="color:var(--amber);font-size:15px;">
            <i class="bi bi-hourglass-split me-1"></i> Pengajuan Izin / Sakit ({{ $pending->count() }})
        </h5>
        <div class="table-responsive">
            <table class="table tbl mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>NIM</th>
                        <th>Jabatan</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pending as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="font-weight:600;">{{ $item->user->name }}</td>
                        <td>{{ $item->user->nim ?? '-' }}</td>
                        <td>{{ $item->user->jabatan ?? '-' }}</td>
                        <td>{{ $item->kegiatan?->nama_kegiatan ?? '-' }}</td>
                        <td>
                            <x-status-badge :status="$item->status" />
                        </td>
                        <td style="color:var(--text-muted);max-width:200px;white-space:normal;">{{ $item->keterangan }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <form action="{{ route('admin.absensi.approve', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn-soft" style="padding:6px 12px;font-size:13px;color:var(--emerald);">
                                        <i class="bi bi-check-lg"></i> Setujui
                                    </button>
                                </form>
                                <form action="{{ route('admin.absensi.tolak', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak pengajuan ini?')">
                                    @csrf
                                    <button type="submit" class="btn-soft" style="padding:6px 12px;font-size:13px;color:#dc2626;">
                                        <i class="bi bi-x-lg"></i> Tolak
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div class="card-main p-3 p-md-4">
        <div class="table-responsive">
            <table class="table tbl mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Total Hadir</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="font-weight:600;">{{ $item->nama_kegiatan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td>
                            <span class="budge" style="background:var(--emerald-soft);color:var(--emerald);">
                                <i class="bi bi-people-fill"></i> {{ $item->absensis_count }} Orang
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.absensi.show', $item->id) }}" class="btn-soft" style="padding:6px 14px;font-size:13px;">
                                <i class="bi bi-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-st">
                                <i class="bi bi-inbox"></i>
                                <h6>Belum Ada Kegiatan</h6>
                                <p>Belum ada kegiatan yang tersedia.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
