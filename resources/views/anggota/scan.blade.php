@extends('layouts.anggota')
@section('title', 'Scan QR Code')

@push('styles')
    <style>
        #qr-reader {
            border: none !important;
            background: transparent !important;
            border-radius: 16px !important;
            overflow: hidden;
        }
        #qr-reader video {
            border-radius: 16px !important;
        }
        #qr-reader__dashboard_section { padding: 0 !important; }
        #qr-reader__dashboard_section_csr button {
            background: var(--blue) !important;
            border: none !important;
            border-radius: 12px !important;
            padding: 10px 20px !important;
            color: #fff !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            transition: all 0.2s !important;
        }
        #qr-reader__dashboard_section_csr button:hover {
            background: #1d4ed8 !important;
            transform: translateY(-2px);
        }
        #qr-reader__dashboard_section_csr span { color: var(--text-muted) !important; font-size: 14px !important; }
        #qr-reader__dashboard_section_fsr { margin-top: 12px !important; }
        #qr-reader__dashboard_section_fsr select {
            background: #fff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 8px 16px !important;
            font-size: 14px !important;
            color: var(--text) !important;
            font-weight: 500 !important;
        }
        #qr-reader__scan_region {
            min-height: 200px !important;
            background: #f8fafc !important;
            border-radius: 16px !important;
        }
        #qr-reader__dashboard_section_ul { padding: 0 !important; margin: 0 !important; }
    </style>
@endpush

