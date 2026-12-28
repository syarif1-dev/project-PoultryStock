
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') - PoultryStock</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --forest: #28664F;
            --green: #3D8065;
            --sidebar: #39765F;
            --green-light: #EAF3ED;
            --cream: #F5F8F5;
            --text: #263B31;
            --muted: #66776D;
            --border: #E1EAE2;
            --red: #B94E48;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
            font-size: 14px;
            line-height: 1.6;
        }

        /* TOPBAR */

        header.topbar {
            width: 100%;
            height: 80px;
            min-height: 80px;
            background: #28664F !important;
            border-bottom: 1px solid #205640;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 30px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 13px;
            background: #EAF3ED;
            padding: 9px 13px;
            border: 1px solid #DCE9DF;
            border-radius: 12px;
            font-size: 13px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #D3E8D9;
            color: #24563F;
            font-size: 16px;
            font-weight: 700;
        }

        .topbar-user strong {
            color: #24563F;
            font-size: 13px;
        }

        .topbar-user .muted {
            color: #647A6B;
            font-size: 12px;
        }

        .topbar-user form { margin: 0; }

        .topbar-user button {
            background: #FFFFFF;
            color: #24563F;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .topbar-user button:hover { background: #DDECE1; }

        /* MAIN LAYOUT */

        .shell {
            display: flex;
            min-height: calc(100vh - 80px);
        }

        /* SIDEBAR */

        aside.sidebar {
            width: 250px;
            min-width: 250px;
            flex-shrink: 0;
            background: #39765F !important;
            padding: 25px 16px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 3px 9px 23px;
            margin-bottom: 17px;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 12px;
            background: white;
            color: #39765F;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 18px;
            color: white;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-tagline {
            font-size: 10px;
            color: #E2EEE6;
            margin-top: 2px;
        }

        .sidebar-label {
            font-size: 10px;
            font-weight: 700;
            color: #D6E6DB;
            letter-spacing: 1px;
            padding: 12px 12px 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            margin: 3px 0;
            color: #FFFFFF;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,.15);
            color: white;
        }

        .sidebar a.active {
            background: white;
            color: #28664F;
            font-weight: 700;
        }

        .menu-icon {
            width: 21px;
            text-align: center;
            color: #E0EFE5;
            font-size: 17px;
        }

        .sidebar a.active .menu-icon {
            color: #28664F;
        }

        /* SIDEBAR FOOTER */

        .sidebar-footer {
            margin-top: auto;
            padding: 17px 10px 5px;
            border-top: 1px solid rgba(255,255,255,.2);
            color: #E0ECE4;
            font-size: 11px;
            line-height: 1.8;
        }

        .sidebar-footer strong {
            color: white;
            font-size: 12px;
        }

        /* CONTENT */

        .content {
            flex: 1;
            min-width: 0;
            padding: 30px;
            background: #F5F8F5 !important;
        }

        h1 {
            color: #28664F;
            font-size: 27px;
            font-weight: 800;
            margin-top: 0;
            margin-bottom: 8px;
            letter-spacing: -.5px;
        }

        h2 {
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
        }

        h3 {
            color: var(--text);
            font-weight: 700;
        }

        p { line-height: 1.7; }

        .muted {
            color: var(--muted);
            font-size: 13px;
        }

        /* BANNER */

        .welcome-banner,
        .hero-banner,
        .dashboard-banner {
            color: white;
        }

        .welcome-banner h1,
        .welcome-banner h2,
        .hero-banner h1,
        .hero-banner h2,
        .dashboard-banner h1,
        .dashboard-banner h2 {
            color: white !important;
        }

        .welcome-banner p,
        .hero-banner p,
        .dashboard-banner p {
            color: #F1F7F2;
        }

        /* CARD */

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 21px;
            margin-bottom: 18px;
            box-shadow: 0 3px 12px rgba(40,70,50,.04);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 17px;
        }

        /* BUTTON */

        button, .btn {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 11px 16px;
            background: #3D8065;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        button:hover, .btn:hover {
            background: #28664F;
            color: white;
        }

        .btn-secondary {
            background: #EAF1EB;
            color: #28664F;
        }

        .btn-secondary:hover {
            background: #D9E8DD;
            color: #28664F;
        }

        .btn-danger {
            background: #B94E48;
            color: white;
        }

        .btn-danger:hover {
            background: #983E39;
        }

        /* FORM */

        label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            color: var(--text);
            margin: 13px 0 7px;
        }

        input, select, textarea {
            width: 100%;
            min-height: 44px;
            padding: 11px 13px;
            border: 1px solid #CFDCD2;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 400;
            background: white;
            color: var(--text);
            outline: none;
        }

        input::placeholder,
        textarea::placeholder {
            color: #78877D;
            opacity: 1;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #3D8065;
            box-shadow: 0 0 0 3px rgba(61,128,101,.13);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            min-width: 600px;
        }

        th, td {
            padding: 13px 15px;
            border-bottom: 1px solid #E8EEE9;
            text-align: left;
            font-size: 14px;
            color: #34483C;
        }

        th {
            background: #EAF2EC;
            color: #294D39;
            font-weight: 700;
        }

        tr:hover td {
            background: #F7FAF7;
        }

        /* ALERT */

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 17px;
            background: #E8F3EA;
            color: #286144;
            font-size: 14px;
            border: 1px solid #D5E8D9;
        }

        .error { color: #B94E48; }

        .actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
            align-items: center;
        }

        /* PAGINATION */

        nav[role="navigation"] svg {
            width: 20px !important;
            height: 20px !important;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            aside.sidebar {
                width: 220px;
                min-width: 220px;
            }

            .content { padding: 22px; }
        }

        @media(max-width: 700px) {
            .shell { display: block; }

            aside.sidebar {
                width: 100%;
                min-width: 100%;
                padding: 13px;
            }

            .brand { padding-bottom: 14px; }

            .sidebar a {
                display: inline-flex;
                margin: 3px;
                padding: 9px 10px;
            }

            .sidebar-label,
            .sidebar-footer {
                display: none;
            }

            .content { padding: 17px; }

            header.topbar { padding: 0 15px; }
        }
    </style>
