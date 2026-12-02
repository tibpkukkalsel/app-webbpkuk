@extends('layouts.websites')

@section('title', 'Data Pegawai')

@section('content')

    <!-- PAGE BANNER / BREADCRUMB HEADER (IDENTICAL TO TENTANG PAGE) -->
    <div class="profile-page-banner"
        style="background-image: url('{{ asset('storage/profileweb/' . $tentang->firstWhere('status', 'file')?->keterangan) }}');">
        <div class="profile-banner-overlay"></div>
        <div class="profile-banner-container">
            <div class="profile-breadcrumb">
                <a href="{{ url('/') }}">BERANDA</a>
                <span class="separator">/</span>
                <span class="current">PEGAWAI</span>
            </div>
            <h1 class="profile-banner-title">Data Pegawai</h1>
        </div>
    </div>

    <!-- MAIN CONTENT SECTION -->
    <section class="pegawai-page-section">
        <div class="container-websites">

            <!-- FILTER SEKSI (WORDPRESS STYLE CATEGORY NAVIGATION) -->
            <div class="wp-filter-container">
                <div class="wp-filter-header">
                    <div class="wp-filter-title-group">
                        <span class="wp-filter-label">
                            Pilih Seksi / Subbagian:
                        </span>
                        @if ($selectedSeksi)
                            <span class="wp-filter-current-tag">
                                {{ $selectedSeksi->seksi }}
                                <a href="{{ url('/profil/pegawai') }}" class="wp-filter-clear" title="Tampilkan Semua">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Desktop / Tablet Navigation Tabs (WordPress Style) -->
                <div class="wp-filter-tabs">
                    <a href="{{ url('/profil/pegawai') }}"
                        class="wp-filter-item {{ !$selectedSeksi ? 'active' : '' }}">
                        Semua Seksi
                    </a>
                    @foreach ($seksiList as $s)
                        <a href="{{ url('/profil/pegawai?seksi=' . ($s->slug ?? $s->id_seksi)) }}"
                            class="wp-filter-item {{ ($selectedSeksi && $selectedSeksi->id_seksi == $s->id_seksi) ? 'active' : '' }}">
                            {{ $s->seksi }}
                        </a>
                    @endforeach
                </div>

                <!-- Mobile Dropdown (WordPress wp-dropdown-categories Style) -->
                <div class="wp-filter-mobile">
                    <div class="wp-select-wrapper">
                        <select class="wp-filter-select" onchange="if(this.value){ window.location.href = this.value; }">
                            <option value="{{ url('/profil/pegawai') }}" {{ !$selectedSeksi ? 'selected' : '' }}>
                                -- Semua Seksi / Subbagian --
                            </option>
                            @foreach ($seksiList as $s)
                                <option value="{{ url('/profil/pegawai?seksi=' . ($s->slug ?? $s->id_seksi)) }}"
                                    {{ ($selectedSeksi && $selectedSeksi->id_seksi == $s->id_seksi) ? 'selected' : '' }}>
                                    {{ $s->seksi }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down wp-select-arrow"></i>
                    </div>
                </div>
            </div>

            <!-- PEGAWAI CARDS GRID (MATCHING REFERENCE SCREENSHOT) -->
            @if (count($pegawaiList) > 0)
                <div class="pegawai-grid-wrapper">
                    @foreach ($pegawaiList as $p)
                        <div class="pegawai-card-item">
                            <!-- Card Frame Overlay -->
                            <div class="pegawai-card-frame">
                                <!-- Top Header Overlay -->
                                <div class="pegawai-card-header-overlay">
                                    @if ($logoleft = ($identitas->firstWhere('nama', 'Logo Website Primary') ?? $identitas->firstWhere('nama', 'Logo Pemprov')))
                                        <img src="{{ asset('storage/header/' . $logoleft->keterangan) }}"
                                            class="pegawai-header-emblem" alt="Logo Website Primary">
                                    @else
                                        <i class="fa-solid fa-shield-halved text-white fs-4"></i>
                                    @endif
                                    <div class="pegawai-header-text">
                                        <h6>BALAI PELATIHAN KOPERASI <br> & USAHA KECIL</h6>
                                        <p>PROVINSI KALIMANTAN SELATAN</p>
                                    </div>
                                </div>

                                <!-- Photo Container -->
                                <div class="pegawai-card-photo-container">
                                    @if ($p->foto && Storage::disk('public')->exists('pegawai/' . $p->foto))
                                        <img src="{{ asset('storage/pegawai/' . $p->foto) }}" alt="{{ $p->nama }}"
                                            class="pegawai-card-photo">
                                    @else
                                        <div class="pegawai-card-photo-placeholder">
                                            <i class="fa-solid fa-user-tie"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Slanted Banner Overlay at Bottom -->
                                <div class="pegawai-card-banner-overlay">
                                    <h6 class="pegawai-banner-name">{{ $p->nama }}</h6>
                                    <p class="pegawai-banner-title">{{ $p->jabatan?->jabatan ?? '-' }}</p>
                                </div>
                            </div>

                            <!-- External Typography Below Card -->
                            <div class="pegawai-card-info-external">
                                <h4 class="pegawai-external-name">{{ $p->nama }}</h4>
                                <p class="pegawai-external-title">{{ $p->jabatan?->jabatan ?? '-' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="informasi-empty-state text-center py-5">
                    <i class="fa-solid fa-users-slash empty-icon text-muted fs-1 mb-3"></i>
                    <h3 class="empty-title">Data Pegawai Tidak Ditemukan</h3>
                    <p class="empty-desc text-muted">Belum ada data pegawai yang terdaftar pada seksi yang dipilih.</p>
                    <a href="{{ url('/profil/pegawai') }}"
                        class="btn-outline-blue mt-3 d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-rotate-left"></i> Lihat Semua Pegawai
                    </a>
                </div>
            @endif

        </div>
    </section>

@endsection
