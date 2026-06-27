<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2563EB">
    <title>@yield('title', 'Anggota') &middot; HMPS Bisnis Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #2563EB;
            --secondary: #3B82F6;
            --blue: #2563EB;
            --cyan: #0dcaf0;
            --purple: #6f42c1;
            --blue-soft: rgba(37,99,235,0.1);
            --emerald: #10b981;
            --emerald-soft: rgba(16,185,129,0.12);
            --amber: #f59e0b;
            --amber-soft: rgba(245,158,11,0.12);
            --violet: #8b5cf6;
            --violet-soft: rgba(139,92,246,0.12);
            --cyan-soft: rgba(13,202,240,0.12);
            --rose: #f43f5e;
            --text: #1e293b;
            --text-sub: #475569;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            --bg: #F8FAFC;
            --card: #FFFFFF;
            --sidebar-w: 250px;
            --header-h: 160px;
            --nav-h: 64px;
        }

        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }

        body {
            background: var(--bg);
            min-height: 100vh;
            padding-bottom: calc(var(--nav-h) + 20px);
        }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* ============ SIDEBAR ============ */
        .dside {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: #fff;
            border-right: 1px solid #f1f5f9;
            flex-direction: column;
            padding: 24px 16px;
            z-index: 1000;
        }

        .dside-brand {
            text-align: center;
            padding-bottom: 24px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 16px;
        }
        .dside-brand .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
        }
        .dside-brand .brand-icon i { color: #fff; font-size: 22px; }
        .dside-brand .brand-name { font-weight: 800; color: var(--text); font-size: 15px; margin: 0; }
        .dside-brand .brand-sub { color: var(--text-light); font-size: 11px; }

        .dside-nav { display: flex; flex-direction: column; gap: 2px; flex: 1; overflow-y: auto; }
        .dside-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            color: var(--text-sub);
            text-decoration: none;
            transition: all 0.2s;
            font-weight: 500;
            font-size: 14px;
        }
        .dside-item:hover { background: var(--blue-soft); color: var(--primary); }
        .dside-item.active {
            background: var(--blue-soft);
            color: var(--primary);
            font-weight: 600;
        }
        .dside-item i { font-size: 18px; width: 20px; text-align: center; }

        .dside-footer { padding-top: 12px; border-top: 1px solid #f1f5f9; margin-top: auto; }
        .dside-footer form { margin: 0; }

        @media (min-width: 992px) {
            .dside { display: flex; }
            .dcontent { margin-left: var(--sidebar-w); }
            body { padding-bottom: 0; }
        }

        /* ============ HEADER ============ */
        .header {
            min-height: var(--header-h);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            padding: 16px 20px;
            position: relative;
            overflow: hidden;
        }
        @media (max-width: 575px) {
            .header { --header-h: 120px; padding: 12px 16px; }
        }
        .header::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -5%;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }
        .header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -3%;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255,255,255,0.03);
        }
        .header-inner {
            position: relative;
            z-index: 1;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .header-greeting {
            color: rgba(255,255,255,0.6);
            font-size: 13px;
            font-weight: 400;
            margin: 0;
            line-height: 1.2;
        }
        .header-name {
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            margin: 2px 0 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
            letter-spacing: -0.3px;
        }
        .header-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            border: 1.5px solid rgba(255,255,255,0.15);
            transition: all 0.2s;
            flex-shrink: 0;
        }
        .header-avatar:hover { background: rgba(255,255,255,0.25); color: #fff; }

        @media (max-width: 575px) {
            .header-name { font-size: 18px; max-width: 160px; }
            .header-greeting { font-size: 11px; }
        }
        @media (min-width: 576px) {
            .header { padding: 0 32px; }
            .header-name { font-size: 24px; max-width: 400px; }
            .header-avatar { width: 44px; height: 44px; font-size: 18px; }
        }

        /* ============ CONTENT ============ */
        .content-wrap {
            max-width: 1200px;
            margin: 20px auto 0;
            padding: 0 16px;
            padding-bottom: 16px;
        }
        @media (min-width: 576px) {
            .content-wrap { padding: 0 32px; }
        }
        @media (min-width: 992px) {
            .content-wrap { margin-top: 24px; padding: 0 32px 24px; }
        }

        /* ============ CARDS ============ */
        .card-main {
            background: #fff;
            border: 1px solid #f1f5f9;
            border-radius: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.02);
        }

        /* ============ PAGE TITLE ============ */
        .ptitle { margin-bottom: 20px; }
        .ptitle-h {
            font-weight: 800;
            color: var(--text);
            font-size: 20px;
            margin: 0;
            word-break: break-word;
        }
        .ptitle-h i { color: var(--primary); margin-right: 8px; }
        .ptitle-p {
            font-size: 14px;
            color: var(--text-light);
            margin: 4px 0 0;
            word-break: break-word;
        }

        /* ============ STATISTICS ============ */
        .stat-box { padding: 20px; }
        .stat-box .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .stat-box .stat-num {
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
            color: var(--text);
        }
        .stat-box .stat-lbl {
            font-size: 13px;
            font-weight: 500;
            margin-top: 2px;
        }
        @media (max-width: 575px) {
            .stat-box { padding: 16px; }
            .stat-box .stat-icon { width: 40px; height: 40px; font-size: 18px; }
            .stat-box .stat-num { font-size: 22px; }
        }

        /* ============ KEGIATAN (event cards) ============ */
        .keg-box { padding: 20px; transition: all 0.3s; }
        .keg-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
        }
        .keg-box .keg-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .keg-box .keg-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            margin: 0;
            line-height: 1.3;
        }
        .keg-box .keg-meta { font-size: 13px; color: var(--text-light); }
        .keg-box .keg-meta i { width: 16px; margin-right: 2px; }
        .keg-box .keg-desc {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
            margin: 0;
        }
        @media (max-width: 575px) {
            .keg-box { padding: 16px; }
            .keg-box .keg-icon { width: 38px; height: 38px; font-size: 17px; }
        }

        /* ============ BADGE ============ */
        .budge {
            padding: 4px 14px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* ============ TABLE ============ */
        .table-responsive {
            -webkit-overflow-scrolling: touch;
        }
        .table-responsive > .tbl {
            min-width: 640px;
        }
        .tbl thead th {
            background: #f8fafc;
            color: var(--text-sub);
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1.5px solid #f1f5f9;
            padding: 14px 12px;
            white-space: nowrap;
        }
        .tbl tbody td {
            padding: 14px 12px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            color: #334155;
            white-space: nowrap;
        }
        .tbl tbody tr:last-child td { border-bottom: none; }
        .tbl tbody tr:hover { background: #f8fafc; }

        /* ============ BUTTONS ============ */
        .btn-main {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.25s;
        }
        .btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37,99,235,0.3);
            color: #fff;
        }
        .btn-soft {
            background: #f1f5f9;
            color: var(--text-sub);
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }
        .btn-soft:hover { background: #e2e8f0; color: var(--text); }

        /* ============ BOTTOM NAV ============ */
        .bnav {
            position: fixed;
            bottom: 16px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 32px);
            max-width: 420px;
            height: var(--nav-h);
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 0 6px;
            z-index: 1000;
        }
        .bnav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1px;
            padding: 6px 10px;
            border-radius: 12px;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.25s;
            min-width: 52px;
        }
        .bnav-item i { font-size: 20px; }
        .bnav-item span { font-size: 9px; font-weight: 600; }
        .bnav-item:hover { color: var(--primary); background: var(--blue-soft); }
        .bnav-item.active {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 4px 16px rgba(37,99,235,0.3);
        }
        @media (min-width: 992px) { .bnav { display: none !important; } }

        /* ============ EMPTY STATE ============ */
        .empty-st { padding: 48px 20px; text-align: center; }
        .empty-st i { font-size: 56px; color: #cbd5e1; margin-bottom: 12px; }
        .empty-st h6 { font-weight: 700; color: #64748b; }
        .empty-st p { font-size: 14px; color: #94a3b8; margin: 0; }

        /* ============ SCAN HERO ============ */
        .scan-hero {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 16px;
            padding: 36px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .scan-hero::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -10%;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
        }

        /* ============ FORM ============ */
        .form-input {
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            border: 2px solid #e9ecef;
            background: #f8f9ff;
            transition: all 0.3s;
            box-shadow: none;
        }
        .form-input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.08);
        }
        .form-input.is-invalid { border-color: #dc3545; }
        .input-group-text-custom {
            background: #f8f9ff;
            border: 2px solid #e9ecef;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: var(--text-light);
        }

        /* ============ PROGRESS / MISC ============ */
        .profile-card { padding: 20px; }
        @media (max-width: 575px) {
            .profile-card { padding: 16px; }
        }

        /* Alerts */
        .alert-custom {
            border: none;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 500;
        }

        /* Pagination override */
        .pagination { margin-bottom: 0; gap: 4px; }
        .page-link {
            border: none;
            border-radius: 10px !important;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-sub);
            background: #fff;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        }
        .page-link:hover { background: var(--blue-soft); color: var(--primary); }
        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
        }
        .page-item.disabled .page-link { background: #f8fafc; color: #cbd5e1; }
    </style>
    @stack('styles')
</head>
<body>

    {{-- Desktop Sidebar --}}
    <div class="dside">
        <div class="dside-brand">
            <div class="brand-icon">
                <i class="bi bi-qr-code-scan"></i>
            </div>
            <h6 class="brand-name">HMPS Bisnis Digital</h6>
            <small class="brand-sub">Absensi QR Code</small>
        </div>
        <nav class="dside-nav">
            <a href="{{ route('anggota.dashboard') }}"
               class="dside-item {{ request()->routeIs('anggota.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('anggota.scan.index') }}"
               class="dside-item {{ request()->routeIs('anggota.scan.*') ? 'active' : '' }}">
                <i class="bi bi-qr-code-scan"></i> Scan QR
            </a>
            <a href="{{ route('anggota.kegiatan.index') }}"
               class="dside-item {{ request()->routeIs('anggota.kegiatan.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i> Kegiatan
            </a>
            <a href="{{ route('anggota.absensi.index') }}"
               class="dside-item {{ request()->routeIs('anggota.absensi.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Riwayat
            </a>
            <a href="{{ route('anggota.password.edit') }}"
               class="dside-item {{ request()->routeIs('anggota.password.*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i> Ubah Password
            </a>
        </nav>
        <div class="dside-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dside-item" style="width:100%;border:none;background:none;cursor:pointer;color:#dc2626;">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="dcontent">

        {{-- Header --}}
        <div class="header">
            <div class="header-inner">
                <div class="flex-grow-1" style="min-width:0;">
                    <p class="header-greeting">Halo, selamat datang!</p>
                    <h1 class="header-name">{{ auth()->user()->name }}</h1>
                </div>
                <div class="dropdown">
                    <a href="#" class="header-avatar text-decoration-none dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end rounded-3 border-0 shadow-sm" style="background:rgba(255,255,255,0.95);backdrop-filter:blur(20px);padding:6px;">
                        <li>
                            <a href="{{ route('anggota.password.edit') }}" class="dropdown-item rounded-2 py-2" style="font-size:14px;">
                                <i class="bi bi-shield-lock me-2" style="color:var(--primary);"></i> Ubah Password
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1" style="opacity:0.4;"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-2 py-2" style="font-size:14px;color:#dc2626;">
                                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="content-wrap">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown alert-custom" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown alert-custom" role="alert">
                    <i class="bi bi-x-circle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('info'))
                <div class="alert alert-info alert-dismissible fade show animate__animated animate__fadeInDown alert-custom" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

            {{-- Footer --}}
            <div class="text-center py-3 py-md-4" style="color:#94a3b8;font-size:13px;font-weight:500;">
                &copy; {{ date('Y') }} HMPS Bisnis Digital
            </div>
        </div>

    </div>

    {{-- Bottom Nav --}}
    <nav class="bnav">
        <a href="{{ route('anggota.dashboard') }}"
           class="bnav-item {{ request()->routeIs('anggota.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('anggota.scan.index') }}"
           class="bnav-item {{ request()->routeIs('anggota.scan.*') ? 'active' : '' }}">
            <i class="bi bi-qr-code-scan"></i>
            <span>Scan</span>
        </a>
        <a href="{{ route('anggota.kegiatan.index') }}"
           class="bnav-item {{ request()->routeIs('anggota.kegiatan.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event"></i>
            <span>Kegiatan</span>
        </a>
        <a href="{{ route('anggota.absensi.index') }}"
           class="bnav-item {{ request()->routeIs('anggota.absensi.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
            @csrf
            <button type="submit" class="bnav-item" style="border:none;background:none;cursor:pointer;color:#94a3b8;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
