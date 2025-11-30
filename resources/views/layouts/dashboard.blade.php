<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NusantaraFunds Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ asset('storage/logo/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #e67e22;
            --success: #27ae60;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #3498db;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --gray: #95a5a6;
            --white: #ffffff;
            --sidebar-width: 220px;
            --sidebar-mini-width: 70px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(230, 126, 34, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(230, 126, 34, 0); }
            100% { box-shadow: 0 0 0 0 rgba(230, 126, 34, 0); }
        }

        @keyframes slideFromLeft {
            from { transform: translateX(-50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideFromUp {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .sfl { animation: slideFromLeft 0.6s ease-out; }

        .sidebar {
            background-color: var(--primary);
            min-height: 100vh;
            transition: width 0.3s ease-out, transform 0.3s ease-out;
            z-index: 1030;
            position: fixed;
            width: var(--sidebar-width);
            top: 0;
            left: 0;
            overflow-y: auto;
            overflow-x: hidden;
            height: 100vh;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            will-change: transform, width;
        }

        @media (min-width: 992px) {
            .sidebar {
                animation: slideFromLeft 0.6s ease-out;
            }
            .sfl { animation: slideFromLeft 0.6s ease-out; }
        }

        .sidebar .sidebar-dropdown-menu { position: relative; width: 100%; }

        /* Ensure dropdown menu is visible when expanded */
        .sidebar .sidebar-dropdown-menu.show {
            display: block !important;
            height: auto !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        /* Dropdown menu links visibility */
        .sidebar .sidebar-dropdown-menu .nav-link {
            background-color: #23313f;
            font-size: 0.9rem;
            display: flex !important;
            align-items: center;
            padding: 0.75rem 1rem 0.75rem 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            width: 100%;
            border-left: 4px solid transparent;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            margin-left: 1.25rem; /* Set to 1.25rem for perfect alignment */
        }

        .sidebar .sidebar-dropdown-menu .nav-link:hover,
        .sidebar .sidebar-dropdown-menu .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-left: 4px solid var(--secondary);
            transform: translateX(5px);
            margin-left: calc(1.25rem - 4px); /* Adjusted for new margin */
        }

        /* Force Bootstrap collapse to show content */
        .sidebar .sidebar-dropdown-menu.collapse.show {
            display: block !important;
        }

        .sidebar .sidebar-dropdown-menu.collapsing {
            display: block !important;
        }

        /* Ensure all child elements are visible when dropdown is shown */
        .sidebar .sidebar-dropdown-menu.show .nav-item,
        .sidebar .sidebar-dropdown-menu.show ul,
        .sidebar .sidebar-dropdown-menu.show li {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        .sidebar::-webkit-scrollbar { width: 6px; }
        .sidebar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--secondary);
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .sidebar::-webkit-scrollbar-thumb:hover { background: #d35400; }

        .sidebar.mini { width: var(--sidebar-mini-width); }

        .sidebar-brand {
            padding: 15px 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            flex-direction: column;
            text-align: center;
            width: 100%;
            transition: all 0.3s ease;
        }

        .logo-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            transition: transform 0.5s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .logo-img:hover { transform: rotate(360deg); }

        .sidebar-brand .brand-text {
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
            margin-top: 5px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            transition: opacity 0.3s ease;
        }

        .sidebar.mini .brand-text { opacity: 0; display: none; }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-left: 4px solid transparent;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            width: 100%;
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--secondary);
            transform: translateX(5px);
            margin-left: -4px;
        }

        .sidebar .nav-link:before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background-color: rgba(230, 126, 34, 0.2);
            z-index: -1;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover:before { width: 100%; }

        .sidebar .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
            transition: transform 0.3s ease;
        }

        .sidebar .nav-link:hover i {
            transform: scale(1.2) rotate(5deg);
            color: var(--secondary);
        }

        .sidebar .nav-link-text { transition: opacity 0.2s ease; }

        .sidebar.mini .nav-link-text { opacity: 0; display: none; }
        .sidebar.mini .nav-link i { margin-right: 0; width: 100%; font-size: 1.2rem; }
        .sidebar.mini .nav-link { text-align: center; padding: 0.8rem; justify-content: center; }

        .sidebar-collapse .nav-link { background-color: #23313f; font-size: 0.9rem; }

        .sidebar .sidebar-dropdown-toggle::after { display: none; }
        .sidebar .sidebar-dropdown-toggle .sidebar-dropdown-icon {
            margin-left: auto;
            transition: all 0.3s ease;
            transform-origin: center;
            font-size: 0.8rem;
        }

        .sidebar:not(.mini) .sidebar-dropdown-toggle.show .sidebar-dropdown-icon { transform: rotate(180deg); }
        .sidebar.mini .sidebar-dropdown-toggle.show .sidebar-dropdown-icon { transform: translateY(-50%) rotate(180deg); }

        .sidebar.mini .sidebar-dropdown-toggle .sidebar-dropdown-icon {
            font-size: 0.6rem !important;
            opacity: 1 !important;
            position: absolute;
            right: 8px;
            left: auto;
            top: 50%;
            transform: translateY(-50%);
            margin-left: 0;
            width: auto;
        }

        .sidebar.mini:not(:hover) .sidebar-dropdown-toggle:not(.show) .sidebar-dropdown-icon { opacity: 0; }
        .sidebar.mini:hover .sidebar-dropdown-toggle .sidebar-dropdown-icon { opacity: 1; }

        .profile-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 2px solid var(--secondary);
            transition: all 0.3s ease;
            box-shadow: 0 0 0 rgba(230, 126, 34, 0.4);
            animation: pulse 2s infinite;
            object-fit: cover;
        }

        .sidebar-toggle {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1100;
            background-color: var(--primary);
            border: none;
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            border: 2px solid var(--secondary);
        }

        .sidebar-mini-toggle {
            position: fixed;
            top: 20px;
            left: calc(var(--sidebar-width) - 22px);
            z-index: 1100;
            background-color: var(--primary);
            border: none;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            border: 2px solid var(--secondary);
        }

        .sidebar.mini + .sidebar-mini-toggle { left: calc(var(--sidebar-mini-width) - 15px); }

        .sidebar-toggle:hover,
        .sidebar-mini-toggle:hover {
            background-color: var(--secondary);
            transform: scale(1.1);
        }

        .content-wrapper {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s ease-out, transform 0.3s ease-out;
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
        }

        .sidebar.mini ~ .content-wrapper {
            margin-left: var(--sidebar-mini-width);
            width: calc(100% - var(--sidebar-mini-width));
        }

        .header-section {
            background: linear-gradient(135deg, #ffffff, #f2f2f2);
            border-radius: 15px;
            padding: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            animation: slideFromUp 0.6s ease-out;
        }

        .welcome-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .welcome-text h4 { margin: 0; font-weight: 600; color: #333; }
        .welcome-text span { color: var(--secondary); font-weight: 600; }
        .welcome-text .header-icon { color: var(--secondary); }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar > .nav > .nav-item { opacity: 0; transform: translateX(-20px); }
        .sidebar > .nav > .nav-item.animate-active { animation: fadeInRight 0.5s ease forwards; }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1020;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.show { display: block; opacity: 1; animation: fadeIn 0.3s ease forwards; }

        .mini-tooltip {
            position: fixed;
            left: calc(var(--sidebar-mini-width) + 10px);
            background-color: var(--dark);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            z-index: 1150;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 991.98px) {
            .content-wrapper {
                margin-left: 0 !important;
                transform: translateX(0);
                width: 100%;
            }
            .sidebar {
                transform: translateX(-100%);
                z-index: 1040;
            }
            .sidebar.show { transform: translateX(0); width: var(--sidebar-width); }
            .sidebar.mini { transform: translateX(0); box-shadow: 3px 0 15px rgba(0, 0, 0, 0.2); width: var(--sidebar-mini-width); }
            .sidebar.mini.show { transform: translateX(0); }
            .sidebar-toggle { display: flex; }
            .sidebar-mini-toggle { display: none; }
            .sidebar.show ~ .sidebar-mini-toggle { display: flex; left: calc(var(--sidebar-width) - 22px); }
            .sidebar.mini.show ~ .sidebar-mini-toggle { display: flex; left: calc(var(--sidebar-mini-width) - 15px); }
            .sidebar.mini ~ .sidebar-overlay { display: none; }
            .welcome-section { flex-direction: column; align-items: center; text-align: center; gap: 15px; }
            .sidebar.mini ~ .content-wrapper {
                margin-left: var(--sidebar-mini-width);
                width: calc(100% - var(--sidebar-mini-width));
                transform: translateX(var(--sidebar-mini-width));
            }
            .sidebar.mini { z-index: 1050; }
            .sidebar.mini .sidebar-dropdown-menu {
                left: var(--sidebar-mini-width);
                top: 0;
                width: 200px;
                height: 100vh;
                z-index: 1060;
            }
        }

        @media (max-width: 767.98px) {
            .user-profile { flex-direction: row; justify-content: center; gap: 10px; }
            .user-profile .text-end { text-align: right !important; }
            .sidebar.mini ~ .content-wrapper { padding-left: 15px; }
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: var(--secondary); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #d35400; }

        /* Pagination icon fixes */
        .pagination .page-link i.fas {
            font-size: 0.75em !important;
            line-height: 1 !important;
            width: auto !important;
            height: auto !important;
        }
        
        .pagination .page-link {
            font-size: 0.875rem !important;
            padding: 0.5rem 0.75rem !important;
        }
        
        .pagination .page-link i {
            font-size: 0.7em !important;
        }
        
        /* Override any large icon styles */
        .pagination .fa-chevron-left,
        .pagination .fa-chevron-right {
            font-size: 0.7em !important;
        }
    </style>
    @stack('styles')
</head>
<body class="{{ $bodyClass ?? '' }}">
    @php
        $user = auth()->user();
        $role = $user?->role ?? 'default';
        $activePage = $activePage ?? 'dashboard';

        $pageKey = strtolower(trim($activePage));

        $pageTitles = [
            'dashboard' => 'Dashboard',
            'pendapatan' => 'Pendapatan',
            'pengeluaran' => 'Pengeluaran',
            'laporan keuangan' => 'Laporan Keuangan',
            'rekap laba rugi' => 'Rekap Laba Rugi',
            'modal usaha' => 'Modal Usaha',
            'user profit share' => 'User Profit Share',
            'pembelian bahan' => 'Pembelian Bahan',
            'transaksi' => 'Transaksi Kasir',
            'menu' => 'Menu',
            'supplier' => 'Supplier',
            'karyawan' => 'Karyawan',
            'absensi' => 'Absensi',
            'stok bahan' => 'Stok Bahan',
            'verifikasi user' => 'Verifikasi Pengguna',
            'pengaturan' => 'Pengaturan Profil',
        ];

        $pageSubtitles = [
            'dashboard' => 'Ringkasan kinerja dan aktivitas hari ini',
            'pendapatan' => 'Pengelolaan dan riwayat pendapatan outlet',
            'pengeluaran' => 'Catatan pengeluaran operasional dan lainnya',
            'laporan keuangan' => 'Ringkasan pendapatan dan pengeluaran harian serta akses rekap laba rugi.',
            'rekap laba rugi' => 'Laporan laba rugi lengkap termasuk gaji karyawan pada periode tertentu.',
            'modal usaha' => 'Pengelolaan saldo modal usaha untuk menopang seluruh pengeluaran.',
            'user profit share' => 'Data pembagian profit untuk setiap user owner dan manajer',
            'pembelian bahan' => 'Pencatatan dan riwayat pembelian bahan baku.',
            'transaksi' => 'Pencatatan transaksi penjualan kasir dan riwayatnya',
            'menu' => 'Kelola daftar menu dan kategorinya',
            'supplier' => 'Manajemen data supplier dan relasi bisnis',
            'karyawan' => 'Data dan pengelolaan karyawan outlet',
            'absensi' => 'Rekap dan pemantauan absensi karyawan',
            'stok bahan' => 'Monitoring dan pengelolaan stok bahan baku',
            'verifikasi user' => 'Kelola dan verifikasi akun baru yang didaftarkan oleh pengguna.',
            'pengaturan' => 'Kelola informasi profil akun dan pengaturan keamanan pribadi.',
        ];

        $pageIcons = [
            'dashboard' => 'fas fa-home',
            'pendapatan' => 'fas fa-arrow-circle-down',
            'pengeluaran' => 'fas fa-arrow-circle-up',
            'laporan keuangan' => 'fas fa-chart-bar',
            'rekap laba rugi' => 'fas fa-money-bill-wave',
            'modal usaha' => 'fas fa-wallet',
            'user profit share' => 'fas fa-handshake',
            'pembelian bahan' => 'fas fa-cart-plus',
            'transaksi' => 'fas fa-cash-register',
            'menu' => 'fas fa-utensils',
            'supplier' => 'fas fa-handshake',
            'karyawan' => 'fas fa-users',
            'absensi' => 'fas fa-user-clock',
            'stok bahan' => 'fas fa-box',
            'verifikasi user' => 'fas fa-user-check',
            'pengaturan' => 'fas fa-user-cog',
        ];

        $headerIcon = trim($__env->yieldContent('header_icon'));
        if ($headerIcon === '') {
            $headerIcon = $pageIcons[$pageKey] ?? null;
        }

        $headerTitle = trim($__env->yieldContent('header_title'));
        if ($headerTitle === '') {
            $headerTitle = $pageTitles[$pageKey] ?? ucfirst($activePage);
        }

        $headerSubtitle = trim($__env->yieldContent('header_subtitle'));
        if ($headerSubtitle === '') {
            $headerSubtitle = $pageSubtitles[$pageKey] ?? $headerTitle;
        }

        if ($headerIcon === null) {
            $headerIcon = 'fas fa-circle';
        }

        $dashboardRoutes = [
            'admin' => route('admin.dashboard'),
            'owner' => route('owner.dashboard'),
            'manajer' => route('manajer.dashboard'),
            'kasir' => route('kasir.dashboard'),
        ];
        $navItems = [
            [
                'label' => 'Dashboard',
                'icon' => 'fas fa-home',
                'route' => $dashboardRoutes[$role] ?? route('admin.dashboard'),
                'active' => request()->routeIs(($role !== 'default' ? $role . '.' : '') . 'dashboard') || request()->routeIs('dashboard'),
            ],
            [
                'label' => 'Transaksi',
                'icon' => 'fas fa-cash-register',
                'route' => $role === 'kasir' ? route('kasir.transaksi.index') : '#',
                'active' => request()->routeIs('kasir.transaksi.*'),
                'visible' => $role === 'kasir',
            ],
            [
                'label' => 'Pelanggan',
                'icon' => 'fas fa-users',
                'route' => $role === 'kasir' ? route('kasir.pelanggan.index') : '#',
                'active' => request()->routeIs('kasir.pelanggan.*'),
                'visible' => $role === 'kasir',
            ],
            [
                'label' => 'Alur Keuangan',
                'icon' => 'fas fa-coins',
                'route' => '#',
                'active' => request()->routeIs('manajer.pendapatan*')
                    || request()->routeIs('manajer.pengeluaran*')
                    || request()->routeIs('owner.pendapatan')
                    || request()->routeIs('owner.pengeluaran'),
                'visible' => in_array($role, ['manajer', 'owner'], true),
                'children' => [
                    [
                        'label' => 'Pendapatan',
                        'icon' => 'fas fa-arrow-circle-down',
                        'route' => $role === 'manajer'
                            ? route('manajer.pendapatan')
                            : ($role === 'owner' ? route('owner.pendapatan') : '#'),
                        'active' => request()->routeIs('manajer.pendapatan*') || request()->routeIs('owner.pendapatan'),
                    ],
                    [
                        'label' => 'Pengeluaran',
                        'icon' => 'fas fa-arrow-circle-up',
                        'route' => $role === 'manajer'
                            ? route('manajer.pengeluaran')
                            : ($role === 'owner' ? route('owner.pengeluaran') : '#'),
                        'active' => request()->routeIs('manajer.pengeluaran*') || request()->routeIs('owner.pengeluaran'),
                    ],
                ],
            ],
            [
                'label' => 'Laporan',
                'icon' => 'fas fa-file-invoice-dollar',
                'route' => '#',
                'active' => request()->routeIs('manajer.laporan-keuangan.*')
                    || request()->routeIs('manajer.rekap-laba-rugi')
                    || request()->routeIs('manajer.modal')
                    || request()->routeIs('manajer.user-profit-share*')
                    || request()->routeIs('owner.laporan-keuangan.*')
                    || request()->routeIs('owner.rekap-laba-rugi')
                    || request()->routeIs('owner.modal')
                    || request()->routeIs('owner.user-profit-share'),
                'visible' => in_array($role, ['manajer', 'owner'], true),
                'children' => [
                    [
                        'label' => 'Laporan Keuangan',
                        'icon' => 'fas fa-chart-bar',
                        'route' => $role === 'manajer'
                            ? route('manajer.laporan-keuangan.index')
                            : ($role === 'owner' ? route('owner.laporan-keuangan.index') : '#'),
                        'active' => request()->routeIs('manajer.laporan-keuangan.*') || request()->routeIs('owner.laporan-keuangan.*'),
                    ],
                    [
                        'label' => 'Rekap Laba Rugi',
                        'icon' => 'fas fa-money-bill-wave',
                        'route' => $role === 'manajer'
                            ? route('manajer.rekap-laba-rugi')
                            : ($role === 'owner' ? route('owner.rekap-laba-rugi') : '#'),
                        'active' => request()->routeIs('manajer.rekap-laba-rugi') || request()->routeIs('owner.rekap-laba-rugi'),
                    ],
                    [
                        'label' => 'Modal Usaha',
                        'icon' => 'fas fa-wallet',
                        'route' => $role === 'manajer'
                            ? route('manajer.modal')
                            : ($role === 'owner' ? route('owner.modal') : '#'),
                        'active' => request()->routeIs('manajer.modal') || request()->routeIs('owner.modal'),
                    ],
                    [
                        'label' => 'User Profit Share',
                        'icon' => 'fas fa-handshake',
                        'route' => $role === 'manajer'
                            ? route('manajer.user-profit-share.index')
                            : ($role === 'owner' ? route('owner.modal') : '#'),
                        'active' => request()->routeIs('manajer.user-profit-share*') || request()->routeIs('owner.user-profit-share'),
                    ],
                ],
            ],
            [
                'label' => 'Karyawan',
                'icon' => 'fas fa-users',
                'route' => '#',
                'active' => request()->routeIs('manajer.karyawan*')
                    || request()->routeIs('manajer.absensi*')
                    || request()->routeIs('manajer.detail-absensi')
                    || request()->routeIs('manajer.shift-karyawan*')
                    || request()->routeIs('manajer.gaji-karyawan*'),
                'visible' => $role === 'manajer',
                'children' => [
                    [
                        'label' => 'Data Karyawan',
                        'icon' => 'fas fa-users',
                        'route' => $role === 'manajer' ? route('manajer.karyawan') : '#',
                        'active' => request()->routeIs('manajer.karyawan*'),
                    ],
                    [
                        'label' => 'Shift Karyawan',
                        'icon' => 'fas fa-business-time',
                        'route' => $role === 'manajer' ? route('manajer.shift-karyawan') : '#',
                        'active' => request()->routeIs('manajer.shift-karyawan*'),
                    ],
                    [
                        'label' => 'Absensi',
                        'icon' => 'fas fa-user-clock',
                        'route' => $role === 'manajer' ? route('manajer.absensi') : '#',
                        'active' => request()->routeIs('manajer.absensi*') || request()->routeIs('manajer.detail-absensi'),
                    ],
                    [
                        'label' => 'Gaji Karyawan',
                        'icon' => 'fas fa-money-bill-wave',
                        'route' => $role === 'manajer' ? route('manajer.gaji-karyawan') : '#',
                        'active' => request()->routeIs('manajer.gaji-karyawan*'),
                    ],
                ],
            ],
            [
                'label' => 'Bahan Baku',
                'icon' => 'fas fa-boxes',
                'route' => '#',
                'active' => request()->routeIs('manajer.bahan-baku*')
                    || request()->routeIs('manajer.pembelian-bahan*')
                    || request()->routeIs('manajer.pemakaian-bahan*')
                    || request()->routeIs('manajer.stok-harian*')
                    || request()->routeIs('manajer.stok-rekonsiliasi')
                    || request()->routeIs('owner.bahan-baku*')
                    || request()->routeIs('owner.pembelian-bahan*'),
                'visible' => in_array($role, ['manajer', 'owner'], true),
                'children' => [
                    [
                        'label' => 'Stok Bahan',
                        'icon' => 'fas fa-box',
                        'route' => $role === 'manajer'
                            ? route('manajer.bahan-baku')
                            : ($role === 'owner' ? route('owner.bahan-baku') : '#'),
                        'active' => request()->routeIs('manajer.bahan-baku') || request()->routeIs('owner.bahan-baku'),
                    ],
                    [
                        'label' => 'Stok Harian',
                        'icon' => 'fas fa-clipboard-list',
                        'route' => $role === 'manajer' ? route('manajer.stok-harian.index') : '#',
                        'active' => request()->routeIs('manajer.stok-harian*'),
                    ],
                    [
                        'label' => 'Rekonsiliasi Stok',
                        'icon' => 'fas fa-balance-scale',
                        'route' => $role === 'manajer' ? route('manajer.stok-rekonsiliasi') : '#',
                        'active' => request()->routeIs('manajer.stok-rekonsiliasi'),
                    ],
                    [
                        'label' => 'Pembelian',
                        'icon' => 'fas fa-cart-plus',
                        'route' => $role === 'manajer'
                            ? route('manajer.pembelian-bahan')
                            : ($role === 'owner' ? route('owner.pembelian-bahan') : '#'),
                        'active' => request()->routeIs('manajer.pembelian-bahan*') || request()->routeIs('owner.pembelian-bahan*'),
                    ],
                    [
                        'label' => 'Pemakaian',
                        'icon' => 'fas fa-balance-scale-right',
                        'route' => $role === 'manajer' ? route('manajer.pemakaian-bahan') : '#',
                        'active' => request()->routeIs('manajer.pemakaian-bahan*'),
                    ],
                ],
            ],
            [
                'label' => 'Menu',
                'icon' => 'fas fa-utensils',
                'route' => $role === 'manajer'
                    ? route('manajer.menu')
                    : ($role === 'owner' ? route('owner.menu') : '#'),
                'active' => request()->routeIs('manajer.menu*') || request()->routeIs('owner.menu*'),
                'visible' => in_array($role, ['manajer', 'owner'], true),
            ],
            [
                'label' => 'User Verification',
                'icon' => 'fas fa-user-check',
                'route' => $role === 'admin' ? route('admin.user-verification.index') : '#',
                'active' => request()->routeIs('admin.user-verification.*'),
                'visible' => $role === 'admin',
            ],
            [
                'label' => 'Pengaturan',
                'icon' => 'fas fa-user-cog',
                'route' => route('settings.index'),
                'active' => request()->routeIs('settings.*'),
            ],
        ];
    @endphp

    @include('layouts.partials.global-modals')

    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    @include('dashboard.partials.sidebar', ['navItems' => $navItems])

    <button class="sidebar-mini-toggle sfl" id="sidebarMiniToggle">
        <i class="fas fa-chevron-left" id="miniToggleIcon"></i>
    </button>

    <div class="mini-tooltip" id="miniTooltip"></div>

    <div class="content-wrapper" id="content">
        <div class="container-fluid py-2">
            <div class="header-section mb-4">
                <div class="welcome-section">
                    <div class="welcome-text">
                        <h4 class="title">
                            @if (!empty($headerIcon))
                                <i class="header-icon {{ $headerIcon }} me-2"></i>
                            @endif
                            {{ $headerTitle }}
                        </h4>
                        <p class="text-muted mb-0">{{ $headerSubtitle }}</p>
                    </div>
                    <div class="user-profile">
                        <div class="text-end">
                            <p class="mb-0 fw-bold">{{ $user?->nama_depan }} {{ $user?->nama_belakang }}</p>
                            <small class="text-muted">{{ ucfirst($role) }}</small>
                        </div>
                        <img src="{{ $user?->foto_profil_url ?? asset('php/assets/img/pp.png') }}" alt="User profile" class="profile-img">
                    </div>
                </div>
            </div>

            @yield('content')
        </div>
    </div>

    <!-- Global Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalTitle">Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="confirmModalMessage">Apakah Anda yakin?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmModalButton">Ya, lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Berhasil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <i class="fas fa-check-circle text-success fs-1 mb-3"></i>
                        <p id="successModalMessage">Operasi berhasil</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const toggleBtn = document.getElementById('sidebarToggle');
            const miniToggleBtn = document.getElementById('sidebarMiniToggle');
            const miniToggleIcon = document.getElementById('miniToggleIcon');
            const overlay = document.getElementById('sidebarOverlay');
            const logo = document.querySelector('.logo-img');
            const brandText = document.querySelector('.brand-text');
            const navItems = document.querySelectorAll('.sidebar > .nav > .nav-item');
            const miniTooltip = document.getElementById('miniTooltip');
            const sidebarDropdownToggles = document.querySelectorAll('.sidebar-dropdown-toggle');

            if (!sidebar || !content || !toggleBtn || !miniToggleBtn || !miniToggleIcon) {
                return;
            }

            sidebarDropdownToggles.forEach(toggle => {
                const targetSelector = toggle.getAttribute('data-bs-target');
                const target = document.querySelector(targetSelector);
                if (!target) {
                    return;
                }
                const collapse = new bootstrap.Collapse(target, { toggle: false });

                target.addEventListener('show.bs.collapse', () => {
                    const icon = toggle.querySelector('.sidebar-dropdown-icon');
                    if (icon) {
                        icon.style.transition = 'transform 0.3s ease';
                        icon.style.transform = sidebar.classList.contains('mini')
                            ? 'translateY(-50%) rotate(180deg)'
                            : 'rotate(180deg)';
                    }
                });

                target.addEventListener('hide.bs.collapse', () => {
                    const icon = toggle.querySelector('.sidebar-dropdown-icon');
                    if (icon) {
                        icon.style.transition = 'transform 0.3s ease';
                        icon.style.transform = sidebar.classList.contains('mini')
                            ? 'translateY(-50%) rotate(0deg)'
                            : 'rotate(0deg)';
                    }
                });

                toggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    // Handle normal sidebar mode
                    if (!sidebar.classList.contains('mini')) {
                        if (target.classList.contains('show')) {
                            collapse.hide();
                            toggle.classList.remove('show');
                            toggle.setAttribute('aria-expanded', 'false');
                        } else {
                            collapse.show();
                            toggle.classList.add('show');
                            toggle.setAttribute('aria-expanded', 'true');
                        }
                        return;
                    }

                    // Handle mini sidebar mode (existing code)
                    e.stopPropagation();

                    if (this.classList.contains('show')) {
                        collapse.hide();
                        this.classList.remove('show');
                        this.setAttribute('aria-expanded', 'false');
                    } else {
                        collapse.show();
                        this.classList.add('show');
                        this.setAttribute('aria-expanded', 'true');
                    }
                });
            });

            document.addEventListener('click', function (e) {
                if (sidebar.classList.contains('mini') && !e.target.closest('.sidebar')) {
                    document.querySelectorAll('.sidebar-dropdown-toggle.show').forEach(toggle => {
                        const targetSelector = toggle.getAttribute('data-bs-target');
                        const target = document.querySelector(targetSelector);
                        if (!target) {
                            return;
                        }
                        const collapse = bootstrap.Collapse.getInstance(target);
                        if (collapse) {
                            collapse.hide();
                            toggle.classList.remove('show');
                            toggle.setAttribute('aria-expanded', 'false');
                        }
                    });
                }
            });

            function activateNavAnimations() {
                navItems.forEach((item, index) => {
                    item.classList.remove('animate-active');
                    void item.offsetWidth;
                    item.classList.add('animate-active');
                    item.style.animationDelay = `${0.1 * (index + 1)}s`;
                });
            }

            function resetNavAnimations() {
                navItems.forEach(item => {
                    item.classList.remove('animate-active');
                    item.style.opacity = '0';
                    item.style.transform = 'translateX(-20px)';
                });
            }

            function resetLogoAnimations() {
                if (logo) {
                    logo.classList.remove('animate__zoomIn');
                    void logo.offsetWidth;
                    logo.classList.add('animate__zoomIn');
                }
                if (brandText) {
                    brandText.classList.remove('animate__fadeIn');
                    void brandText.offsetWidth;
                    brandText.classList.add('animate__fadeIn');
                }
            }

            function closeAllDropdowns() {
                document.querySelectorAll('.sidebar-dropdown-toggle.show').forEach(toggle => {
                    const targetSelector = toggle.getAttribute('data-bs-target');
                    const target = document.querySelector(targetSelector);
                    if (!target) {
                        return;
                    }
                    const collapse = bootstrap.Collapse.getInstance(target);
                    if (collapse) {
                        collapse.hide();
                    }
                    toggle.classList.remove('show');
                    toggle.setAttribute('aria-expanded', 'false');
                });
            }

            function toggleMiniSidebar() {
                sidebar.classList.toggle('mini');
                closeAllDropdowns();

                if (sidebar.classList.contains('mini')) {
                    miniToggleIcon.classList.replace('fa-chevron-left', 'fa-chevron-right');
                    miniToggleBtn.style.left = 'calc(var(--sidebar-mini-width) - 15px)';
                } else {
                    miniToggleIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
                    miniToggleBtn.style.left = 'calc(var(--sidebar-width) - 22px)';
                }
            }

            function toggleSidebar() {
                if (window.innerWidth < 992) {
                    if (!sidebar.classList.contains('mini')) {
                        sidebar.classList.toggle('show');
                    }

                    if (sidebar.classList.contains('show')) {
                        miniToggleIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
                        resetLogoAnimations();
                        activateNavAnimations();
                        miniToggleBtn.style.display = 'flex';
                        miniToggleBtn.style.left = 'calc(var(--sidebar-width) - 22px)';
                        toggleBtn.style.display = 'none';
                        overlay && overlay.classList.add('show');
                    } else {
                        toggleBtn.style.display = 'flex';
                        miniToggleBtn.style.display = 'none';
                        resetNavAnimations();
                        overlay && overlay.classList.remove('show');
                    }
                }
            }

            function closeSidebar() {
                if (window.innerWidth < 992 && !sidebar.classList.contains('mini')) {
                    sidebar.classList.remove('show');
                    toggleBtn.style.display = 'flex';
                    miniToggleBtn.style.display = 'none';
                    resetNavAnimations();
                    miniToggleIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
                    overlay && overlay.classList.remove('show');
                }
            }

            function checkWidth() {
                if (window.innerWidth < 992) {
                    sidebar.classList.remove('show', 'mini');
                    toggleBtn.style.display = 'flex';
                    miniToggleBtn.style.display = 'none';
                    resetNavAnimations();
                    miniToggleIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
                    overlay && overlay.classList.remove('show');
                } else {
                    sidebar.classList.add('show');
                    sidebar.classList.remove('mini');
                    toggleBtn.style.display = 'none';
                    miniToggleBtn.style.display = 'flex';
                    miniToggleBtn.style.left = 'calc(var(--sidebar-width) - 22px)';
                    miniToggleIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
                    activateNavAnimations();
                    overlay && overlay.classList.remove('show');
                }
            }

            checkWidth();

            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                toggleSidebar();
            });

            miniToggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (window.innerWidth < 992) {
                    if (sidebar.classList.contains('mini')) {
                        sidebar.classList.remove('mini');
                        miniToggleIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
                        miniToggleBtn.style.left = 'calc(var(--sidebar-width) - 22px)';

                        if (sidebar.classList.contains('show')) {
                            overlay && overlay.classList.add('show');
                        }
                    } else {
                        sidebar.classList.add('mini');
                        miniToggleIcon.classList.replace('fa-chevron-left', 'fa-chevron-right');
                        miniToggleBtn.style.left = 'calc(var(--sidebar-mini-width) - 15px)';
                        sidebar.classList.add('show');

                        overlay && overlay.classList.remove('show');
                    }
                } else {
                    toggleMiniSidebar();
                }
            });

            document.addEventListener('click', function (e) {
                if (window.innerWidth < 992 && sidebar.classList.contains('show') && !sidebar.classList.contains('mini') && !sidebar.contains(e.target) && e.target !== toggleBtn && !toggleBtn.contains(e.target)) {
                    closeSidebar();
                }
            });

            sidebar.addEventListener('click', function (e) { e.stopPropagation(); });

            let resizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(checkWidth, 250);
            });

            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            navLinks.forEach(link => {
                link.addEventListener('mouseover', function () {
                    const icon = this.querySelector('i:not(.sidebar-dropdown-icon)');
                    if (icon) {
                        icon.classList.add('animate__animated', 'animate__heartBeat');
                        setTimeout(() => {
                            icon.classList.remove('animate__animated', 'animate__heartBeat');
                        }, 1000);
                    }

                    if (sidebar.classList.contains('mini') && !this.classList.contains('sidebar-dropdown-toggle')) {
                        const navLinkText = this.querySelector('.nav-link-text');
                        const text = navLinkText ? navLinkText.textContent : '';
                        if (text) {
                            miniTooltip.textContent = text;
                            miniTooltip.style.opacity = '1';
                            miniTooltip.style.top = `${this.getBoundingClientRect().top + window.scrollY}px`;
                        }
                    }
                });

                link.addEventListener('mouseout', function () {
                    miniTooltip.style.opacity = '0';
                });
            });

            function setupModalInteractions() {
                const modals = document.querySelectorAll('.modal');
                modals.forEach(modal => {
                    modal.addEventListener('show.bs.modal', function () {
                        if (window.innerWidth < 992) {
                            closeSidebar();
                        }
                        toggleBtn.style.pointerEvents = 'none';
                        miniToggleBtn.style.pointerEvents = 'none';
                        miniTooltip.style.opacity = '0';
                    });

                    modal.addEventListener('shown.bs.modal', function () {
                        this.style.zIndex = '1060';
                        const backdrop = document.querySelector('.modal-backdrop');
                        if (backdrop) {
                            backdrop.style.zIndex = '1040';
                        }
                    });

                    modal.addEventListener('hide.bs.modal', function () {
                        toggleBtn.style.pointerEvents = 'auto';
                        miniToggleBtn.style.pointerEvents = 'auto';
                    });
                });
            }

            setupModalInteractions();

            const modalObserver = new MutationObserver(mutations => {
                mutations.forEach(mutation => {
                    if (mutation.addedNodes.length) {
                        setupModalInteractions();
                    }
                });
            });

            modalObserver.observe(document.body, { childList: true, subtree: true });
        });
    </script>
    @stack('scripts')
</body>
</html>
