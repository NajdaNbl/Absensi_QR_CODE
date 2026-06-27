<x-guest-layout>
    <x-slot:title>Login</x-slot>

    <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-icon-wrapper">
                <i class="bi bi-envelope-fill input-icon"></i>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Masukkan email"
                       required
                       autofocus
                       autocomplete="username">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-icon-wrapper">
                <i class="bi bi-lock-fill input-icon"></i>
                <input id="password"
                       type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password"
                       required
                       autocomplete="current-password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label class="form-check-label" for="remember_me">Ingat saya</label>
            </div>
        </div>

        <button type="submit" class="btn btn-auth mb-0">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>


    <div class="text-center mt-3">
        <button type="button" class="btn btn-sm" style="font-size: 11px; color: #adb5bd; border: 1px solid #e9ecef; border-radius: 20px; padding: 4px 16px; background: transparent; letter-spacing: 0.5px; font-weight: 600;" onclick="toggleAdminMode()">
            <i class="bi bi-shield-lock-fill me-1"></i><span id="adminBtnText">LOGIN ADMIN</span>
        </button>
    </div>
</x-guest-layout>

<script>
    let adminMode = false;
    function toggleAdminMode() {
        adminMode = !adminMode;
        const header = document.querySelector('.auth-card-header');
        const title = header.querySelector('.auth-title');
        const subtitle = header.querySelector('.auth-subtitle');
        const logo = header.querySelector('.auth-logo i');
        const btn = document.getElementById('adminBtnText');

        if (adminMode) {
            header.style.background = 'linear-gradient(135deg, #6c5ce7, #a29bfe)';
            logo.className = 'bi bi-shield-lock-fill';
            title.textContent = 'Login Admin';
            subtitle.textContent = 'Panel Administrator';
            btn.textContent = 'LOGIN ANGGOTA';
            document.getElementById('email').placeholder = 'Masukkan email admin';
        } else {
            header.style.background = 'linear-gradient(135deg, #0d6efd, #0dcaf0)';
            logo.className = 'bi bi-qr-code-scan';
            title.textContent = 'Presensi HMPS Bisnis Digital';
            subtitle.textContent = 'Sistem Absensi QR Code';
            btn.textContent = 'LOGIN ADMIN';
            document.getElementById('email').placeholder = 'Masukkan email';
        }
    }
</script>

