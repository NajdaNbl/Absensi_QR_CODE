<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d6efd">
    <title>{{ $title ?? 'Presensi HMPS Bisnis Digital' }} - Absensi HMPS Bisnis Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 30%, #6f42c1 70%, #0d6efd 100%);
            background-size: 400% 400%;
            animation: gradientShift 12s ease infinite;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            25% { background-position: 50% 0%; }
            50% { background-position: 100% 50%; }
            75% { background-position: 50% 100%; }
            100% { background-position: 0% 50%; }
        }

        body::before {
            content: '';
            position: fixed;
            top: -20%;
            left: -20%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -15%;
            right: -15%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            pointer-events: none;
        }

        /* Floating orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .orb-1 {
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.06);
            top: 10%;
            right: 10%;
            animation: float 8s ease-in-out infinite;
        }

        .orb-2 {
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.04);
            bottom: 20%;
            left: 15%;
            animation: float 10s ease-in-out infinite reverse;
        }

        .orb-3 {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.07);
            top: 50%;
            right: 25%;
            animation: float 6s ease-in-out infinite 2s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.05); }
        }

        /* Glass card */
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow:
                0 25px 80px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.3);
            width: 100%;
            max-width: 440px;
            padding: 0;
            overflow: hidden;
            position: relative;
            z-index: 1;
            animation: cardAppear 0.6s ease-out;
        }

        @keyframes cardAppear {
            from { opacity: 0; transform: translateY(30px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .auth-card-header {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            padding: 32px 32px 28px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .auth-card-header::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -20%;
            width: 180px;
            height: 180px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .auth-card-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .auth-logo {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .auth-logo i {
            font-size: 32px;
            color: #fff;
        }

        .auth-title {
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .auth-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            font-weight: 500;
            margin: 4px 0 0;
        }

        .auth-card-body {
            padding: 28px 32px 32px;
        }

        .auth-card-body .alert {
            border: none;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 500;
        }

        .auth-card-body .form-label {
            font-weight: 600;
            font-size: 13px;
            color: #2d3436;
            margin-bottom: 6px;
        }

        .auth-card-body .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            border: 2px solid #e9ecef;
            background: #f8f9ff;
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .auth-card-body .form-control:focus {
            border-color: #0d6efd;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }

        .auth-card-body .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
        }

        .auth-card-body .invalid-feedback {
            font-size: 12px;
            font-weight: 500;
        }

        .auth-card-body .form-check-input {
            border-radius: 6px;
            border: 2px solid #e9ecef;
        }

        .auth-card-body .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .auth-card-body .form-check-input:focus {
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
            border-color: #0d6efd;
        }

        .auth-card-body .form-check-label {
            font-size: 13px;
            color: #6c757d;
            font-weight: 500;
        }

        .btn-auth {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 700;
            font-size: 15px;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(13, 110, 253, 0.35);
            color: #fff;
        }

        .btn-auth:active {
            transform: translateY(0);
        }

        .btn-auth:disabled {
            opacity: 0.6;
            transform: none;
        }

        .auth-link {
            color: #0d6efd;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .auth-link:hover {
            color: #0b5ed7;
            text-decoration: underline;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #adb5bd;
            font-size: 12px;
            font-weight: 500;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9ecef;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper .form-control {
            padding-left: 44px;
        }

        .input-icon-wrapper .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            font-size: 18px;
            pointer-events: none;
            transition: color 0.3s ease;
        }

        .input-icon-wrapper:focus-within .input-icon {
            color: #0d6efd;
        }

        /* Responsive */
        @media (max-width: 480px) {
            body {
                padding: 12px;
            }

            .auth-card-header {
                padding: 24px 20px 20px;
            }

            .auth-card-body {
                padding: 20px;
            }

            .auth-logo {
                width: 56px;
                height: 56px;
            }

            .auth-logo i {
                font-size: 28px;
            }

            .auth-title {
                font-size: 19px;
            }

            .orb-1, .orb-2, .orb-3 {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Decorative Orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <!-- Small decorative dots -->
    <div style="position: fixed; top: 15%; left: 8%; width: 6px; height: 6px; background: rgba(255,255,255,0.15); border-radius: 50%; pointer-events: none;"></div>
    <div style="position: fixed; top: 30%; right: 12%; width: 4px; height: 4px; background: rgba(255,255,255,0.1); border-radius: 50%; pointer-events: none;"></div>
    <div style="position: fixed; bottom: 35%; left: 22%; width: 5px; height: 5px; background: rgba(255,255,255,0.12); border-radius: 50%; pointer-events: none;"></div>

    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-logo">
                <i class="bi bi-qr-code-scan"></i>
            </div>
            <h1 class="auth-title">Presensi HMPS Bisnis Digital</h1>
            <p class="auth-subtitle">Sistem Absensi QR Code</p>
        </div>
        <div class="auth-card-body">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
