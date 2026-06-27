@extends('layouts.admin')

@section('title', 'Data Kegiatan')

@section('content')

    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
        <div class="ptitle mb-0">
            <h2 class="ptitle-h"><i class="bi bi-calendar-event"></i> Data Kegiatan</h2>
            <p class="ptitle-p">Kelola kegiatan organisasi HMPS Bisnis Digital</p>
        </div>
        <div class="d-flex gap-2">
            @if ($trashed->count())
                <button class="btn-soft" style="padding:6px 14px;font-size:13px;color:var(--emerald);" onclick="document.getElementById('trash-section').classList.toggle('d-none')">
                    <i class="bi bi-recycle"></i> Tong Sampah
                </button>
            @endif
            <a href="{{ route('admin.kegiatan.create') }}" class="btn-main">
                <i class="bi bi-plus-circle"></i> Tambah Kegiatan
            </a>
        </div>
    </div>

    <div class="card-main p-3 p-md-4">
        <div class="table-responsive">
            <table class="table tbl mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th class="text-center">QR Code</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="font-weight:600;">{{ $item->nama_kegiatan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.kegiatan.qrcode', $item->id) }}" class="btn-soft" style="padding:6px 12px;font-size:13px;color:var(--emerald);">
                                <i class="bi bi-qr-code"></i> QR
                            </a>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('admin.kegiatan.edit', $item->id) }}" class="btn-soft" style="padding:6px 12px;font-size:13px;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.kegiatan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-soft" style="padding:6px 12px;font-size:13px;color:#dc2626;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-st">
                                <i class="bi bi-calendar-x"></i>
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

    @if ($trashed->count())
    <div id="trash-section" class="card-main p-3 p-md-4 mt-3 d-none">
        <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-recycle" style="font-size:1.2rem;color:var(--emerald);"></i>
            <h5 class="mb-0" style="font-weight:600;">Tong Sampah</h5>
            <span class="badge" style="background:var(--emerald);color:#fff;font-size:11px;">{{ $trashed->count() }}</span>
        </div>
        <div class="table-responsive">
            <table class="table tbl mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($trashed as $item)
                    <tr style="opacity:0.7;">
                        <td>{{ $loop->iteration }}</td>
                        <td style="font-weight:600;">{{ $item->nama_kegiatan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.kegiatan.restore', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-soft" style="padding:6px 14px;font-size:13px;color:var(--emerald);">
                                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

@endsection
