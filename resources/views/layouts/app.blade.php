<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ment-ory - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@800&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap');

        body { 
            background-color: #f0f2f5; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }

        .table tbody td {
            font-size: 13px;
            line-height: 1.25;
        }

        .tabel-barang {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .tabel-barang thead th {
            padding: .4rem .3rem;
            font-size: .85rem;
            font-weight: 700;
            text-align: left;
            vertical-align: middle;
            background: transparent !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .tabel-barang tbody td {
            padding: .4rem .3rem;
            font-size: .8rem;
            line-height: 1.25;
            text-align: left;
            vertical-align: middle;
        }

        .tabel-barang .kolom-nama {
            text-align: left;
        }

        .tabel-barang .kolom-customer {
            overflow-wrap: anywhere;
            word-break: normal;
        }

        .tabel-barang .kolom-wo,
        .tabel-barang .kolom-jumlah,
        .tabel-barang .kolom-status {
            text-align: center;
        }

        .tabel-barang .kolom-jumlah {
            padding-right: 2rem;
        }

        .tabel-barang .kolom-wo,
        .tabel-barang .kolom-barcode,
        .tabel-barang .kolom-tanggal {
            white-space: nowrap;
        }

        .tabel-barang tbody .kolom-keterangan,
        .tabel-barang tbody .kolom-customer {
            font-size: .75rem;
            text-align: left;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: normal;
        }

        .tabel-barang tbody tr > td:first-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        .tabel-barang tbody tr > td:last-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .tabel-barang .kolom-aksi {
            text-align: left;
        }

        .tabel-barang col.kolom-nama {
            width: 16%;
        }

        .tabel-barang col.kolom-customer {
            width: 9%;
        }

        .tabel-barang col.kolom-wo {
            width: 11%;
        }

        .tabel-barang col.kolom-barcode {
            width: 14%;
        }

        .tabel-barang col.kolom-jumlah {
            width: 10%;
        }

        .tabel-barang col.kolom-keterangan {
            width: 12%;
        }

        .tabel-barang col.kolom-tanggal {
            width: 10%;
        }

        .tabel-barang col.kolom-status {
            width: 18%;
        }

        .tabel-barang tbody tr.bg-white > td {
            background-color: #fff;
        }

        .tabel-barang--aksi col.kolom-nama {
            width: 16%;
        }

        .tabel-barang--aksi col.kolom-customer {
            width: 9%;
        }

        .tabel-barang--aksi col.kolom-wo {
            width: 11%;
        }

        .tabel-barang--aksi col.kolom-barcode {
            width: 14%;
        }

        .tabel-barang--aksi col.kolom-jumlah {
            width: 10%;
        }

        .tabel-barang--aksi col.kolom-keterangan {
            width: 12%;
        }

        .tabel-barang--aksi col.kolom-tanggal {
            width: 10%;
        }

        .tabel-barang--aksi col.kolom-status,
        .tabel-barang--aksi col.kolom-deleter {
            width: 9%;
        }

        .tabel-barang--aksi col.kolom-aksi {
            width: 9%;
        }

        @media (max-width: 1199.98px) {
            .tabel-barang {
                min-width: 1000px;
            }
        }
        
        /* Area Kolom Sidebar Menyatu dengan Warna Abu-abu Body */
        .sidebar-wrapper {
            background-color: #f0f2f5;
            min-height: 100vh;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        /* Brand Ment-ory di Area Abu-abu */
        .sidebar-brand-title { 
            font-family: 'Playfair Display', serif;
            color: #1e3a8a; 
            font-weight: 800; 
            font-size: 32px; 
            padding: 35px 20px 25px 25px; 
            margin: 0;
            letter-spacing: -0.5px;
            background-color: #f0f2f5;
        }

        /* Kontainer Biru Sidebar dengan Lengkungan Atas */
        .sidebar-blue-box { 
            background-color: #557cb8; 
            flex-grow: 1;
            border-top-right-radius: 65px;
            padding-top: 40px;
            padding-bottom: 30px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Menu Navigasi */
        .sidebar-menu a { 
            color: rgba(255, 255, 255, 0.85); 
            text-decoration: none; 
            padding: 16px 35px; 
            display: block; 
            font-weight: 600; 
            font-size: 16px; 
            transition: all 0.2s ease-in-out;
        }

        .sidebar-menu a:hover {
            color: #ffffff;
            padding-left: 40px;
        }

        .sidebar-menu a.active { 
            color: #ffffff; 
            font-weight: 700;
            background-color: rgba(255, 255, 255, 0.12);
        }

        /* Tombol Trash Bin Bulat Melayang di Bawah */
        .trash-bin-btn { 
            width: 48px; 
            height: 48px; 
            background-color: rgba(255, 255, 255, 0.25); 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            font-size: 20px; 
            text-decoration: none; 
            margin-left: 35px;
            margin-bottom: 10px;
            transition: all 0.2s;
        }

        .trash-bin-btn:hover { 
            background-color: #ffffff; 
            color: #557cb8; 
            transform: scale(1.05);
        }

        /* Banner Header Biru Utama */
        .main-banner { 
            background-color: #557cb8; 
            border-radius: 20px; 
            padding: 20px 30px; 
            color: white; 
            margin-bottom: 25px; 
        }

        .user-profile-btn { 
            background-color: rgba(255, 255, 255, 0.25); 
            color: white; 
            padding: 6px 18px; 
            border-radius: 20px; 
            font-weight: 600; 
            font-size: 13px; 
            display: inline-flex; 
            align-items: center; 
            gap: 8px; 
            text-decoration: none;
            transition: all 0.2s;
        }

        .user-profile-btn:hover { 
            background-color: white; 
            color: #2b4c7e; 
        }

        /* Card Container Umum */
        .content-card { 
            background-color: white; 
            border-radius: 20px; 
            padding: 30px; 
        }

        .auto-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1080;
            min-width: 280px;
            max-width: 420px;
            border-radius: 16px;
            padding: 14px 18px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
            animation: slideInToast 0.25s ease-out;
        }

        @keyframes slideInToast {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .mobile-app-bar,
        .mobile-nav-backdrop {
            display: none;
        }

        @media (max-width: 991.98px) {
            body {
                overflow-x: hidden;
            }

            .app-content {
                flex: 0 0 100%;
                max-width: 100%;
                min-width: 0;
                padding: 1rem !important;
            }

            .mobile-app-bar {
                display: flex;
                align-items: center;
                gap: .75rem;
                margin-bottom: 1rem;
                padding: .6rem .75rem;
                border-radius: 1rem;
                background-color: #557cb8;
                color: #fff;
            }

            .mobile-app-bar-title {
                margin: 0;
                font-weight: 700;
                font-size: 1.1rem;
            }

            .mobile-nav-toggle {
                display: inline-flex;
                flex: 0 0 44px;
                width: 44px;
                height: 44px;
                align-items: center;
                justify-content: center;
                border: 1px solid rgba(255, 255, 255, .45);
                border-radius: .75rem;
                background: rgba(255, 255, 255, .18);
                color: #fff;
                font-size: 1.35rem;
            }

            .sidebar-wrapper {
                position: fixed;
                z-index: 1090;
                inset: 0 auto 0 0;
                display: flex;
                width: min(82vw, 18rem);
                min-height: 100vh;
                overflow-y: auto;
                box-shadow: 0 0 2rem rgba(0, 0, 0, .2);
                transform: translateX(-105%);
                visibility: hidden;
                transition: transform .22s ease, visibility .22s ease;
            }

            .sidebar-wrapper.is-open {
                transform: translateX(0);
                visibility: visible;
            }

            .sidebar-wrapper .sidebar-brand-title {
                flex: 0 0 auto;
            }

            .sidebar-wrapper .sidebar-blue-box {
                min-height: 0;
            }

            .mobile-nav-backdrop {
                position: fixed;
                z-index: 1085;
                inset: 0;
                width: 100%;
                height: 100%;
                border: 0;
                background: rgba(0, 0, 0, .48);
            }

            .mobile-nav-backdrop.is-visible {
                display: block;
            }

            body.mobile-nav-open {
                overflow: hidden;
            }

            .main-banner {
                flex-wrap: wrap;
                gap: .75rem;
                align-items: center !important;
            }

            .main-banner > h2 {
                max-width: 100%;
                font-size: 1.4rem;
                overflow-wrap: anywhere;
            }

            .main-banner > a,
            .main-banner > div {
                max-width: 100%;
            }

            .user-profile-btn,
            .main-banner > a.btn {
                max-width: 100%;
                white-space: normal;
            }

            .content-card {
                padding: 1rem;
            }

            .modal-content {
                max-height: calc(100dvh - 1rem);
                overflow-y: auto;
            }

            .form-control,
            .form-select,
            .btn {
                min-height: 44px;
            }

            .form-control,
            .form-select {
                font-size: 16px;
            }

            .inventory-card-table {
                max-width: 100%;
                overflow: visible;
            }

            .inventory-card-table .tabel-barang {
                display: block;
                width: 100%;
                min-width: 0;
                max-width: none;
                table-layout: auto;
                border-spacing: 0;
            }

            .inventory-card-table .tabel-barang colgroup {
                display: none;
            }

            .inventory-card-table .tabel-barang thead {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }

            .inventory-card-table .tabel-barang tbody {
                display: block;
                width: 100%;
                min-width: 0;
                max-width: none;
            }

            .inventory-card-table .tabel-barang tbody tr {
                display: block;
                width: 100%;
                min-width: 0;
                max-width: none;
                box-sizing: border-box;
            }

            .inventory-card-table .tabel-barang tbody tr:not([data-empty-row]) {
                margin-bottom: .75rem;
                padding: .5rem .75rem;
                border-radius: .75rem;
                background: #fff;
                box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075);
            }

            .inventory-card-table .tabel-barang tbody tr > th,
            .inventory-card-table .tabel-barang tbody tr > td {
                display: grid;
                grid-template-columns: minmax(88px, 36%) minmax(0, 1fr);
                gap: .5rem;
                width: auto;
                min-width: 0;
                max-width: none;
                padding: .55rem .25rem;
                border: 0;
                background: transparent !important;
                box-shadow: none !important;
                text-align: left !important;
                vertical-align: top;
                white-space: normal !important;
                word-break: normal;
                overflow-wrap: break-word;
            }

            .inventory-card-table .tabel-barang tbody tr > td::before {
                content: attr(data-label);
                min-width: 0;
                color: #6c757d;
                font-weight: 600;
                text-align: left;
            }

            .inventory-card-table .tabel-barang tbody tr > .kolom-nama {
                display: inline-block;
                width: 62%;
                max-width: none;
                padding-block: .75rem;
                font-size: 1rem;
                font-weight: 700;
                vertical-align: top;
            }

            .inventory-card-table .tabel-barang tbody tr.inventory-trash-row > .kolom-nama {
                width: 100%;
            }

            .inventory-card-table .tabel-barang tbody tr > .kolom-nama::before,
            .inventory-card-table .tabel-barang tbody tr > .kolom-status::before,
            .inventory-card-table .tabel-barang tbody tr > .kolom-aksi::before {
                content: none;
            }

            .inventory-card-table .tabel-barang tbody tr > .kolom-status {
                display: inline-flex;
                width: 36%;
                max-width: none;
                justify-content: flex-end;
                align-items: center;
                padding-block: .75rem;
                text-align: right !important;
                vertical-align: top;
            }

            .inventory-card-table .tabel-barang tbody tr > .kolom-status .badge {
                max-width: 100%;
                white-space: normal;
            }

            .inventory-card-table .tabel-barang tbody tr > td:not(.kolom-nama):not(.kolom-status):not(.kolom-aksi) {
                grid-template-columns: minmax(88px, 36%) minmax(0, 1fr);
            }

            .inventory-card-table .tabel-barang tbody tr > .kolom-wo,
            .inventory-card-table .tabel-barang tbody tr > .kolom-tanggal {
                white-space: nowrap !important;
            }

            .inventory-card-table .tabel-barang tbody tr > .kolom-deleter > div,
            .inventory-card-table .tabel-barang tbody tr > .kolom-deleter > small {
                grid-column: 2;
            }

            .inventory-card-table .tabel-barang tbody tr > .kolom-aksi {
                display: flex;
                width: 100%;
                max-width: none;
                justify-content: flex-end;
                padding-block: .5rem;
            }

            .inventory-card-table .tabel-barang tbody tr > .kolom-aksi form {
                margin: 0;
            }

            .inventory-card-table .tabel-barang tbody tr > .kolom-aksi .btn {
                min-width: 44px;
                min-height: 44px;
            }

            .inventory-card-table .tabel-barang tbody tr > td[colspan] {
                display: block;
                width: 100%;
                max-width: none;
                text-align: center !important;
            }

            .inventory-card-table .tabel-barang tbody tr > td[colspan]::before {
                content: none;
            }

            .detail-audit-row strong {
                word-break: normal;
                overflow-wrap: break-word;
            }
        }

        @media (max-width: 767.98px) {
            .main-banner {
                padding: 1rem !important;
                border-radius: 1rem !important;
            }

            .main-banner > h2 {
                font-size: 1.25rem;
            }

            .modal-dialog {
                width: calc(100% - 1rem);
                max-width: none;
                margin: .5rem auto;
            }

            .dashboard-prayer-card > [class*="col-"] {
                width: 100%;
            }

            .dashboard-prayer-card > .border-end {
                border-right: 0 !important;
                border-bottom: 1px solid #dee2e6 !important;
            }

            .dashboard-statistics > [class*="col-"] {
                width: 50%;
            }

            .dashboard-search-row {
                align-items: stretch !important;
            }

            .dashboard-search-group {
                width: 100%;
                flex-direction: column;
                align-items: stretch !important;
            }

            .dashboard-search-group h5 {
                margin-bottom: .25rem !important;
            }

            .dashboard-search-form,
            .dashboard-search-form input {
                width: 100% !important;
                max-width: none !important;
            }

            .dashboard-search-all {
                align-self: flex-end;
            }

            .inventory-toolbar {
                align-items: stretch !important;
            }

            .inventory-search {
                width: 100%;
                max-width: none !important;
            }

            .inventory-filter-actions {
                display: grid !important;
                width: 100%;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .5rem !important;
            }

            .inventory-filter-actions > a {
                display: flex;
                align-items: center;
                justify-content: center;
                padding-inline: .5rem !important;
            }

            .inventory-filter-actions > button {
                grid-column: 1 / -1;
            }

            .report-filters {
                align-items: stretch !important;
            }

            .report-status-filters {
                display: grid !important;
                width: 100%;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .5rem !important;
            }

            .report-status-filters > a {
                display: flex;
                align-items: center;
                justify-content: center;
                padding-inline: .5rem !important;
            }

            .report-date-filters {
                display: grid !important;
                width: 100%;
                grid-template-columns: minmax(0, 1fr) 44px;
                gap: .5rem !important;
            }

            .report-date-filters > input:first-child {
                grid-column: 1 / -1;
                grid-row: 1;
                width: 100% !important;
                min-width: 0;
                padding-inline: .5rem !important;
            }

            .report-date-filters > input:last-of-type {
                grid-column: 1;
                grid-row: 3;
                width: 100% !important;
                min-width: 0;
                padding-inline: .5rem !important;
            }

            .report-date-filters > span {
                display: block;
                grid-column: 1 / -1;
                grid-row: 2;
                text-align: center;
            }

            .report-date-filters > button {
                width: 44px !important;
                height: 44px !important;
                padding: 0 !important;
                grid-column: 2;
                grid-row: 3;
            }

            .report-chart-content {
                flex-wrap: wrap;
                justify-content: center !important;
                gap: 1.5rem;
                padding-inline: 0 !important;
            }

            .detail-action-row {
                flex-wrap: wrap;
                gap: .75rem;
            }

            .detail-action-buttons {
                width: 100%;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .detail-audit-row {
                align-items: flex-start !important;
                gap: .5rem;
            }

            .detail-audit-row strong {
                max-width: 55%;
                text-align: right;
                word-break: normal;
                overflow-wrap: break-word;
            }

            .qc-event-card .d-flex {
                flex-wrap: wrap;
            }

            .qc-event-card .qc-event-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .profile-info-header {
                align-items: flex-start !important;
                flex-wrap: wrap;
                gap: .75rem;
            }

            .profile-info-header button {
                min-height: 44px;
            }

            .admin-links {
                flex-wrap: wrap;
            }

            .admin-links > a {
                flex: 1 1 9rem;
                text-align: center;
            }

            .auth-card {
                padding: 1.5rem !important;
            }
        }

        @media (max-width: 575.98px) {
            .app-content {
                padding: .75rem !important;
            }

            .main-banner > h2 {
                font-size: 1.15rem;
            }

            .main-banner > a.btn {
                width: 100%;
                justify-content: center;
            }

            .dashboard-statistics > [class*="col-"] {
                width: 50%;
            }

            .dashboard-statistics .fs-1 {
                font-size: 2rem !important;
            }

            .dashboard-prayer-card > [class*="col-"] {
                padding: 1rem !important;
            }

            .inventory-filter-actions > a,
            .report-status-filters > a {
                font-size: .8rem;
            }

            .tabel-barang tbody tr > td {
                grid-template-columns: minmax(5.5rem, 38%) minmax(0, 1fr);
                gap: .35rem;
                font-size: .8rem;
            }

            .content-card,
            .rounded-4.bg-white.shadow-sm.border-0 {
                max-width: 100%;
            }

            .detail-audit-row {
                flex-direction: column;
            }

            .detail-audit-row strong {
                max-width: 100%;
                text-align: left;
            }

            .detail-action-buttons > form,
            .detail-action-buttons > button {
                flex: 1 1 auto;
            }

            .detail-action-buttons > form .btn,
            .detail-action-buttons > button {
                width: 100%;
                padding-inline: .75rem !important;
            }

            .auth-card {
                padding: 1.25rem !important;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation Wrapper -->
        <div class="col-md-2 sidebar-wrapper" id="app-sidebar">
            <!-- Title Ment-ory Atas dengan Background Abu-abu Menyatu -->
            <h1 class="sidebar-brand-title">Ment-ory</h1>

            <!-- Kontainer Biru Melengkung -->
            <div class="sidebar-blue-box">
                <div class="sidebar-menu">
                    <a href="{{ route('inventory.index') }}" class="{{ request()->routeIs('inventory.index') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('inventory.data') }}" class="{{ request()->routeIs('inventory.data') ? 'active' : '' }}">Data Inventaris</a>
                    <a href="{{ route('inventory.laporan') }}" class="{{ request()->routeIs('inventory.laporan') ? 'active' : '' }}">Laporan</a>
                    <a href="{{ route('inventory.jadwal') }}" class="{{ request()->routeIs('inventory.jadwal') ? 'active' : '' }}">Jadwal & Acara</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Panel Admin</a>
                    @endif
                </div>

                <!-- Tombol Trash Bin Bulat Di Bawah -->
                <div>
                    <a href="{{ route('inventory.trash') }}" class="trash-bin-btn" title="Riwayat Dihapus">
                        <i class="bi bi-trash3-fill"></i>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="px-4 mt-3">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light w-100">Keluar</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-md-10 p-4 app-content">
            <div class="mobile-app-bar">
                <button type="button" class="mobile-nav-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="app-sidebar">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
                <p class="mobile-app-bar-title">Ment-ory</p>
            </div>
            @if (session('success'))
                <div class="auto-toast alert-success fade show" role="alert" style="background-color: #dcfce7; color: #166534; border-left: 5px solid #16a34a;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span class="fw-semibold">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="auto-toast alert-danger fade show" role="alert" style="background-color: #fee2e2; color: #991b1b; border-left: 5px solid #dc2626;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span class="fw-semibold">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
<button type="button" class="mobile-nav-backdrop" aria-label="Tutup menu navigasi"></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.querySelector('.sidebar-wrapper');
        const toggle = document.querySelector('.mobile-nav-toggle');
        const backdrop = document.querySelector('.mobile-nav-backdrop');

        function setNavigationOpen(isOpen) {
            sidebar.classList.toggle('is-open', isOpen);
            backdrop.classList.toggle('is-visible', isOpen);
            document.body.classList.toggle('mobile-nav-open', isOpen);
            toggle.setAttribute('aria-expanded', String(isOpen));
        }

        toggle.addEventListener('click', function () {
            setNavigationOpen(!sidebar.classList.contains('is-open'));
        });
        backdrop.addEventListener('click', function () {
            setNavigationOpen(false);
        });
        sidebar.querySelectorAll('.sidebar-menu a, .trash-bin-btn, form button').forEach(function (item) {
            item.addEventListener('click', function () {
                setNavigationOpen(false);
            });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setNavigationOpen(false);
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.auto-toast').forEach(function (toast) {
            setTimeout(function () {
                toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-8px)';
                setTimeout(function () {
                    toast.remove();
                }, 300);
            }, 2200);
        });
    });
</script>
</body>
</html>