@extends('layouts.anggota')
@section('title', 'Ubah Password')

@section('content')

    <div class="ptitle">
        <h2 class="ptitle-h"><i class="bi bi-shield-lock"></i> Ubah Password</h2>
        <p class="ptitle-p">Perbarui password akun kamu secara berkala</p>
    </div>

    <div class="card-main p-3 p-md-4 mb-4">
        <form method="POST" action="{{ route('anggota.password.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="current_password" class="form-label fw-semibold" style="color:var(--text);font-size:14px;">
                    <i class="bi bi-lock me-1" style="color:var(--blue);"></i> Password Saat Ini
                </label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#f8fafc;border:1px solid #e2e8f0;border-right:none;border-radius:12px 0 0 12px;">
                        <i class="bi bi-key" style="color:var(--text-muted);"></i>
                    </span>
                    <input type="password" id="current_password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror"
                           style="border:1px solid #e2e8f0;border-left:none;border-radius:0 12px 12px 0;padding:12px 14px;font-size:14px;"
                           placeholder="Masukkan password saat ini" required>
                </div>
                @error('current_password')
                    <div class="invalid-feedback d-block" style="font-size:13px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold" style="color:var(--text);font-size:14px;">
                    <i class="bi bi-lock-fill me-1" style="color:var(--blue);"></i> Password Baru
                </label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#f8fafc;border:1px solid #e2e8f0;border-right:none;border-radius:12px 0 0 12px;">
                        <i class="bi bi-shield" style="color:var(--text-muted);"></i>
                    </span>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           style="border:1px solid #e2e8f0;border-left:none;border-radius:0 12px 12px 0;padding:12px 14px;font-size:14px;"
                           placeholder="Masukkan password baru" required>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block" style="font-size:13px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label fw-semibold" style="color:var(--text);font-size:14px;">
                    <i class="bi bi-check-circle me-1" style="color:var(--blue);"></i> Konfirmasi Password Baru
                </label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#f8fafc;border:1px solid #e2e8f0;border-right:none;border-radius:12px 0 0 12px;">
                        <i class="bi bi-check2-all" style="color:var(--text-muted);"></i>
                    </span>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control"
                           style="border:1px solid #e2e8f0;border-left:none;border-radius:0 12px 12px 0;padding:12px 14px;font-size:14px;"
                           placeholder="Ulangi password baru" required>
                </div>
            </div>

            <button type="submit" class="btn-main w-100 d-flex align-items-center justify-content-center gap-2 mt-4">
                <i class="bi bi-save"></i> Simpan Password
            </button>
        </form>
    </div>

    <div class="card-main p-3 p-md-4">
        <h5 class="fw-bold mb-2" style="color:var(--text);font-size:15px;">
            <i class="bi bi-shield-check me-1" style="color:var(--blue);"></i> Tips Keamanan
        </h5>
        <ul class="mb-0" style="color:var(--text-muted);font-size:14px;padding-left:20px;">
            <li class="mb-1">Gunakan password yang unik dan sulit ditebak.</li>
            <li class="mb-1">Kombinasikan huruf besar, huruf kecil, angka, dan simbol.</li>
            <li class="mb-1">Minimal 8 karakter untuk keamanan yang lebih baik.</li>
            <li>Jangan gunakan password yang sama dengan akun lain.</li>
        </ul>
    </div>

@endsection