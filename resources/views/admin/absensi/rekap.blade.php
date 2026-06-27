@extends('layouts.admin')

@section('title', 'Rekap Absensi')

@section('content')

    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
        <div class="ptitle mb-0">
            <h2 class="ptitle-h"><i class="bi bi-file-text"></i> Rekap Absensi</h2>
            <p class="ptitle-p">Rekapitulasi kehadiran anggota HMPS Bisnis Digital</p>
        </div>
        <a href="{{ route('admin.absensi.rekap.pdf') }}" class="btn-main" style="text-decoration:none;">
            <i class="bi bi-file-pdf"></i> Download PDF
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
                        <th class="d-none d-sm-table-cell">Departemen</th>
                        <th class="d-none d-sm-table-cell">Jabatan</th>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alfa</th>
                        <th class="text-center">Riwayat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($anggota as $item)
                    <tr>
                        <td>{{ $anggota->firstItem() + $loop->index }}</td>
                        <td style="font-weight:600;">{{ $item->name }}</td>
                        <td>{{ $item->nim ?? '-' }}</td>
                        <td class="d-none d-sm-table-cell">{{ $item->departemen ?? '-' }}</td>
                        <td class="d-none d-sm-table-cell">{{ $item->jabatan ?? '-' }}</td>
                        <td>
                            <span class="budge" style="background:var(--emerald-soft);color:var(--emerald);">
                                {{ $item->absensis->where('status', 'hadir')->count() }}
                            </span>
                        </td>
                        <td>
                            <span class="budge" style="background:var(--blue-soft);color:var(--blue);">
                                {{ $item->absensis->where('status', 'izin')->count() }}
                            </span>
                        </td>
                        <td>
                            <span class="budge" style="background:var(--amber-soft);color:var(--amber);">
                                {{ $item->absensis->where('status', 'sakit')->count() }}
                            </span>
                        </td>
                        <td>
                            <span class="budge" style="background:var(--rose-soft);color:var(--rose);">
                                {{ $item->absensis->where('status', 'alfa')->count() }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-soft" style="padding:6px 14px;font-size:13px;" type="button" data-bs-toggle="collapse" data-bs-target="#riwayat{{ $item->id }}">
                                <i class="bi bi-list-ul"></i> <span class="d-none d-sm-inline">Lihat</span>
                            </button>
                            <div class="collapse mt-2 text-start" id="riwayat{{ $item->id }}">
                                <div style="background:#f8fafc;border-radius:10px;padding:8px;">
                                    @forelse ($item->absensis as $absensi)
                                    <div style="padding:8px 10px;font-size:13px;color:var(--text-sub);border-bottom:1px solid #f1f5f9;">
                                        <div style="display:flex;flex-wrap:wrap;gap:6px;align-items:center;">
                                            <span style="font-weight:500;">{{ $absensi->kegiatan?->nama_kegiatan ?? '(Kegiatan telah dihapus)' }}</span>
                                            <x-status-badge :status="$absensi->status" />
                                        </div>
                                        <small style="color:var(--text-muted);display:block;margin-top:2px;">{{ \Carbon\Carbon::parse($absensi->waktu_absen)->format('d/m/Y H:i') }}</small>
                                    </div>
                                    @empty
                                    <div style="padding:8px 10px;font-size:13px;color:var(--text-muted);">Belum ada absensi</div>
                                    @endforelse
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10">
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
        <small class="d-sm-none mt-2" style="display:block;color:var(--text-light);font-size:12px;">
            <i class="bi bi-arrow-left-right me-1"></i> Geser tabel untuk lihat kolom lainnya
        </small>
    </div>

    <div class="mt-3">
        {{ $anggota->links() }}
    </div>

@endsection
