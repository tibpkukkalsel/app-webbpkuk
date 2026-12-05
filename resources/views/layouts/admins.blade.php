<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
    @livewireStyles
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="shortcut icon" type="image/png" href="{{ asset('admins/images/logos/favicon.png') }}" />

    <link rel="stylesheet" href="{{ asset('admins/css/styles.css') }}" />

    <title>Cp Balatkop-uk Prov. Kalsel</title>
    <link rel="stylesheet" href="{{ asset('admins/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" />
    {{-- Sweetalert 2 --}}
    <link rel="stylesheet" href="{{ asset('admins/libs/sweetalert2/dist/sweetalert2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admins/libs/owl.carousel/dist/assets/owl.carousel.min.css') }}" />
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admins/libs/magnific-popup/dist/magnific-popup.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <style>
        /* WordPress Gutenberg Style for CKEditor */
        .ck-editor__editable_inline {
            min-height: 400px !important;
            padding: 1.5rem 1.75rem !important;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif !important;
            font-size: 15px !important;
            line-height: 1.75 !important;
            color: #2c3338 !important;
            background-color: #ffffff !important;
            border-bottom-left-radius: 8px !important;
            border-bottom-right-radius: 8px !important;
        }
        .ck.ck-editor__top .ck-sticky-panel .ck-toolbar,
        .ck.ck-toolbar {
            border-top-left-radius: 8px !important;
            border-top-right-radius: 8px !important;
            background: #f8f9fa !important;
            border-color: #dfe3e8 !important;
            padding: 6px 10px !important;
        }
        .ck.ck-editor__main>.ck-editor__editable {
            border-color: #dfe3e8 !important;
            box-shadow: none !important;
        }
        .ck.ck-editor__main>.ck-editor__editable.ck-focused {
            border-color: #5d87ff !important;
            box-shadow: 0 0 0 3px rgba(93, 135, 255, 0.15) !important;
        }
        .ck-content blockquote {
            border-left: 4px solid #5d87ff !important;
            padding-left: 1.25rem !important;
            margin-left: 0 !important;
            color: #5a6a85 !important;
            font-style: italic !important;
            background: #f8f9fa !important;
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
            border-radius: 0 4px 4px 0 !important;
        }
        .ck-content h1, .ck-content h2, .ck-content h3, .ck-content h4 {
            color: #111c2d;
            font-weight: 600;
            margin-top: 1.25rem;
            margin-bottom: 0.75rem;
        }
        .ck-content table {
            width: 100% !important;
            margin: 1rem 0 !important;
        }
        .ck-content table td, .ck-content table th {
            border: 1px solid #dfe3e8 !important;
            padding: 8px 12px !important;
        }
        /* Perbaikan Scroll Horizontal (Kiri-Kanan) Data Table Admin */
        .datatables,
        .datatables .card,
        .datatables .card-body {
            min-width: 0;
        }
        /* Wrapper luar Livewire yang membungkus toolbar Search/Pagination tidak ikut scroll */
        .datatables .table-responsive:not(:has(> table)):not(:has(> .dataTables_wrapper)) {
            overflow: visible !important;
        }
        /* Hanya wrapper yang membungkus <table> atau DataTables yang scroll kiri-kanan */
        .table-responsive:has(> table),
        .datatables .table-responsive:has(> table),
        .datatables .table-responsive:has(> .dataTables_wrapper) {
            display: block;
            width: 100%;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 6px;
        }
        .table-responsive:has(> table) > table,
        .table-responsive:has(> .dataTables_wrapper) table.table {
            width: 100%;
            margin-bottom: 0 !important;
        }
        .table-responsive:has(> table) > table.table-bordered:not(.table-sm),
        .table-responsive:has(> .dataTables_wrapper) table.table-bordered:not(.table-sm) {
            min-width: 1050px;
        }
        .table-responsive:has(> table) > table th,
        .table-responsive:has(> .dataTables_wrapper) table th {
            white-space: nowrap;
        }
        /* Perjelas & mudahkan klik tombol Aksi pada semua tabel admin */
        .btn-light-primary {
            background-color: #ecf2ff !important;
            color: #5d87ff !important;
            border: 1px solid #d7e4ff !important;
        }
        .btn-light-primary:hover {
            background-color: #5d87ff !important;
            color: #ffffff !important;
        }
        .table-responsive td .btn > i,
        .table-responsive td a.btn > i {
            pointer-events: none;
        }
        .table-responsive td .dropdown > button[data-bs-toggle="dropdown"] {
            min-width: 40px;
            min-height: 36px;
            border: 1px solid #d4e0f0 !important;
            background-color: #f4f7fb !important;
            color: #3b5998 !important;
            cursor: pointer;
            position: relative;
            z-index: 3;
        }
        .table-responsive td .dropdown > button[data-bs-toggle="dropdown"]:hover,
        .table-responsive td .dropdown > button[data-bs-toggle="dropdown"].show {
            background-color: #ecf2ff !important;
            border-color: #5d87ff !important;
            color: #5d87ff !important;
        }
        .table-responsive .dropdown-menu {
            z-index: 1080 !important;
        }
        /* Pin kolom Aksi/Detail di sebelah kanan agar selalu terlihat tanpa scroll mencari tombol */
        .datatables .table-responsive > table.table-bordered:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button),
        .datatables .table-responsive:has(> .dataTables_wrapper) table.table-bordered:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button) {
            border-collapse: separate;
            border-spacing: 0;
        }
        .datatables .table-responsive > table.table-bordered:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button) thead th:last-child,
        .datatables .table-responsive > table.table-bordered:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button) tbody td:last-child,
        .datatables .table-responsive > table.table-bordered:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button) tfoot th:last-child,
        .datatables .table-responsive:has(> .dataTables_wrapper) table.table-bordered:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button) thead th:last-child,
        .datatables .table-responsive:has(> .dataTables_wrapper) table.table-bordered:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button) tbody td:last-child,
        .datatables .table-responsive:has(> .dataTables_wrapper) table.table-bordered:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button) tfoot th:last-child {
            position: sticky;
            right: 0;
            z-index: 4;
            background-color: #ffffff;
            box-shadow: -4px 0 10px rgba(15, 23, 42, 0.06);
        }
        .datatables .table-responsive > table.table-striped:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button) tbody tr:nth-of-type(odd) > td:last-child,
        .datatables .table-responsive:has(> .dataTables_wrapper) table.table-striped:not(.table-sm):has(td:last-child .dropdown, td:last-child .edit, td:last-child .hapus, td:last-child button) tbody tr:nth-of-type(odd) > td:last-child {
            background-color: #eaeff4;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="preloader">
        <img src="{{ asset('admins/images/logos/pre.png') }}" alt="loader" class="lds-ripple img-fluid" />
    </div>
    <div id="main-wrapper">
        <aside class="left-sidebar with-vertical">
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="#" class="text-nowrap logo-img">
                        <img src="{{ asset('admins/images/logos/dark_logo.png') }}" class="dark-logo" alt="Logo-Dark" />
                        <img src="{{ asset('admins/images/logos/light_logo.png') }}" class="light-logo"
                            alt="Logo-light" />
                    </a>
                    <a href="javascript:void(0)"
                        class="sidebartoggler ms-auto text-decoration-none fs-5 d-block d-xl-none">
                        <i class="ti ti-x"></i>
                    </a>
                </div>

                <nav class="sidebar-nav scroll-sidebar" data-simplebar>
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Home</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}"
                                href="{{ route('dashboard') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-dashboard"></i>
                                </span>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        @hasrole('Superadmin')
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Master Data</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('identitas*') ? 'active' : '' }}"
                                href="{{ route('identitas.view') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-id-badge"></i>
                                </span>
                                <span class="hide-menu">Identitas</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('kategori*') ? 'active' : '' }}"
                                href="{{ route('kategori.view') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-category"></i>
                                </span>
                                <span class="hide-menu">Kategori</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('hashtag*') ? 'active' : '' }}"
                                href="{{ route('hashtag.view') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-hash"></i>
                                </span>
                                <span class="hide-menu">Hashtag</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow {{ request()->routeIs('seksi*', 'jabatan*', 'pegawai*') ? 'active' : '' }}"
                                href="javascript:void(0)" aria-expanded="false">
                                <span class="d-flex">
                                    <i class="ti ti-user-check"></i>
                                </span>
                                <span class="hide-menu">Data Pegawai</span>
                            </a>
                            <ul aria-expanded="false"
                                class="collapse first-level {{ request()->routeIs('seksi*', 'jabatan*', 'pegawai*') ? 'in' : '' }}">
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('seksi*') ? 'active' : '' }}"
                                        href="{{ route('seksi.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Seksi</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('jabatan*') ? 'active' : '' }}"
                                        href="{{ route('jabatan.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Jabatan</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('pegawai*') ? 'active' : '' }}"
                                        href="{{ route('pegawai.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Pegawai</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow {{ request()->routeIs('pengguna*') || request()->routeIs('log-pengguna*') || request()->routeIs('audit-aktivitas*') ? 'active' : '' }}" href="javascript:void(0)" aria-expanded="false">
                                <span class="d-flex">
                                    <i class="ti ti-users"></i>
                                </span>
                                <span class="hide-menu">Pengguna</span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                <li class="sidebar-item">
                                    <a href="{{ route('pengguna.view') }}"
                                        class="sidebar-link {{ request()->routeIs('pengguna*') ? 'active' : '' }}">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Data Pengguna</span>
                                    </a>
                                </li>
                                @hasrole('Superadmin')
                                <li class="sidebar-item">
                                    <a href="{{ route('log-pengguna.view') }}"
                                        class="sidebar-link {{ request()->routeIs('log-pengguna*') ? 'active' : '' }}">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-history"></i>
                                        </div>
                                        <span class="hide-menu">Log Pengguna</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{ route('audit-aktivitas.view') }}"
                                        class="sidebar-link {{ request()->routeIs('audit-aktivitas*') ? 'active' : '' }}">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-clipboard-check"></i>
                                        </div>
                                        <span class="hide-menu">Audit Aktivitas</span>
                                    </a>
                                </li>
                                @endhasrole
                            </ul>
                        </li>
                        @endhasrole

                        @hasrole('Superadmin')
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Master Page</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                <span class="d-flex">
                                    <i class="ti ti-home"></i>
                                </span>
                                <span class="hide-menu">Beranda</span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('hero-banner*') ? 'active' : '' }}"
                                        href="{{ route('hero-banner.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-photo"></i>
                                        </div>
                                        <span class="hide-menu">Hero Banner</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('infografis*') ? 'active' : '' }}"
                                        href="{{ route('infografis.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Info Grafis</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('mitra*') ? 'active' : '' }}"
                                        href="{{ route('mitra.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Link Terkait</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('tajuktentang*') ? 'active' : '' }}"
                                        href="{{ route('tajuktentang.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Tajuk Tentang</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('tajukcard*') ? 'active' : '' }}"
                                        href="{{ route('tajukcard.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Tajuk Card</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('kalimattajuk*') ? 'active' : '' }}"
                                        href="{{ route('kalimattajuk.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Kalimat Tajuk</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('footer*') ? 'active' : '' }}"
                                href="{{ route('footer.view') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-layout-sidebar"></i>
                                </span>
                                <span class="hide-menu">Footer</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('agenda*') ? 'active' : '' }}"
                                href="{{ route('agenda.view') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-calendar"></i>
                                </span>
                                <span class="hide-menu">Agenda</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                <span class="d-flex">
                                    <i class="ti ti-building"></i>
                                </span>
                                <span class="hide-menu">Profile</span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('sambutan*') ? 'active' : '' }}"
                                        href="{{ route('sambutan.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Sambutan</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('tentang*') ? 'active' : '' }}"
                                        href="{{ route('tentang.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Tentang</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('visimisi*') ? 'active' : '' }}"
                                        href="{{ route('visimisi.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Visi dan Misi</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('storganisasi*') ? 'active' : '' }}"
                                        href="{{ route('storganisasi.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Struktur Organisasi</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endhasrole

                        @hasanyrole('Superadmin|Admin Fasilitas|Admin Layanan Kemasan|Admin Helpdesk')
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Layanan</span>
                        </li>
                        @hasanyrole('Superadmin|Admin Fasilitas')
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow {{ request()->routeIs('fasilitas*') ? 'active' : '' }}"
                                href="javascript:void(0)" aria-expanded="false">
                                <span>
                                    <i class="ti ti-building"></i>
                                </span>
                                <span class="hide-menu">Fasilitas</span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level {{ request()->routeIs('fasilitas*') ? 'in' : '' }}">
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('fasilitas.view') ? 'active' : '' }}"
                                        href="{{ route('fasilitas.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Data Fasilitas</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('fasilitas.halaman*') ? 'active' : '' }}" href="{{ route('fasilitas.halaman.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Kelola Halaman</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('fasilitas.pemesan*') ? 'active' : '' }}" href="{{ route('fasilitas.pemesan.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Data Pemesan</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ request()->routeIs('fasilitas.riwayat*') ? 'active' : '' }}" href="{{ route('fasilitas.riwayat.view') }}" aria-expanded="false">
                                        <div class="round-16 d-flex align-items-center justify-content-center">
                                            <i class="ti ti-circle"></i>
                                        </div>
                                        <span class="hide-menu">Riwayat</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endhasanyrole
                        @hasanyrole('Superadmin|Admin Layanan Kemasan')
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('produk-umkm*') ? 'active' : '' }}"
                                href="{{ route('produk-umkm.view') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-shopping-cart"></i>
                                </span>
                                <span class="hide-menu">Produk UMKM</span>
                            </a>
                        </li>
                        @endhasanyrole
                        @hasanyrole('Superadmin|Admin Helpdesk')
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('kontak*') ? 'active' : '' }}"
                                href="{{ route('kontak.view') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-mail-opened"></i>
                                </span>
                                <span class="hide-menu">Kontak & Helpdesk</span>
                            </a>
                        </li>
                        @endhasanyrole
                        @endhasanyrole

                        @hasanyrole('Superadmin|Admin Website|Admin Layanan Kemasan')
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Page</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('berita*') ? 'active' : '' }}"
                                href="{{ route('berita.view') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-article"></i>
                                </span>
                                <span class="hide-menu">Berita</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('artikel*') ? 'active' : '' }}"
                                href="{{ route('artikel.view') }}" aria-expanded="false">
                                <span class="d-flex">
                                    <i class="ti ti-file-text"></i>
                                </span>
                                <span class="hide-menu">Artikel</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('info*') ? 'active' : '' }}"
                                href="{{ route('info.view') }}" aria-expanded="false">
                                <span class="d-flex">
                                    <i class="ti ti-bulb"></i>
                                </span>
                                <span class="hide-menu">Info dan Tips</span>
                            </a>
                        </li>
                        @endhasanyrole

                        @hasrole('Superadmin')
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Media</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ request()->routeIs('video*') ? 'active' : '' }}"
                                href="{{ route('video.view') }}" aria-expanded="false">
                                <span class="d-flex">
                                    <i class="ti ti-video"></i>
                                </span>
                                <span class="hide-menu">Video</span>
                            </a>
                        </li>
                        @endhasrole
                    </ul>
                </nav>

                <div class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
                    <div class="hstack gap-3">
                        <div class="john-title">
                            <h6 class="mb-0 fs-2 fw-semibold">Control Panel Balatkop-uk</h6>
                            <span class="fs-2">Copyright © 2026 BPKUK Kalsel</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
        <div class="page-wrapper">
            <header class="topbar">
                <div class="with-vertical">
                    <nav class="navbar navbar-expand-lg p-0">
                        <ul class="navbar-nav">
                            <li class="nav-item nav-icon-hover-bg rounded-circle ms-n2">
                                <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                                    <i class="ti ti-menu-2"></i>
                                </a>
                            </li>
                        </ul>

                        <div class="d-block d-lg-none py-4">
                            <a href="#" class="text-nowrap logo-img">
                                <img src="{{ asset('admins/images/logos/dark_logo.png') }}" class="dark-logo"
                                    alt="Logo-Dark" />
                                <img src="{{ asset('admins/images/logos/light_logo.png') }}" class="light-logo"
                                    alt="Logo-light" />
                            </a>
                        </div>
                        <a class="navbar-toggler nav-icon-hover-bg rounded-circle p-0 mx-0 border-0"
                            href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="ti ti-dots fs-7"></i>
                        </a>
                        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                            <div class="d-flex align-items-center justify-content-between">
                                <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-center">
                                    <li class="nav-item nav-icon-hover-bg rounded-circle">
                                        <a class="nav-link moon dark-layout" href="javascript:void(0)">
                                            <i class="ti ti-moon moon"></i>
                                        </a>
                                        <a class="nav-link sun light-layout" href="javascript:void(0)">
                                            <i class="ti ti-sun sun"></i>
                                        </a>
                                    </li>

                                    <!-- DYNAMIC NOTIFICATION BELL DROPDOWN (ROLE SCOPED) -->
                                    @php
                                        $authUser = auth()->user();

                                        // Role / Permission Scope Check
                                        $canSeeKontak = $authUser->hasRole('Superadmin') 
                                            || $authUser->hasRole('Admin Helpdesk') 
                                            || $authUser->hasRole('Helpdesk') 
                                            || $authUser->can('kontak.view');

                                        $canSeeFasilitas = $authUser->hasRole('Superadmin') 
                                            || $authUser->hasRole('Admin Fasilitas') 
                                            || $authUser->hasRole('Fasilitas') 
                                            || $authUser->can('fasilitas.konfig');

                                        // Fetch Unread Contact Messages if permitted
                                        $notifKontak = collect();
                                        $notifKontakCount = 0;
                                        if ($canSeeKontak) {
                                            $notifKontak = \App\Models\Kontak::whereIn('status', ['unread', 'belum'])
                                                ->latest('created_at')
                                                ->take(5)
                                                ->get();
                                            $notifKontakCount = \App\Models\Kontak::whereIn('status', ['unread', 'belum'])->count();
                                        }

                                        // Fetch Pending Facility Bookings if permitted
                                        $notifPemesan = collect();
                                        $notifPemesanCount = 0;
                                        if ($canSeeFasilitas) {
                                            $notifPemesan = \App\Models\FasilitasPemesan::whereIn('status', ['Menunggu Konfirmasi', 'Pending', '0'])
                                                ->latest('created_at')
                                                ->take(5)
                                                ->get();
                                            $notifPemesanCount = \App\Models\FasilitasPemesan::whereIn('status', ['Menunggu Konfirmasi', 'Pending', '0'])->count();
                                        }

                                        $totalNotifCount = $notifKontakCount + $notifPemesanCount;
                                    @endphp

                                    <li class="nav-item nav-icon-hover-bg rounded-circle dropdown">
                                        <a class="nav-link position-relative" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ti ti-bell-ringing fs-6"></i>
                                            @if ($totalNotifCount > 0)
                                                <div class="notification bg-danger rounded-circle"></div>
                                            @endif
                                        </a>
                                        <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up shadow-lg" style="width: 360px;" aria-labelledby="drop2">
                                            <div class="d-flex align-items-center justify-content-between py-3 px-7 border-bottom">
                                                <h5 class="mb-0 fs-4 fw-semibold">Notifikasi Baru</h5>
                                                @if ($totalNotifCount > 0)
                                                    <span class="badge text-bg-danger rounded-4 px-3 py-1 lh-sm fw-bold">{{ $totalNotifCount }} Baru</span>
                                                @else
                                                    <span class="badge text-bg-secondary rounded-4 px-3 py-1 lh-sm">0</span>
                                                @endif
                                            </div>
                                            
                                            <div class="message-body" style="max-height: 350px; overflow-y: auto;" data-simplebar>
                                                <!-- UNREAD CONTACT MESSAGES (HELPDESK) -->
                                                @if ($canSeeKontak)
                                                    @foreach ($notifKontak as $k)
                                                        <a href="{{ route('kontak.view') }}" class="py-3 px-4 d-flex align-items-center dropdown-item border-bottom">
                                                            <span class="me-3 btn btn-info rounded-circle round-40 d-flex align-items-center justify-content-center p-0 flex-shrink-0">
                                                                <i class="ti ti-mail fs-5 text-white"></i>
                                                            </span>
                                                            <div class="w-100 overflow-hidden">
                                                                <div class="d-flex align-items-center justify-content-between mb-1">
                                                                    <h6 class="mb-0 fw-semibold text-truncate fs-3" style="max-width: 180px;">{{ $k->nama }}</h6>
                                                                    <span class="fs-1 text-muted">{{ $k->created_at ? $k->created_at->diffForHumans() : '' }}</span>
                                                                </div>
                                                                <span class="fs-2 d-block text-body-secondary text-truncate">Pesan: {{ $k->subjek ?: $k->pesan }}</span>
                                                            </div>
                                                        </a>
                                                    @endforeach
                                                @endif

                                                <!-- PENDING FACILITY BOOKINGS (FASILITAS) -->
                                                @if ($canSeeFasilitas)
                                                    @foreach ($notifPemesan as $p)
                                                        <a href="{{ route('fasilitas.pemesan.view') }}" class="py-3 px-4 d-flex align-items-center dropdown-item border-bottom">
                                                            <span class="me-3 btn btn-warning rounded-circle round-40 d-flex align-items-center justify-content-center p-0 flex-shrink-0">
                                                                <i class="ti ti-calendar-event fs-5 text-white"></i>
                                                            </span>
                                                            <div class="w-100 overflow-hidden">
                                                                <div class="d-flex align-items-center justify-content-between mb-1">
                                                                    <h6 class="mb-0 fw-semibold text-truncate fs-3" style="max-width: 180px;">Booking: {{ $p->nomor_booking }}</h6>
                                                                    <span class="fs-1 text-muted">{{ $p->created_at ? $p->created_at->diffForHumans() : '' }}</span>
                                                                </div>
                                                                <span class="fs-2 d-block text-body-secondary text-truncate">{{ $p->nama_pemohon }} ({{ $p->instansi ?: 'Perorangan' }})</span>
                                                            </div>
                                                        </a>
                                                    @endforeach
                                                @endif

                                                @if ($totalNotifCount == 0)
                                                    <div class="py-5 text-center text-muted">
                                                        <i class="ti ti-bell-off fs-8 d-block mb-2 text-secondary opacity-50"></i>
                                                        <span class="fs-3">Tidak ada notifikasi baru saat ini.</span>
                                                    </div>
                                                @endif
                                            </div>

                                            @if ($canSeeKontak || $canSeeFasilitas)
                                                <div class="py-3 px-4 text-center border-top">
                                                    <div class="d-flex gap-2 justify-content-center">
                                                        @if ($canSeeKontak)
                                                            <a href="{{ route('kontak.view') }}" class="btn btn-outline-info btn-sm {{ $canSeeFasilitas ? 'w-50' : 'w-100' }} fs-2">
                                                                <i class="ti ti-mail me-1"></i> Pesan Kontak
                                                            </a>
                                                        @endif
                                                        @if ($canSeeFasilitas)
                                                            <a href="{{ route('fasilitas.pemesan.view') }}" class="btn btn-outline-warning btn-sm {{ $canSeeKontak ? 'w-50' : 'w-100' }} fs-2">
                                                                <i class="ti ti-calendar me-1"></i> Booking Sewa
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </li>

                                    <!-- USER PROFILE DROPDOWN -->
                                    @php
                                        $authUser = auth()->user();
                                        $userPegawai = $authUser?->pegawai;
                                        $userFoto = $authUser?->avatarUrl(asset('admins/images/profile/user-1.jpg'))
                                            ?? asset('admins/images/profile/user-1.jpg');
                                        $userName = $userPegawai?->nama ?? ($authUser?->name ?? 'Pengguna');
                                        $userRole = $authUser?->getRoleNames()->first() ?? 'Administrator';
                                        $userEmail = $authUser?->email ?? '-';
                                    @endphp

                                    <li class="nav-item dropdown">
                                        <a class="nav-link pe-0" href="javascript:void(0)" id="drop1"
                                            aria-expanded="false">
                                            <div class="d-flex align-items-center">
                                                <div class="user-profile-img">
                                                    <img src="{{ $userFoto }}"
                                                        class="rounded-circle object-fit-cover" width="35" height="35"
                                                        alt="User Avatar" />
                                                </div>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up"
                                            aria-labelledby="drop1">
                                            <div class="profile-dropdown position-relative" data-simplebar>
                                                <div class="py-3 px-7 pb-0">
                                                    <h5 class="mb-0 fs-5 fw-semibold">Profil Pengguna</h5>
                                                </div>
                                                <div class="d-flex align-items-center py-9 mx-7 border-bottom">
                                                    <img src="{{ $userFoto }}"
                                                        class="rounded-circle object-fit-cover" width="80" height="80"
                                                        alt="User Avatar" />
                                                    <div class="ms-3">
                                                        <h5 class="mb-1 fs-3">{{ $userName }}</h5>
                                                        @if($userPegawai && $userPegawai->nip)
                                                            <span class="d-block text-muted fs-2 mb-1">NIP. {{ $userPegawai->nip }}</span>
                                                        @endif
                                                        <span class="mb-1 d-inline-block badge bg-primary-subtle text-primary fw-semibold px-2 py-1 fs-2">{{ $userRole }}</span>
                                                        <p class="mb-0 d-flex align-items-center gap-2 text-muted fs-2">
                                                            <i class="ti ti-mail fs-4"></i> {{ $userEmail }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="d-grid py-4 px-7 pt-4">
                                                    <a href="{{ route('admin.profil.edit') }}" class="btn btn-outline-primary w-100 mb-2">
                                                        <i class="ti ti-user me-1"></i> Lihat / Edit Profil
                                                    </a>
                                                    <form method="POST" action="{{ route('logout') }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-primary w-100">
                                                            <i class="ti ti-logout me-1"></i> Keluar / Logout
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </nav>
                </div>
            </header>
            <div class="body-wrapper">
                <div class="container-fluid">
                    <x-alert />
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <div class="dark-transparent sidebartoggler"></div>
    <script src="{{ asset('admins/js/vendor.min.js') }}"></script>
    <script src="{{ asset('admins/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admins/libs/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ asset('admins/js/theme/app.init.js') }}"></script>
    <script src="{{ asset('admins/js/theme/theme.js') }}"></script>
    <script src="{{ asset('admins/js/theme/sidebarmenu.js') }}"></script>
    <script src="{{ asset('admins/js/theme/app.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
    <script src="{{ asset('admins/libs/owl.carousel/dist/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('admins/libs/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('admins/js/forms/sweet-alert.init.js') }}"></script>
    <script src="{{ asset('admins/libs/magnific-popup/dist/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('admins/js/plugins/meg.init.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    <script>
        function handleColorTheme(e) {
            document.documentElement.setAttribute("data-color-theme", e);
        }
        document.addEventListener('DOMContentLoaded', function() {

            const activeMenu = document.querySelector('.sidebar-link.active');

            if (activeMenu) {
                activeMenu.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }

        });
    </script>
    <script>
        document.addEventListener('livewire:init', () => {

            Livewire.on('swal', (event) => {

                Swal.fire({
                    icon: event.icon,
                    title: event.title,
                    text: event.text,
                    timer: 2000,
                    showConfirmButton: false
                });

            });

        });
    </script>

    <script>
        function initCKEditor() {
            const editorEl = document.querySelector('#editor');
            if (!editorEl) return;

            if (editorEl.classList.contains('ck-initialized') || (editorEl.nextElementSibling && editorEl.nextElementSibling.classList.contains('ck-editor'))) {
                return;
            }
            editorEl.classList.add('ck-initialized');

            const targetField = editorEl.getAttribute('data-field') || 'isi';

            ClassicEditor
                .create(editorEl, {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'outdent', 'indent', '|',
                            'blockQuote', 'insertTable', 'link', 'mediaEmbed', '|',
                            'undo', 'redo'
                        ],
                        shouldNotGroupWhenFull: false
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraf (Normal)', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Judul 1 (H1)', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Judul 2 (H2)', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Judul 3 (H3)', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Judul 4 (H4)', class: 'ck-heading_heading4' }
                        ]
                    },
                    placeholder: 'Mulai menulis isi deskripsi / postingan di sini...'
                })
                .then(editor => {
                    window.ckEditorInstance = editor;

                    editor.model.document.on('change:data', () => {
                        const data = editor.getData();
                        let lwComp = document.querySelector('[wire\\:id]');
                        if (lwComp) {
                            Livewire.find(lwComp.getAttribute('wire:id')).set(targetField, data);
                        }
                        if (typeof jadwalAutoSave === 'function') {
                            jadwalAutoSave();
                        }
                    });
                })
                .catch(error => {
                    console.error('CKEditor Init Error:', error);
                });
        }

        document.addEventListener('DOMContentLoaded', initCKEditor);
        document.addEventListener('livewire:initialized', initCKEditor);
        document.addEventListener('livewire:navigated', initCKEditor);

        // Pastikan menu dropdown (3 titik) di dalam .table-responsive selalu pakai Popper strategy fixed agar responsif & tidak terpotong scroll
        function applyTableDropdownFixedStrategy(root = document) {
            root.querySelectorAll('.table-responsive [data-bs-toggle="dropdown"]').forEach(function (btn) {
                if (!btn.hasAttribute('data-bs-popper-config')) {
                    btn.setAttribute('data-bs-popper-config', '{"strategy":"fixed"}');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            applyTableDropdownFixedStrategy();
        });
        document.addEventListener('livewire:navigated', function () {
            applyTableDropdownFixedStrategy();
        });
        document.addEventListener('pointerdown', function (e) {
            const toggle = e.target.closest('.table-responsive [data-bs-toggle="dropdown"]');
            if (toggle && !toggle.hasAttribute('data-bs-popper-config')) {
                toggle.setAttribute('data-bs-popper-config', '{"strategy":"fixed"}');
            }
        }, true);
        document.addEventListener('keydown', function (e) {
            const toggle = e.target && e.target.closest ? e.target.closest('.table-responsive [data-bs-toggle="dropdown"]') : null;
            if (toggle && !toggle.hasAttribute('data-bs-popper-config')) {
                toggle.setAttribute('data-bs-popper-config', '{"strategy":"fixed"}');
            }
        }, true);
    </script>

    @stack('myscript')

    @livewireScripts
</body>

</html>