</head>

<body>

<header class="topbar">
    @auth
        <div class="topbar-user">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->nama ?: auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <strong>{{ auth()->user()->nama ?: auth()->user()->name }}</strong>
                <div class="muted">{{ ucfirst(auth()->user()->role) }}</div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    @endauth
</header>

<div class="shell">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-logo">P.</div>
            <div>
                <div class="brand-name">PoultryStock</div>
                <div class="brand-tagline">Smart Stock Management</div>
            </div>
        </div>

        @auth

        <div class="sidebar-label">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        {{-- ================= ADMIN ================= --}}

        @if(auth()->user()->role === 'admin')

            <div class="sidebar-label">DATA MASTER</div>

            <a href="{{ route('suppliers.index') }}"
               class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                Supplier
            </a>

            <a href="{{ route('bahan_baku.index') }}"
               class="{{ request()->routeIs('bahan_baku.*') ? 'active' : '' }}">
                <span class="menu-icon">▣</span>
                Bahan Baku
            </a>

            <a href="{{ route('produk.index') }}"
               class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">
                <span class="menu-icon">◇</span>
                Data Produk
            </a>

            @if(Route::has('pelanggan.index'))
                <a href="{{ route('pelanggan.index') }}"
                   class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                    <span class="menu-icon">♙</span>
                    Pelanggan
                </a>
            @endif

            <div class="sidebar-label">TRANSAKSI</div>

            <a href="{{ route('penjualan.index') }}"
               class="{{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
                <span class="menu-icon">↑</span>
                Barang Keluar
            </a>

            <div class="sidebar-label">PENGATURAN</div>

            <a href="{{ route('users.index') }}"
               class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="menu-icon">⚙</span>
                Hak Akses
            </a>

        @endif

{{-- ================= STAFF PRODUKSI ================= --}}

@if(auth()->user()->role === 'produksi')

    <div class="sidebar-label">OPERASIONAL</div>

    <a href="{{ route('staff.bahan_baku.index') }}"
       class="{{ request()->routeIs('staff.bahan_baku.*') ? 'active' : '' }}">
        <span class="menu-icon">▣</span>
        Stok Bahan Baku
    </a>

    {{-- DATA PRODUK --}}
    <a href="{{ route('staff.produk.index') }}"
       class="{{ request()->routeIs('staff.produk.*') ? 'active' : '' }}">
        <span class="menu-icon">◇</span>
        Data Produk
    </a>

    <a href="{{ route('penerimaan.index') }}"
       class="{{ request()->routeIs('penerimaan.*') ? 'active' : '' }}">
        <span class="menu-icon">↓</span>
        Barang Masuk
    </a>

    <a href="{{ route('produksi-data.index') }}"
       class="{{ request()->routeIs('produksi-data.index') ? 'active' : '' }}">
        <span class="menu-icon">▦</span>
        Data Produksi
    </a>

    <a href="{{ route('produksi-data.create') }}"
       class="{{ request()->routeIs('produksi-data.create') ? 'active' : '' }}">
        <span class="menu-icon">＋</span>
        Catat Produksi
    </a>

    <a href="{{ route('kondisi-produk.index') }}"
       class="{{ request()->routeIs('kondisi-produk.*') ? 'active' : '' }}">
        <span class="menu-icon">◇</span>
        Kondisi Produk
    </a>

@endif

{{-- ================= OWNER ================= --}}

@if(auth()->user()->role === 'owner')

    <div class="sidebar-label">MONITORING</div>

    {{-- DATA PRODUK --}}
    <a href="{{ route('owner.produk.index') }}"
       class="{{ request()->routeIs('owner.produk.*') ? 'active' : '' }}">
        <span class="menu-icon">◇</span>
        Data Produk
    </a>

    <a href="{{ route('laporan.index') }}"
       class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <span class="menu-icon">▥</span>
        Laporan
    </a>

    <a href="{{ route('riwayat.index') }}"
       class="{{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
        <span class="menu-icon">◷</span>
        Riwayat Aktivitas
    </a>

@endif

        @endauth

        <div class="sidebar-footer">
            <strong>POULTRYSTOCK</strong><br>
            Management Dashboard
        </div>

    </aside>

    <main class="content">

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert"
                 style="background:#fff0ef;color:#a43d38;border-color:#f3d6d3;">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert"
                 style="background:#fff0ef;color:#a43d38;border-color:#f3d6d3;">

                <strong>Periksa input:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        @yield('content')

    </main>

</div>

</body>
</html>
