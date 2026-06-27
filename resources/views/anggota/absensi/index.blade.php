@extends('layouts.anggota')
@section('title', 'Riwayat Absensi')

@section('content')

    <div class="ptitle">
        <h2 class="ptitle-h"><i class="bi bi-clock-history"></i> Riwayat Absensi</h2>
        <p class="ptitle-p">Seluruh catatan kehadiran kamu</p>
    </div>

    <div class="card-main p-3 p-md-4">
        @if ($absensis->count() > 0)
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
                        @foreach ($absensis as $absensi)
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
            <div class="empty-st">
                <i class="bi bi-inbox"></i>
                <h6>Belum Ada Riwayat</h6>
                <p>Kamu belum melakukan absensi apapun.</p>
            </div>
        @endif
    </div>

    @if ($absensis->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $absensis->links('pagination::bootstrap-5') }}
        </div>
    @endif

@endsection
