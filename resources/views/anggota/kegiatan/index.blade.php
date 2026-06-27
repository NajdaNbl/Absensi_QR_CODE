@extends('layouts.anggota')
@section('title', 'Daftar Kegiatan')

@section('content')

    <div class="ptitle">
        <h2 class="ptitle-h"><i class="bi bi-calendar-event"></i> Kegiatan</h2>
        <p class="ptitle-p">Daftar kegiatan HMPS Bisnis Digital</p>
    </div>

    @forelse ($kegiatans as $kegiatan)
        @php
            $palette = [
                ['bg' => 'var(--blue-soft)', 'ic' => 'var(--blue)', 'icon' => 'bi-calendar-check'],
                ['bg' => 'var(--emerald-soft)', 'ic' => 'var(--emerald)', 'icon' => 'bi-people'],
                ['bg' => 'var(--violet-soft)', 'ic' => 'var(--violet)', 'icon' => 'bi-laptop'],
                ['bg' => 'var(--cyan-soft)', 'ic' => 'var(--cyan)', 'icon' => 'bi-megaphone'],
                ['bg' => 'var(--amber-soft)', 'ic' => 'var(--amber)', 'icon' => 'bi-trophy'],
            ];
            $p = $palette[$loop->index % count($palette)];

            $absensi = $absensiSaya->get($kegiatan->id);
            $status = $absensi?->status;
        @endphp
        <div class="card-main keg-box mb-3">
            <div class="d-flex align-items-start gap-3">
                <div class="keg-icon flex-shrink-0" style="background:{{ $p['bg'] }};color:{{ $p['ic'] }};">
                    <i class="bi {{ $p['icon'] }}"></i>
                </div>
                <div class="flex-grow-1" style="min-width:0;">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <h5 class="keg-title mb-0">{{ $kegiatan->nama_kegiatan }}</h5>
                        @if ($status && in_array($status, ['hadir', 'izin', 'sakit', 'alfa']))
                            <x-status-badge :status="$status" icon="true" />
                        @else
                            <span class="budge flex-shrink-0" style="background:var(--amber-soft);color:var(--amber);">
                                <i class="bi bi-clock"></i> Belum Absen
                            </span>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap gap-2 gap-md-3 keg-meta mt-1">
                        <span><i class="bi bi-calendar3" style="color:{{ $p['ic'] }};"></i> {{ \Carbon\Carbon::parse($kegiatan->tanggal)->isoFormat('DD MMM YYYY') }}</span>
                        @if ($kegiatan->lokasi)
                            <span><i class="bi bi-geo-alt" style="color:{{ $p['ic'] }};"></i> {{ $kegiatan->lokasi }}</span>
                        @endif
                        @if ($kegiatan->batas_absen)
                            <span><i class="bi bi-hourglass-split" style="color:var(--rose);"></i> Batas: {{ \Carbon\Carbon::parse($kegiatan->batas_absen)->isoFormat('DD MMM YYYY HH:mm') }}</span>
                        @endif
                    </div>
                    @if ($kegiatan->deskripsi)
                        <p class="keg-desc mt-2">{{ $kegiatan->deskripsi }}</p>
                    @endif
                    @if (!$status && !$kegiatan->isExpired())
                        <div class="mt-2 d-flex gap-2">
                            <button type="button" class="btn-soft" style="padding:6px 14px;font-size:12px;background:var(--blue-soft);color:var(--blue);border:none;" data-bs-toggle="modal" data-bs-target="#modalIzin{{ $kegiatan->id }}">
                                <i class="bi bi-pencil-square"></i> Ajukan Izin / Sakit
                            </button>
                        </div>
                    @elseif (!$status && $kegiatan->isExpired())
                        <div class="mt-2 d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill" style="background:#fef2f2;color:var(--rose);font-size:12px;font-weight:500;">
                            <i class="bi bi-exclamation-circle"></i> QR Code sudah kadaluarsa
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Modal Izin/Sakit --}}
        <div class="modal fade" id="modalIzin{{ $kegiatan->id }}" tabindex="-1" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content" style="border:none;border-radius:24px;box-shadow:0 25px 60px rgba(0,0,0,0.12);overflow:hidden;">
                    <form action="{{ route('anggota.kegiatan.ajukan-izin') }}" method="POST">
                        @csrf
                        <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">

                        {{-- Header with gradient --}}
                        <div style="background:linear-gradient(135deg,var(--blue),var(--violet));padding:28px 24px 40px;text-align:center;position:relative;">
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" style="position:absolute;top:16px;right:16px;opacity:0.6;"></button>
                            <div style="width:56px;height:56px;border-radius:16px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;backdrop-filter:blur(4px);">
                                <i class="bi bi-file-text" style="font-size:26px;color:#fff;"></i>
                            </div>
                            <h5 style="color:#fff;font-weight:700;font-size:18px;margin:0;">Ajukan Izin / Sakit</h5>
                            <p style="color:rgba(255,255,255,0.6);font-size:13px;margin:4px 0 0;">
                                {{ $kegiatan->nama_kegiatan }}
                            </p>
                        </div>

                        {{-- Body --}}
                        <div style="padding:24px;margin-top:-20px;background:#fff;border-radius:20px 20px 0 0;position:relative;">

                            {{-- Status Picker --}}
                            <div class="mb-4">
                                <label style="font-size:13px;font-weight:600;color:var(--text-sub);display:block;margin-bottom:10px;">Pilih Status</label>
                                <div class="d-flex gap-3">
                                    <label for="radioIzin{{ $kegiatan->id }}"
                                           class="status-option"
                                           style="flex:1;cursor:pointer;border:2px solid #e2e8f0;border-radius:14px;padding:14px 12px;text-align:center;transition:all 0.2s;"
                                           onmouseenter="this.style.borderColor='var(--blue)'"
                                           onmouseleave="this.querySelector('input:checked') ? this.style.borderColor='var(--blue)' : this.style.borderColor='#e2e8f0'"
                                           onclick="document.querySelectorAll('#modalIzin{{ $kegiatan->id }} .status-option').forEach(e=>e.style.borderColor='#e2e8f0');this.style.borderColor='var(--blue)';document.getElementById('radioIzin{{ $kegiatan->id }}').checked=true;">
                                        <input type="radio" name="status" id="radioIzin{{ $kegiatan->id }}" value="izin" required style="display:none;">
                                        <div style="font-size:28px;line-height:1;margin-bottom:4px;">📋</div>
                                        <div style="font-weight:600;font-size:14px;color:var(--text);">Izin</div>
                                        <div style="font-size:11px;color:var(--text-muted);">Ada keperluan</div>
                                    </label>
                                    <label for="radioSakit{{ $kegiatan->id }}"
                                           class="status-option"
                                           style="flex:1;cursor:pointer;border:2px solid #e2e8f0;border-radius:14px;padding:14px 12px;text-align:center;transition:all 0.2s;"
                                           onmouseenter="this.style.borderColor='var(--amber)'"
                                           onmouseleave="this.querySelector('input:checked') ? this.style.borderColor='var(--amber)' : this.style.borderColor='#e2e8f0'"
                                           onclick="document.querySelectorAll('#modalIzin{{ $kegiatan->id }} .status-option').forEach(e=>e.style.borderColor='#e2e8f0');this.style.borderColor='var(--amber)';document.getElementById('radioSakit{{ $kegiatan->id }}').checked=true;">
                                        <input type="radio" name="status" id="radioSakit{{ $kegiatan->id }}" value="sakit" style="display:none;">
                                        <div style="font-size:28px;line-height:1;margin-bottom:4px;">🤒</div>
                                        <div style="font-weight:600;font-size:14px;color:var(--text);">Sakit</div>
                                        <div style="font-size:11px;color:var(--text-muted);">Tidak enak badan</div>
                                    </label>
                                </div>
                            </div>

                            {{-- Keterangan --}}
                            <div class="mb-0">
                                <label for="keterangan{{ $kegiatan->id }}" style="font-size:13px;font-weight:600;color:var(--text-sub);display:block;margin-bottom:6px;">
                                    <i class="bi bi-chat-dots me-1" style="color:var(--blue);"></i> Keterangan
                                </label>
                                <textarea id="keterangan{{ $kegiatan->id }}" name="keterangan" rows="2"
                                          placeholder="Jelaskan alasan kamu..."
                                          required
                                          style="width:100%;border:2px solid #e2e8f0;border-radius:12px;padding:12px 14px;font-size:14px;font-family:inherit;resize:none;outline:none;transition:border-color 0.2s;"
                                          onfocus="this.style.borderColor='var(--blue)'"
                                          onblur="this.style.borderColor='#e2e8f0'"></textarea>
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div style="padding:0 24px 24px;display:flex;gap:10px;">
                            <button type="button" data-bs-dismiss="modal"
                                    style="flex:1;padding:12px;border-radius:12px;border:1px solid #e2e8f0;background:#fff;font-weight:600;font-size:14px;color:var(--text-sub);cursor:pointer;transition:all 0.2s;"
                                    onmouseenter="this.style.background='#f8fafc'"
                                    onmouseleave="this.style.background='#fff'">Batal</button>
                            <button type="submit"
                                    style="flex:1;padding:12px;border-radius:12px;border:none;background:linear-gradient(135deg,var(--blue),var(--violet));color:#fff;font-weight:600;font-size:14px;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:6px;"
                                    onmouseenter="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(37,99,235,0.3)'"
                                    onmouseleave="this.style.transform='none';this.style.boxShadow='none'">
                                <i class="bi bi-send-fill"></i> Kirim
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card-main p-4">
            <div class="empty-st">
                <i class="bi bi-calendar-x"></i>
                <h6>Belum Ada Kegiatan</h6>
                <p>Belum ada kegiatan yang tersedia untuk saat ini.</p>
            </div>
        </div>
    @endforelse

    <div class="d-flex justify-content-center mt-4">
        {{ $kegiatans->links('pagination::bootstrap-5') }}
    </div>

@endsection