@section('content')

    <div class="ptitle">
        <h2 class="ptitle-h"><i class="bi bi-qr-code-scan"></i> Scan QR</h2>
        <p class="ptitle-p">Arahkan kamera ke QR Code untuk absen</p>
    </div>

    <div class="scan-hero mb-4">
        <i class="bi bi-qr-code-scan" style="font-size:48px;color:rgba(255,255,255,0.15);margin-bottom:6px;"></i>
        <h4 class="text-white fw-bold mb-1" style="font-size:18px;">Scan QR Code</h4>
        <p class="mb-0" style="color:rgba(255,255,255,0.55);font-size:14px;">Arahkan kamera ke QR Code kegiatan</p>
    </div>

    <div class="card-main p-3 p-md-4 mb-4">
        <div id="qr-loading" class="text-center py-5" style="display:none;">
            <div class="spinner-border" style="width:40px;height:40px;color:var(--primary);" role="status">
                <span class="visually-hidden">Memuat kamera...</span>
            </div>
            <p class="mt-2" style="color:var(--text-muted);font-size:14px;font-weight:500;">Mengakses kamera...</p>
        </div>
        <div id="qr-reader"></div>
        <div id="qr-result" class="mt-3" style="display:none;"></div>
    </div>

    <div class="card-main p-3 p-md-4">
        <h5 class="fw-bold mb-3" style="color:var(--text);font-size:15px;">
            <i class="bi bi-info-circle me-1" style="color:var(--blue);"></i> Cara Absen
        </h5>
        <div class="d-flex flex-column gap-2">
            <div class="d-flex align-items-center gap-3 px-3 py-2 rounded-3" style="background:#f8fafc;">
                <span class="d-flex align-items-center justify-content-center rounded-circle"
                      style="width:28px;height:28px;background:var(--blue-soft);color:var(--blue);font-weight:700;font-size:13px;flex-shrink:0;">1</span>
                <span style="font-size:14px;color:var(--text-sub);">Buka halaman kegiatan yang ingin kamu hadiri</span>
            </div>
            <div class="d-flex align-items-center gap-3 px-3 py-2 rounded-3" style="background:#f8fafc;">
                <span class="d-flex align-items-center justify-content-center rounded-circle"
                      style="width:28px;height:28px;background:var(--blue-soft);color:var(--blue);font-weight:700;font-size:13px;flex-shrink:0;">2</span>
                <span style="font-size:14px;color:var(--text-sub);">Klik tombol "Tampilkan QR" yang ada di halaman kegiatan</span>
            </div>
            <div class="d-flex align-items-center gap-3 px-3 py-2 rounded-3" style="background:#f8fafc;">
                <span class="d-flex align-items-center justify-content-center rounded-circle"
                      style="width:28px;height:28px;background:var(--blue-soft);color:var(--blue);font-weight:700;font-size:13px;flex-shrink:0;">3</span>
                <span style="font-size:14px;color:var(--text-sub);">Arahkan kamera ke QR Code yang muncul</span>
            </div>
            <div class="d-flex align-items-center gap-3 px-3 py-2 rounded-3" style="background:#f8fafc;">
                <span class="d-flex align-items-center justify-content-center rounded-circle"
                      style="width:28px;height:28px;background:var(--emerald-soft);color:var(--emerald);font-weight:700;font-size:13px;flex-shrink:0;">4</span>
                <span style="font-size:14px;color:var(--text-sub);">Konfirmasi absensi, dan selesai!</span>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reader = new Html5Qrcode('qr-reader');
            const resultDiv = document.getElementById('qr-result');
            const loadingDiv = document.getElementById('qr-loading');
            const qrReader = document.getElementById('qr-reader');
            loadingDiv.style.display = 'block';

            reader.start(
                { facingMode: 'environment' },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 }
                },
                function (decodedText) {
                    loadingDiv.style.display = 'none';
                    reader.stop().catch(() => {});
                    resultDiv.style.display = 'block';
                    var safeText = decodedText.replace(/[<>"']/g, function(c) {
                        return {'<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c] || c;
                    });
                    var anchor = document.createElement('a');
                    anchor.href = decodedText;
                    anchor.className = 'btn-main text-decoration-none d-inline-flex align-items-center gap-2';
                    anchor.innerHTML = '<i class="bi bi-arrow-right-circle"></i> Lanjutkan';
                    var currentHref = decodedText;
                    anchor.addEventListener('click', function(e) {
                        if (currentHref.startsWith('javascript:') || currentHref.startsWith('data:')) {
                            e.preventDefault();
                            return;
                        }
                        window.location.href = currentHref;
                    });
                    resultDiv.innerHTML = `
                        <div class="card-main text-center p-4 animate__animated animate__bounceIn">
                            <div class="mb-3">
                                <div class="d-inline-flex align-items-center justify-content-center"
                                     style="width:60px;height:60px;border-radius:50%;background:var(--blue-soft);">
                                    <i class="bi bi-check-lg" style="font-size:28px;color:var(--blue);"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold" style="color:var(--text);">QR Code Terdeteksi!</h6>
                            <p style="color:var(--text-muted);font-size:14px;margin-bottom:16px;word-break:break-all;"></p>
                        </div>
                    `;
                    resultDiv.querySelector('p').textContent = decodedText;
                    resultDiv.querySelector('.card-main').appendChild(anchor);
                },
                function () {}
            ).then(function () {
                loadingDiv.style.display = 'none';
            }).catch(function (err) {
                loadingDiv.style.display = 'none';
                resultDiv.style.display = 'block';
                resultDiv.innerHTML = `
                    <div class="card-main text-center p-4">
                        <div class="mb-3">
                            <div class="d-inline-flex align-items-center justify-content-center"
                                 style="width:60px;height:60px;border-radius:50%;background:#fef2f2;">
                                <i class="bi bi-camera-video-off" style="font-size:28px;color:var(--rose);"></i>
                            </div>
                        </div>
                        <h6 class="fw-bold" style="color:var(--text);">Kamera Tidak Tersedia</h6>
                        <p style="color:var(--text-muted);font-size:14px;margin:0;">
                            Pastikan kamu mengizinkan akses kamera atau gunakan perangkat dengan kamera.
                        </p>
                    </div>
                `;
            });
        });
    </script>
@endpush