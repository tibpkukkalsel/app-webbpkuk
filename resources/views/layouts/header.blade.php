<!-- Sticky Header Navigation -->
<header class="header" id="mainHeader">
    <div class="header-container">
        <!-- Left: Logo Website (Primary on Desktop, Secondary on Mobile) -->
        <a href="/" class="brand-logo left-logo" title="Beranda">
            @php
                $logoPrimary = $identitas->firstWhere('nama', 'Logo Website Primary') ?? $identitas->firstWhere('nama', 'Logo Pemprov') ?? $identitas->firstWhere('nama', 'Logo Website');
                $logoSecondary = $identitas->firstWhere('nama', 'Logo Website Secondary') ?? $identitas->firstWhere('nama', 'Logo Secondary');
            @endphp
            @if ($logoPrimary && $logoPrimary->keterangan)
                <img src="{{ asset('storage/header/' . $logoPrimary->keterangan) }}"
                    class="kalsel-emblem-svg logo-primary {{ empty($logoSecondary?->keterangan) ? 'logo-standalone' : '' }}"
                    alt="Logo Website Primary">
            @endif
            @if ($logoSecondary && $logoSecondary->keterangan)
                <img src="{{ asset('storage/header/' . $logoSecondary->keterangan) }}"
                    class="kalsel-emblem-svg logo-secondary"
                    alt="Logo Website Secondary">
            @endif
        </a>

        <!-- Middle Nav Links -->
        <nav class="nav-menu">
            <ul class="nav-list">
                <li class="nav-item {{ request()->is('/') ? 'active' : '' }}"><a href="/"
                        class="nav-link">BERANDA</a></li>
                <li class="nav-item dropdown {{ request()->is('profil*') ? 'active' : '' }}">
                    <a href="#" class="nav-link">PROFIL <i class="fa-solid font-chevron fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/profil/sambutan') }}">Sambutan</a></li>
                        <li><a href="{{ url('/profil/tentang') }}">Tentang</a></li>
                        <li><a href="{{ url('/profil/visimisi') }}">Visi & Misi</a></li>
                        <li><a href="{{ url('/profil/struktur-organisasi') }}">Struktur Organisasi</a></li>
                        <li><a href="{{ url('/profil/pegawai') }}">Data Pegawai</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown {{ request()->is('layanan*') ? 'active' : '' }}">
                    <a href="#" class="nav-link">LAYANAN <i class="fa-solid font-chevron fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="https://pusatlayanankemasankalsel.com/" target="_BLANK">Layanan Kemasan</a></li>
                        <li><a href="{{ url('/layanan/identifikasi-kebutuhan-diklat') }}">Identifikasi Kebutuhan
                                Pelatihan</a></li>
                        <li><a href="{{ url('/layanan/sertifikat-elektronik') }}">Sertifikat Elektronik</a></li>
                        <li><a href="{{ url('/layanan/survei-kepuasan-diklat') }}">Survei Kepuasan Diklat</a></li>
                        <li><a href="{{ url('/layanan/pemanfaatan-fasilitas') }}">Sewa Fasilitas</a></li>
                    </ul>
                </li>
                <li class="nav-item {{ request()->is('agenda*') ? 'active' : '' }}"><a href="{{ url('/agenda') }}"
                        class="nav-link">AGENDA</a></li>
                <li class="nav-item dropdown {{ request()->is('informasi*') ? 'active' : '' }}">
                    <a href="#" class="nav-link">INFORMASI <i
                            class="fa-solid font-chevron fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/informasi') }}">Semua Informasi</a></li>
                        <li><a href="{{ url('/informasi?jenis=berita') }}">Berita</a></li>
                        <li><a href="{{ url('/informasi?jenis=artikel') }}">Artikel</a></li>
                        <li><a href="{{ url('/informasi?jenis=tips') }}">Info dan Tips</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown {{ request()->is('galeri*') ? 'active' : '' }}">
                    <a href="{{ url('/galeri/foto') }}" class="nav-link">GALERI <i
                            class="fa-solid font-chevron fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/galeri/foto') }}">Foto</a></li>
                        <li><a href="{{ url('/galeri/video') }}">Video</a></li>
                    </ul>
                </li>
                <li class="nav-item {{ request()->is('kontak*') ? 'active' : '' }}"><a href="{{ url('/kontak') }}"
                        class="nav-link">KONTAK</a></li>
            </ul>
        </nav>

        <!-- Center: BERANDA Home Button (Mobile Only) -->
        <div class="header-home-wrap">
            <div class="header-logo-divider"></div>
            <a href="{{ url('/') }}" class="header-home-btn" title="Beranda">
                <i class="fa-solid fa-house"></i>
                <span>BERANDA</span>
            </a>
        </div>
    </div>
</header>

