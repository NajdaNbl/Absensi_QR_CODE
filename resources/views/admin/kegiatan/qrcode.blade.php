@extends('layouts.admin')

@section('title', 'QR Code - ' . $kegiatan->nama_kegiatan)

@section('content')

    <div class="ptitle text-center">
        <h2 class="ptitle-h"><i class="bi bi-qr-code"></i> QR Code Absensi</h2>
        <p class="ptitle-p">Scan QR Code untuk melakukan absensi</p>
    </div>

    @push('styles')
    <style>
        .qr-wrap svg { max-width: 100%; height: auto; display: block; }
    </style>
    @endpush

    <div class="container-fluid px-0 mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card-main shadow-sm text-center p-4 p-md-5">
                    <div class="mb-3">
                        <span class="budge" style="background:var(--blue-soft);color:var(--primary);font-size:12px;padding:6px 16px;border-radius:20px;font-weight:600;">
                            <i class="bi bi-qr-code"></i> QR Code Absensi
                        </span>
                    </div>

                    <h4 class="fw-bold mb-2" style="color:var(--text);">{{ $kegiatan->nama_kegiatan }}</h4>

                    <div class="d-flex justify-content-center gap-3 flex-wrap mb-4" style="font-size:14px;color:var(--text-muted);">
                        <span><i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($kegiatan->tanggal)->isoFormat('DD MMM YYYY') }}</span>
                        <span><i class="bi bi-geo-alt me-1"></i> {{ $kegiatan->lokasi }}</span>
                    </div>

                    <div class="mb-4 d-flex justify-content-center qr-wrap">
                        {!! QrCode::size(250)->generate($url) !!}
                    </div>

                    <div class="mt-3 p-3 rounded-3" style="background:#f8fafc;">
                        <p class="mb-1" style="font-size:13px;font-weight:600;color:var(--text-sub);">URL Absensi:</p>
                        <code style="font-size:12px;word-break:break-all;color:var(--text-muted);">{{ $url }}</code>
                    </div>

                    <div class="mt-4 d-flex gap-2 justify-content-center flex-wrap">
                        <a href="{{ route('admin.kegiatan.index') }}" class="btn-outline"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button onclick="window.print()" class="btn-main"><i class="bi bi-printer"></i> Cetak QR</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
