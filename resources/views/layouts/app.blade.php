<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Standard Food Globalindo</title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('ovoegg-theme');
                var theme = (saved === 'dark' || saved === 'light')
                    ? saved
                    : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --app-bg: #f4f6f9;
            --app-surface: #ffffff;
            --app-surface-soft: rgba(255,255,255,0.45);
            --app-text: #1f2937;
            --app-muted: #6b7280;
            --app-border: rgba(20,30,50,0.10);
            --app-shadow: 0 8px 24px rgba(20,30,50,.04);
        }
        html[data-theme="dark"] {
            --app-bg: #0f1722;
            --app-surface: #172233;
            --app-surface-soft: rgba(23,34,51,0.72);
            --app-text: #e5edf7;
            --app-muted: #9fb0c5;
            --app-border: rgba(255,255,255,0.10);
            --app-shadow: 0 10px 28px rgba(0,0,0,.28);
            color-scheme: dark;
        }

        html { scroll-behavior: smooth; }
        body {
            background-color: var(--app-bg);
            color: var(--app-text);
            overflow-x: hidden;
            transition: background-color .25s ease, color .25s ease;
        }
        
        /* Tema Sidebar Gelap */
        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #243445 100%);
            color: #c2c7d0;
            padding-top: 20px;
            position: fixed;
            width: 250px;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 30;
            box-shadow: 4px 0 24px rgba(0,0,0,.08);
            scrollbar-width: thin;
        }
        html[data-theme="dark"] .sidebar {
            background: linear-gradient(180deg, #162333 0%, #101b29 100%);
            box-shadow: 4px 0 28px rgba(0,0,0,.25);
        }
        
        .sidebar .brand {
            color: #fff;
            font-size: 1.2rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 1px solid #4f5962;
            position: relative;
        }
        .sidebar .brand::after {
            content: '';
            position: absolute;
            left: 20%;
            right: 20%;
            bottom: -1px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #fd7e14, transparent);
            opacity: .9;
        }

        .sidebar .menu-header {
            font-size: 0.75rem;
            font-weight: bold;
            color: #8a93a2;
            text-transform: uppercase;
            margin: 20px 20px 10px 20px;
            letter-spacing: 1px;
            opacity: 0;
            transform: translateX(-10px);
            transition: opacity .45s ease, transform .45s ease;
        }
        .sidebar.menu-ready .menu-header { opacity: 1; transform: translateX(0); }

        .sidebar a {
            color: #c2c7d0;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            font-size: 0.95rem;
            position: relative;
            border-radius: 0 25px 25px 0;
            margin-right: 15px;
            transform: translateX(-14px);
            opacity: 0;
            transition:
                transform .45s cubic-bezier(.2,.8,.2,1),
                opacity .45s ease,
                background-color .28s ease,
                color .28s ease,
                box-shadow .28s ease,
                padding-left .28s ease;
            will-change: transform, opacity;
        }
        .sidebar.menu-ready a { transform: translateX(0); opacity: 1; }

        .sidebar a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            transition: transform .28s ease, color .28s ease;
        }
        .sidebar a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 18%;
            bottom: 18%;
            width: 3px;
            border-radius: 4px;
            background: linear-gradient(180deg, #ffb067, #fd7e14);
            opacity: 0;
            transform: scaleY(.4);
            transition: opacity .25s ease, transform .25s ease;
        }
        .sidebar a::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 0 25px 25px 0;
            background: linear-gradient(90deg, rgba(253,126,20,0.18), rgba(255,255,255,0));
            opacity: 0;
            transition: opacity .28s ease;
            pointer-events: none;
        }
        .sidebar a:hover {
            color: #fff;
            background-color: rgba(253,126,20,0.14);
            padding-left: 24px;
            box-shadow: inset 0 0 0 1px rgba(253,126,20,0.12);
        }
        .sidebar a:hover::after { opacity: 1; }
        .sidebar a:hover::before, .sidebar a.active::before { opacity: 1; transform: scaleY(1); }
        .sidebar a:hover i { transform: translateX(2px) scale(1.06); color: #ffb067; }
        .sidebar a.active {
            color: #fff;
            background: linear-gradient(90deg, #fd7e14, #e86f0c);
            box-shadow: 0 8px 18px rgba(253,126,20,.25);
        }
        .sidebar a.active i { color: #fff; }
        .sidebar a.menu-leaving { background: rgba(255,255,255,.08); transform: translateX(4px); }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            isolation: isolate;
            background:
                radial-gradient(1200px 500px at 85% -10%, rgba(253,126,20,.10), transparent 60%),
                radial-gradient(900px 420px at 10% 10%, rgba(74,144,226,.08), transparent 60%),
                var(--app-bg);
            transition: background-color .25s ease, background .25s ease;
        }
        html[data-theme="dark"] .main-content {
            background:
                radial-gradient(1200px 500px at 85% -10%, rgba(253,126,20,.14), transparent 60%),
                radial-gradient(900px 420px at 10% 10%, rgba(74,144,226,.12), transparent 60%),
                #0f1722;
        }

        /* Background beams */
        .bg-beams {
            position: absolute;
            inset: -10% -5% auto -5%;
            height: 520px;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
            filter: blur(2px) saturate(115%);
            opacity: .9;
        }
        html[data-theme="dark"] .bg-beams { opacity: .65; filter: blur(2px) saturate(110%); }
        .bg-beams .beam {
            position: absolute;
            top: -20%;
            width: 180px;
            height: 160%;
            border-radius: 999px;
            background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(253,126,20,0.0) 15%, rgba(253,126,20,0.18) 35%, rgba(255,190,120,0.22) 50%, rgba(253,126,20,0.10) 65%, rgba(255,255,255,0) 100%);
            transform: rotate(18deg);
            mix-blend-mode: multiply;
            animation: beamMove 12s ease-in-out infinite;
        }
        html[data-theme="dark"] .bg-beams .beam { mix-blend-mode: screen; opacity: .75; }
        .bg-beams .beam.b1 { left: 8%; animation-duration: 13s; }
        .bg-beams .beam.b2 { left: 28%; width: 120px; animation-duration: 10s; animation-delay: -3s; opacity: .7; }
        .bg-beams .beam.b3 { left: 52%; width: 220px; animation-duration: 15s; animation-delay: -6s; opacity: .55; }
        .bg-beams .beam.b4 { right: 10%; width: 140px; animation-duration: 11s; animation-delay: -2s; opacity: .7; }
        .bg-beams .beam.b5 {
            left: 68%; width: 90px; animation-duration: 9s; animation-delay: -5s; opacity: .5;
            background: linear-gradient(180deg, transparent, rgba(100,160,255,.16), rgba(120,210,255,.18), rgba(100,160,255,.08), transparent);
        }
        .bg-beams .beam-glow { position: absolute; border-radius: 50%; filter: blur(40px); opacity: .55; animation: glowDrift 14s ease-in-out infinite; }
        .bg-beams .beam-glow.g1 { width: 260px; height: 260px; left: 12%; top: 8%; background: rgba(253,126,20,.18); }
        .bg-beams .beam-glow.g2 { width: 320px; height: 320px; right: 12%; top: 2%; background: rgba(111, 179, 255, .14); animation-delay: -5s; }
        @keyframes beamMove { 0%,100% { transform: translateY(0) rotate(18deg) scaleY(1); opacity: .65; } 50% { transform: translateY(28px) rotate(16deg) scaleY(1.05); opacity: 1; } }
        @keyframes glowDrift { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(20px,18px) scale(1.08); } }

        /* Spotlight */
        .cursor-spotlight {
            position: absolute; top: 0; left: 0; width: 520px; height: 520px; margin-left: -260px; margin-top: -260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 244, 232, 0.95) 0%, rgba(255, 214, 170, 0.35) 18%, rgba(253, 126, 20, 0.12) 32%, rgba(253, 126, 20, 0.04) 45%, rgba(255,255,255,0) 68%);
            pointer-events: none; z-index: 1; opacity: 0; transition: opacity .35s ease; mix-blend-mode: screen; will-change: transform;
        }
        html[data-theme="dark"] .cursor-spotlight {
            background: radial-gradient(circle, rgba(255, 210, 160, 0.20) 0%, rgba(253, 126, 20, 0.16) 18%, rgba(120, 170, 255, 0.10) 34%, rgba(255,255,255,0) 70%);
        }
        .main-content.spotlight-active .cursor-spotlight { opacity: 1; }

        .content-shell { position: relative; z-index: 2; animation: pageFadeIn .55s cubic-bezier(.2,.8,.2,1); }
        @keyframes pageFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .page-transition-out .content-shell { opacity: .35; transform: translateY(6px); transition: opacity .18s ease, transform .18s ease; }

        .topbar-glass {
            background: var(--app-surface-soft);
            backdrop-filter: blur(10px) saturate(120%);
            -webkit-backdrop-filter: blur(10px) saturate(120%);
            border: 1px solid rgba(255,255,255,0.55);
            border-radius: 14px;
            padding: 10px 14px;
            box-shadow: var(--app-shadow);
        }
        html[data-theme="dark"] .topbar-glass { border-color: rgba(255,255,255,0.08); }

        .text-orange { color: #fd7e14; }

        /* Theme toggle (bottom-left) */
        .theme-toggle {
            position: fixed;
            left: 18px;
            bottom: 18px;
            z-index: 1055;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px;
            border-radius: 999px;
            background: rgba(255,255,255,0.72);
            border: 1px solid rgba(255,255,255,0.75);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14), inset 0 1px 0 rgba(255,255,255,.9);
            backdrop-filter: blur(12px) saturate(130%);
            -webkit-backdrop-filter: blur(12px) saturate(130%);
        }
        html[data-theme="dark"] .theme-toggle {
            background: rgba(23,34,51,0.82);
            border-color: rgba(255,255,255,0.10);
            box-shadow: 0 12px 28px rgba(0,0,0,.35), inset 0 1px 0 rgba(255,255,255,.06);
        }
        .theme-toggle-btn {
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 999px;
            background: transparent;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all .22s ease;
            font-size: 15px;
        }
        .theme-toggle-btn:hover { color: #fd7e14; transform: translateY(-1px); }
        .theme-toggle-btn.active {
            background: linear-gradient(135deg, #fd7e14, #ff9a42);
            color: #fff;
            box-shadow: 0 8px 16px rgba(253,126,20,.28);
        }
        html[data-theme="dark"] .theme-toggle-btn { color: #9fb0c5; }
        html[data-theme="dark"] .theme-toggle-btn.active { color: #fff; }
        .theme-toggle-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            padding: 0 10px 0 4px;
            letter-spacing: .3px;
            white-space: nowrap;
        }
        html[data-theme="dark"] .theme-toggle-label { color: #c8d6e6; }

        /* Dark mode overrides for common UI */
        html[data-theme="dark"] .card,
        html[data-theme="dark"] .modal-content,
        html[data-theme="dark"] .dropdown-menu,
        html[data-theme="dark"] .list-group-item,
        html[data-theme="dark"] .offcanvas {
            background-color: #172233;
            color: #e5edf7;
            border-color: rgba(255,255,255,0.08);
        }
        html[data-theme="dark"] .card-header,
        html[data-theme="dark"] .card-footer,
        html[data-theme="dark"] .modal-header,
        html[data-theme="dark"] .modal-footer {
            background-color: rgba(255,255,255,0.02) !important;
            border-color: rgba(255,255,255,0.08);
            color: #e5edf7;
        }
        html[data-theme="dark"] .table {
            --bs-table-bg: transparent;
            --bs-table-color: #dbe7f5;
            --bs-table-border-color: rgba(255,255,255,0.08);
            --bs-table-striped-bg: rgba(255,255,255,0.03);
            --bs-table-hover-bg: rgba(255,255,255,0.05);
            color: #dbe7f5;
        }
        html[data-theme="dark"] .table-light,
        html[data-theme="dark"] .table thead th,
        html[data-theme="dark"] .bg-light {
            background-color: rgba(255,255,255,0.05) !important;
            color: #e5edf7 !important;
        }
        html[data-theme="dark"] .form-control,
        html[data-theme="dark"] .form-select,
        html[data-theme="dark"] .input-group-text {
            background-color: #101b29;
            color: #e5edf7;
            border-color: rgba(255,255,255,0.12);
        }
        html[data-theme="dark"] .form-control::placeholder { color: #7f93aa; }
        html[data-theme="dark"] .form-control:focus,
        html[data-theme="dark"] .form-select:focus {
            background-color: #101b29;
            color: #e5edf7;
            border-color: rgba(253,126,20,.55);
            box-shadow: 0 0 0 .2rem rgba(253,126,20,.12);
        }
        html[data-theme="dark"] .text-dark { color: #eef4fb !important; }
        html[data-theme="dark"] .text-muted,
        html[data-theme="dark"] .text-secondary { color: #9fb0c5 !important; }
        html[data-theme="dark"] .border,
        html[data-theme="dark"] .border-bottom,
        html[data-theme="dark"] .border-top,
        html[data-theme="dark"] .border-start,
        html[data-theme="dark"] .border-end {
            border-color: rgba(255,255,255,0.10) !important;
        }
        html[data-theme="dark"] .btn-close { filter: invert(1) grayscale(100%) brightness(180%); }
        html[data-theme="dark"] .alert-success { background-color: rgba(25,135,84,.18); color: #b7f0d1; border-color: rgba(25,135,84,.25); }
        html[data-theme="dark"] .alert-danger { background-color: rgba(220,53,69,.16); color: #ffc7cd; border-color: rgba(220,53,69,.25); }
        html[data-theme="dark"] .alert-warning { background-color: rgba(255,193,7,.14); color: #ffe7a3; border-color: rgba(255,193,7,.22); }
        html[data-theme="dark"] .bg-white { background-color: #172233 !important; }
        html[data-theme="dark"] .breadcrumb,
        html[data-theme="dark"] .page-link { background-color: #172233; color: #dbe7f5; border-color: rgba(255,255,255,.1); }
        html[data-theme="dark"] .page-item.active .page-link { background-color: #fd7e14; border-color: #fd7e14; color: #fff; }
        html[data-theme="dark"] hr { border-color: rgba(255,255,255,.1); opacity: 1; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .cursor-spotlight, .bg-beams { display: none !important; }
            .sidebar a, .sidebar .menu-header { opacity: 1 !important; transform: none !important; }
        }
        @media (max-width: 768px) {
            .theme-toggle { left: 12px; bottom: 12px; }
            .theme-toggle-label { display: none; }
        }
    </style>
</head>
<body>

    @php $role = Auth::user()->role ?? ''; @endphp

    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-egg text-orange"></i> ERP OVOEGG
        </div>

        <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a>

        @if(in_array($role, ['Admin', 'Produksi', 'QC', 'Gudang', 'Pimpinan']))
            <div class="menu-header">Master Data</div>
            
            @if(in_array($role, ['Admin']))
                <a href="{{ route('satuan.index') }}" class="{{ request()->is('satuan*') ? 'active' : '' }}"><i class="fas fa-ruler"></i> Satuan</a>
                <a href="{{ route('supplier.index') }}" class="{{ request()->is('supplier*') ? 'active' : '' }}"><i class="fas fa-truck"></i> Supplier</a>
            @endif

            @if(in_array($role, ['Admin', 'QC']))
                <a href="{{ route('jenis_produk.index') }}" class="{{ request()->is('jenis-produk*') ? 'active' : '' }}"><i class="fas fa-tags"></i> Jenis Produk</a>
            @endif

            @if(in_array($role, ['Admin', 'Produksi']))
                <a href="{{ route('bahan_baku.index') }}" class="{{ request()->is('bahan-baku*') ? 'active' : '' }}"><i class="fas fa-egg"></i> Bahan Baku</a>
            @endif

            @if(in_array($role, ['Admin']))
                <a href="{{ route('kemasan.index') }}" class="{{ request()->is('kemasan*') ? 'active' : '' }}"><i class="fas fa-box"></i> Kemasan</a>
            @endif

            @if(in_array($role, ['Admin', 'Gudang']))
                <a href="{{ route('gudang.index') }}" class="{{ request()->is('gudang*') ? 'active' : '' }}"><i class="fas fa-warehouse"></i> Gudang</a>
            @endif

            @if(in_array($role, ['Admin', 'Produksi']))
                <a href="{{ route('produk.index') }}" class="{{ request()->is('produk*') ? 'active' : '' }}"><i class="fas fa-cubes"></i> Produk</a>
            @endif

            @if(in_array($role, ['Admin', 'Pimpinan']))
                <a href="{{ route('komposisi-produk.index') }}" class="{{ request()->is('komposisi-produk*') ? 'active' : '' }}"><i class="fas fa-clipboard-list"></i> Komposisi Produk</a>
            @endif
        @endif

        @if(in_array($role, ['Admin', 'Gudang', 'Produksi', 'QC']))
            <div class="menu-header">Transaksi</div>
            
            @if(in_array($role, ['Admin', 'Gudang']))
                <a href="{{ route('penerimaan_bahan.index') }}" class="{{ request()->is('penerimaan-bahan*') ? 'active' : '' }}"><i class="fas fa-dolly"></i> Penerimaan Bahan</a>
                <a href="{{ route('penerimaan_kemasan.index') }}" class="{{ request()->is('penerimaan-kemasan*') ? 'active' : '' }}"><i class="fas fa-box-open"></i> Penerimaan Kemasan</a>
            @endif

            @if(in_array($role, ['Admin', 'Produksi']))
                <a href="{{ route('produksi.index') }}" class="{{ request()->is('produksi*') ? 'active' : '' }}"><i class="fas fa-industry"></i> Produksi</a>
            @endif

            @if(in_array($role, ['Admin', 'QC']))
                <a href="{{ route('qc.index') }}" class="{{ request()->is('quality-control*') ? 'active' : '' }}"><i class="fas fa-flask"></i> Quality Control</a>
            @endif

            {{-- Pengiriman Barang dipindah ke bawah QC --}}
            @if(in_array($role, ['Admin', 'Gudang']))
                <a href="{{ route('pengiriman.index') }}" class="{{ request()->is('pengiriman*') ? 'active' : '' }}">
                    <i class="fas fa-truck-ramp-box"></i> Pengiriman Barang
                </a>
                <a href="{{ route('customers.index') }}" class="{{ request()->is('customers*') ? 'active' : '' }}">
                    <i class="fas fa-user-tag"></i> Customer
                </a>
                <a href="{{ route('ekspedisi.index') }}" class="{{ request()->is('ekspedisi*') ? 'active' : '' }}">
                    <i class="fas fa-shipping-fast"></i> Ekspedisi
                </a>
            @endif
        @endif

        @if(in_array($role, ['Admin', 'Pimpinan', 'Produksi', 'QC', 'Gudang']))
            <div class="menu-header">Laporan</div>
            
            @if(in_array($role, ['Admin', 'Pimpinan', 'Produksi']))
                <a href="{{ route('laporan.produksi.index') }}" class="{{ request()->is('laporan-produksi*') ? 'active' : '' }}"><i class="fas fa-chart-line"></i> Laporan Produksi</a>
            @endif

            @if(in_array($role, ['Admin', 'Pimpinan', 'QC']))
                <a href="{{ route('laporan.qc.index') }}" class="{{ request()->is('laporan-qc*') ? 'active' : '' }}"><i class="fas fa-check-double"></i> Laporan QC</a>
            @endif

            @if(in_array($role, ['Admin', 'Pimpinan', 'Gudang']))
                <a href="{{ route('laporan.stok.index') }}" class="{{ request()->is('laporan-stok*') ? 'active' : '' }}"><i class="fas fa-boxes-stacked"></i> Laporan Stok</a>
                <a href="{{ route('laporan.outbound.index') }}" class="{{ request()->is('laporan-outbound*') ? 'active' : '' }}"><i class="fas fa-truck-fast"></i> Laporan Outbound</a>
            @endif
        @endif

        @if($role == 'Admin')
            <div class="menu-header">Pengaturan</div>
            <a href="{{ route('users.index') }}" class="{{ request()->is('users*') ? 'active' : '' }}"><i class="fas fa-users"></i> Manajemen User</a>
            <a href="{{ route('audit_log.index') }}" class="{{ request()->is('audit-log*') ? 'active' : '' }}">
                <i class="fas fa-history"></i> Audit Log
            </a>
        @endif
    </div>

    <div class="main-content" id="mainContent">
        <div class="bg-beams" aria-hidden="true">
            <span class="beam-glow g1"></span>
            <span class="beam-glow g2"></span>
            <span class="beam b1"></span>
            <span class="beam b2"></span>
            <span class="beam b3"></span>
            <span class="beam b4"></span>
            <span class="beam b5"></span>
        </div>
        <div class="cursor-spotlight" id="cursorSpotlight" aria-hidden="true"></div>

        <div class="content-shell">
            <div class="d-flex justify-content-end align-items-center mb-4 pb-2 border-bottom topbar-glass">
                <span class="me-3 fw-bold text-dark">
                    <i class="fas fa-user-circle text-orange" style="font-size: 1.2rem;"></i> 
                    {{ Auth::user()->nama ?? 'Guest' }} ({{ Auth::user()->role ?? '' }})
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>

            @yield('konten')
        </div>
    </div>

    <div class="theme-toggle" id="themeToggle" aria-label="Pengaturan tema">
        <button type="button" class="theme-toggle-btn" data-theme-value="light" title="Mode terang" aria-label="Mode terang">
            <i class="fas fa-sun"></i>
        </button>
        <button type="button" class="theme-toggle-btn" data-theme-value="dark" title="Mode gelap" aria-label="Mode gelap">
            <i class="fas fa-moon"></i>
        </button>
        <span class="theme-toggle-label" id="themeToggleLabel">Light</span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sidebar = document.querySelector('.sidebar');
            const main = document.getElementById('mainContent');
            const spotlight = document.getElementById('cursorSpotlight');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Theme toggle
            const themeButtons = document.querySelectorAll('.theme-toggle-btn[data-theme-value]');
            const themeLabel = document.getElementById('themeToggleLabel');
            const applyTheme = (theme) => {
                const next = theme === 'dark' ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', next);
                try { localStorage.setItem('ovoegg-theme', next); } catch (e) {}
                themeButtons.forEach((btn) => {
                    const active = btn.getAttribute('data-theme-value') === next;
                    btn.classList.toggle('active', active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                if (themeLabel) themeLabel.textContent = next === 'dark' ? 'Dark' : 'Light';
            };
            applyTheme(document.documentElement.getAttribute('data-theme') || 'light');
            themeButtons.forEach((btn) => {
                btn.addEventListener('click', () => applyTheme(btn.getAttribute('data-theme-value')));
            });

            // Staggered sidebar menu / submenu transition animation
            if (sidebar) {
                const items = sidebar.querySelectorAll('a, .menu-header');
                items.forEach((el, i) => {
                    const delay = Math.min(i * 45, 500);
                    el.style.transitionDelay = delay + 'ms';
                });
                requestAnimationFrame(() => sidebar.classList.add('menu-ready'));

                // Smooth page transition when clicking sidebar links
                sidebar.querySelectorAll('a[href]').forEach((link) => {
                    link.addEventListener('click', function (e) {
                        const href = link.getAttribute('href');
                        if (!href || href.startsWith('#') || link.target === '_blank' || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                        if (reduceMotion) return;
                        e.preventDefault();
                        link.classList.add('menu-leaving');
                        document.body.classList.add('page-transition-out');
                        setTimeout(() => { window.location.href = href; }, 160);
                    });
                });
            }

            // Spotlight follows cursor
            if (main && spotlight && !reduceMotion) {
                let raf = null;
                let targetX = 0, targetY = 0, currentX = 0, currentY = 0;
                let active = false;
                const render = () => {
                    currentX += (targetX - currentX) * 0.14;
                    currentY += (targetY - currentY) * 0.14;
                    spotlight.style.transform = `translate(${currentX}px, ${currentY}px)`;
                    const dx = Math.abs(targetX - currentX);
                    const dy = Math.abs(targetY - currentY);
                    if (dx > 0.4 || dy > 0.4 || active) {
                        raf = requestAnimationFrame(render);
                    } else {
                        raf = null;
                    }
                };
                const move = (e) => {
                    const rect = main.getBoundingClientRect();
                    targetX = e.clientX - rect.left;
                    targetY = e.clientY - rect.top;
                    main.classList.add('spotlight-active');
                    active = true;
                    if (!raf) raf = requestAnimationFrame(render);
                };
                main.addEventListener('pointermove', move);
                main.addEventListener('pointerenter', () => main.classList.add('spotlight-active'));
                main.addEventListener('pointerleave', () => { active = false; main.classList.remove('spotlight-active'); });
                main.addEventListener('touchmove', (e) => {
                    if (!e.touches || !e.touches[0]) return;
                    move(e.touches[0]);
                }, { passive: true });
            }

            // Smooth scroll enhancement for in-page anchors
            document.addEventListener('click', function (e) {
                const a = e.target.closest('a[href^="#"]');
                if (!a) return;
                const id = a.getAttribute('href');
                if (!id || id === '#') return;
                const target = document.querySelector(id);
                if (!target) return;
                e.preventDefault();
                target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
                history.pushState(null, '', id);
            });

            // Gentle reveal for main content blocks (works across pages)
            if (!reduceMotion) {
                const selectors = '.content-shell .card, .content-shell .alert, .content-shell .table-responsive, .content-shell form';
                const nodes = Array.from(document.querySelectorAll(selectors)).slice(0, 24);
                nodes.forEach((el, i) => {
                    if (el.closest('.liquid-dashboard')) return;
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(10px)';
                    el.style.transition = 'opacity .5s ease, transform .5s cubic-bezier(.2,.8,.2,1)';
                    el.style.transitionDelay = Math.min(i * 35, 280) + 'ms';
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            el.style.opacity = '';
                            el.style.transform = '';
                        });
                    });
                });
            }
        })();
    </script>
</body>
</html>
