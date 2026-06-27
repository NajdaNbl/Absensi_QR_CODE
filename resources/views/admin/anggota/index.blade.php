@extends('layouts.admin')

@section('title', 'Data Anggota')

@section('content')

    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
        <div class="ptitle mb-0">
            <h2 class="ptitle-h"><i class="bi bi-people"></i> Data Anggota</h2>
            <p class="ptitle-p">Kelola data anggota HMPS Bisnis Digital</p>
        </div>
        <a href="{{ route('admin.anggota.create') }}" class="btn-main">
            <i class="bi bi-plus-circle"></i> Tambah Anggota
        </a>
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
                        <th>Email</th>
                        <th>Tgl Daftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($anggota as $item)
                    <tr>
                        <td>{{ $anggota->firstItem() + $loop->index }}</td>
                        <td style="font-weight:600;">{{ $item->name }}</td>
                        <td>{{ $item->nim ?? '-' }}</td>
                        <td>{{ $item->departemen ?? '-' }}</td>
                        <td>{{ $item->jabatan ?? '-' }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('admin.anggota.edit', $item->id) }}" class="btn-soft" style="padding:6px 12px;font-size:13px;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.anggota.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                        <td colspan="8">
                            <div class="empty-st">
                                <i class="bi bi-people"></i>
                                <h6>Belum Ada Anggota</h6>
                                <p>Belum ada anggota yang terdaftar.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $anggota->links() }}
    </div>

@endsection