<!-- Mobile Bottom Navigation Bar (BCA Style Mobile Nav) -->
<div class="mobile-bottom-nav">
    <div class="mobile-nav-container">
        <!-- Item 1: Profil -->
        <button class="mobile-nav-item {{ request()->is('profil*') ? 'active' : '' }}" data-sheet="sheet-profil"
            type="button">
            <div class="mobile-nav-icon">
                <i class="fa-regular fa-building"></i>
            </div>
            <span class="mobile-nav-label">Profil</span>
        </button>

        <!-- Item 2: Layanan -->
        <button class="mobile-nav-item {{ request()->is('layanan*') ? 'active' : '' }}" data-sheet="sheet-layanan"
            type="button">
            <div class="mobile-nav-icon">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <span class="mobile-nav-label">Layanan</span>
        </button>

        <!-- Item 3: Agenda -->
        <a href="{{ url('/agenda') }}" class="mobile-nav-item {{ request()->is('agenda*') ? 'active' : '' }}">
            <div class="mobile-nav-icon">
                <i class="fa-regular fa-calendar-days"></i>
            </div>
            <span class="mobile-nav-label">Agenda</span>
        </a>

        <!-- Item 4: Informasi -->
        <button class="mobile-nav-item {{ request()->is('informasi*') ? 'active' : '' }}" data-sheet="sheet-informasi"
            type="button">
            <div class="mobile-nav-icon">
                <i class="fa-regular fa-newspaper"></i>
            </div>
            <span class="mobile-nav-label">Informasi</span>
        </button>

        <!-- Item 5: Galeri -->
        <button class="mobile-nav-item {{ request()->is('galeri*') ? 'active' : '' }}" data-sheet="sheet-galeri"
            type="button">
            <div class="mobile-nav-icon">
                <i class="fa-solid fa-photo-film"></i>
            </div>
            <span class="mobile-nav-label">Galeri</span>
        </button>

        <!-- Item 6: Kontak -->
        <a href="{{ url('/kontak') }}" class="mobile-nav-item {{ request()->is('kontak*') ? 'active' : '' }}">
            <div class="mobile-nav-icon">
                <i class="fa-solid fa-headset"></i>
            </div>
            <span class="mobile-nav-label">Kontak</span>
        </a>
    </div>
</div>

<!-- Mobile Sub-Menu Bottom Sheets & Backdrop -->
<div class="mobile-sheet-backdrop" id="mobileSheetBackdrop"></div>

<!-- Sheet: Profil -->
<div class="mobile-bottom-sheet" id="sheet-profil">
    <div class="sheet-header">
        <div class="sheet-title">
            <i class="fa-regular fa-building"></i>
            <span>Menu Profil</span>
        </div>
        <button class="sheet-close-btn" type="button"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <ul class="sheet-menu-list">
        <li><a href="{{ url('/profil/sambutan') }}" class="{{ request()->is('profil/sambutan*') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Sambutan</a></li>
        <li><a href="{{ url('/profil/tentang') }}" class="{{ request()->is('profil/tentang*') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Tentang</a></li>
        <li><a href="{{ url('/profil/visimisi') }}"
                class="{{ request()->is('profil/visimisi') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Visi & Misi</a></li>
        <li><a href="{{ url('/profil/struktur-organisasi') }}"
                class="{{ request()->is('profil/struktur-organisasi') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Struktur
                Organisasi</a></li>
        <li><a href="{{ url('/profil/pegawai') }}" class="{{ request()->is('profil/pegawai') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Data Pegawai</a></li>
    </ul>
</div>

<!-- Sheet: Layanan -->
<div class="mobile-bottom-sheet" id="sheet-layanan">
    <div class="sheet-header">
        <div class="sheet-title">
            <i class="fa-solid fa-list-check"></i>
            <span>Menu Layanan</span>
        </div>
        <button class="sheet-close-btn" type="button"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <ul class="sheet-menu-list">
        <li><a href="https://pusatlayanankemasankalsel.com/" target="_blank"><i
                    class="fa-solid fa-chevron-right"></i> Layanan Kemasan</a></li>
        <li><a href="{{ url('/layanan/identifikasi-kebutuhan-diklat') }}"
                class="{{ request()->is('layanan/identifikasi-kebutuhan-diklat*') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Identifikasi Kebutuhan Pelatihan</a></li>
        <li><a href="{{ url('/layanan/sertifikat-elektronik') }}"
                class="{{ request()->is('layanan/sertifikat-elektronik*') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Sertifikat Elektronik</a></li>
        <li><a href="{{ url('/layanan/survei-kepuasan-diklat') }}"
                class="{{ request()->is('layanan/survei-kepuasan-diklat*') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Survei Kepuasan Diklat</a></li>
        <li><a href="{{ url('/layanan/pemanfaatan-fasilitas') }}"
                class="{{ request()->is('layanan/pemanfaatan-fasilitas*') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Sewa Fasilitas</a></li>
    </ul>
</div>

<!-- Sheet: Informasi / Berita -->
<div class="mobile-bottom-sheet" id="sheet-informasi">
    <div class="sheet-header">
        <div class="sheet-title">
            <i class="fa-solid fa-newspaper"></i>
            <span>Menu Berita & Informasi</span>
        </div>
        <button class="sheet-close-btn" type="button"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <ul class="sheet-menu-list">
        <li><a href="{{ url('/informasi') }}"
                class="{{ request()->is('informasi') && !request()->has('jenis') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Semua Informasi</a></li>
        <li><a href="{{ url('/informasi?jenis=berita') }}"
                class="{{ strtolower(request('jenis') ?? '') === 'berita' ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Berita</a></li>
        <li><a href="{{ url('/informasi?jenis=artikel') }}"
                class="{{ strtolower(request('jenis') ?? '') === 'artikel' ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Artikel</a></li>
        <li><a href="{{ url('/informasi?jenis=tips') }}"
                class="{{ in_array(strtolower(request('jenis') ?? ''), ['tips', 'info']) ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Info dan Tips</a></li>
    </ul>
</div>

<!-- Sheet: Galeri -->
<div class="mobile-bottom-sheet" id="sheet-galeri">
    <div class="sheet-header">
        <div class="sheet-title">
            <i class="fa-solid fa-photo-film"></i>
            <span>Menu Galeri</span>
        </div>
        <button class="sheet-close-btn" type="button"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <ul class="sheet-menu-list">
        <li><a href="{{ url('/galeri/foto') }}" class="{{ request()->is('galeri/foto*') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Foto</a></li>
        <li><a href="{{ url('/galeri/video') }}" class="{{ request()->is('galeri/video*') ? 'active' : '' }}"><i
                    class="fa-solid fa-chevron-right"></i> Video</a></li>
    </ul>
</div>
