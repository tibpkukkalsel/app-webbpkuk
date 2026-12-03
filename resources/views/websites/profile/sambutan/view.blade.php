@extends('layouts.websites')

@section('title', 'Sambutan Pimpinan - Balatkop-UK Prov. Kalsel')

@section('content')
    <!-- PAGE BANNER / BREADCRUMB HEADER -->
    <div class="profile-page-banner"
        style="background-image: url('{{ asset('storage/profileweb/' . ($tentang->firstWhere('status', 'file')?->keterangan ?? '')) }}');">
        <div class="profile-banner-overlay"></div>
        <div class="profile-banner-container">
            <div class="profile-breadcrumb">
                <a href="{{ url('/') }}">BERANDA</a>
                <span class="separator">/</span>
                <span class="current">SAMBUTAN</span>
            </div>
            <h1 class="profile-banner-title">Sambutan Pimpinan</h1>
        </div>
    </div>

    <!-- MAIN PROFILE CONTENT -->
    <section class="profile-main-section">
        <div class="profile-container">
            <div class="profile-grid">

                <!-- Left Column: Sidebar Menu (Submenu Profil) -->
                <aside class="profile-sidebar">
                    <div class="profile-sidebar-card">
                        <!-- Desktop Widget Title -->
                        <h4 class="profile-widget-title">Menu Profil</h4>

                        <!-- Mobile Minimalist Toggle Button -->
                        <button type="button" class="profile-sidebar-toggle" id="profileSidebarToggle">
                            <span class="toggle-text">Menu Profil</span>
                            <i class="fa-solid fa-bars toggle-icon"></i>
                        </button>

                        <ul class="profile-menu-list" id="profileMenuList">
                            <li>
                                <a href="{{ url('/profil/sambutan') }}" class="profile-menu-item active">
                                    <span class="label">Sambutan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/profil/tentang') }}" class="profile-menu-item">
                                    <span class="label">Tentang</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/profil/visimisi') }}" class="profile-menu-item">
                                    <span class="label">Visi dan Misi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/profil/struktur-organisasi') }}" class="profile-menu-item">
                                    <span class="label">Struktur Organisasi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/profil/pegawai') }}" class="profile-menu-item">
                                    <span class="label">Data Pegawai</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </aside>

                <!-- Right Column: Main Content Area -->
                <main class="profile-content-area">
                    <div class="profile-content-card sambutan-card-editorial">

                        <!-- Tab Selector Pimpinan Sederhana & Elegan -->
                        <div class="sambutan-nav-wrap">
                            <div class="sambutan-simple-tabs" role="tablist">
                                @foreach ($sambutanList as $idx => $s)
                                    <button type="button"
                                        class="sambutan-tab-btn {{ $idx === 0 ? 'active' : '' }}"
                                        data-target="#sambutan-tab-{{ $s->id_sambutan }}"
                                        role="tab"
                                        aria-selected="{{ $idx === 0 ? 'true' : 'false' }}">
                                        {{ $s->kategori === 'kepala_dinas' ? 'Sambutan Kepala Dinas' : 'Sambutan Kepala Balai' }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Tab Panes Container -->
                        <div class="sambutan-panes-wrap">
                            @foreach ($sambutanList as $idx => $s)
                                <article id="sambutan-tab-{{ $s->id_sambutan }}"
                                    class="sambutan-pane {{ $idx === 0 ? 'active' : '' }}"
                                    role="tabpanel">

                                    <!-- Header Sambutan -->
                                    <div class="sambutan-header">
                                        <h2 class="sambutan-main-title">{{ $s->judul }}</h2>
                                        <div class="sambutan-divider">
                                            <span class="divider-line"></span>
                                            <span class="divider-diamond">◆</span>
                                            <span class="divider-line"></span>
                                        </div>
                                    </div>

                                    <!-- Grid Konten: Profil Pejabat & Naskah Sambutan -->
                                    <div class="sambutan-editorial-grid">

                                        <!-- Kolom Kiri: Profil & Potret Pejabat -->
                                        <div class="sambutan-leader-column">
                                            <div class="leader-portrait-frame">
                                                <div class="portrait-photo-box">
                                                    @if ($s->foto && Storage::disk('public')->exists('sambutan/' . $s->foto))
                                                        <img src="{{ asset('storage/sambutan/' . $s->foto) }}"
                                                            alt="{{ $s->nama_pejabat }}"
                                                            class="leader-photo-img">
                                                    @else
                                                        <div class="portrait-placeholder">
                                                            <i class="fa-solid fa-user-tie placeholder-icon"></i>
                                                            <span class="placeholder-tag">Foto Resmi</span>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="leader-caption-box">
                                                    <h3 class="leader-caption-name">{{ $s->nama_pejabat }}</h3>
                                                    <p class="leader-caption-role">{{ $s->jabatan }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Kolom Kanan: Naskah Teks Sambutan -->
                                        <div class="sambutan-text-column">

                                            @if ($s->kutipan)
                                                <!-- Pull-Quote Alami & Elegan -->
                                                <div class="sambutan-pullquote">
                                                    <div class="pullquote-icon">
                                                        <i class="fa-solid fa-quote-left"></i>
                                                    </div>
                                                    <blockquote class="pullquote-text">
                                                        “{{ $s->kutipan }}”
                                                    </blockquote>
                                                </div>
                                            @endif

                                            <!-- Isi Paragraf Sambutan -->
                                            <div class="sambutan-prose-body">
                                                @php
                                                    $paragraphs = explode("\n", str_replace("\r", "", $s->isi));
                                                @endphp
                                                @foreach ($paragraphs as $p)
                                                    @if (trim($p) !== '')
                                                        <p>{{ trim($p) }}</p>
                                                    @endif
                                                @endforeach
                                            </div>

                                            <!-- Blok Pengesahan & Tanda Tangan -->
                                            <div class="sambutan-closing-block">
                                                <div class="closing-sign-box">
                                                    <p class="closing-location">Banjarbaru, WITA</p>
                                                    <p class="closing-role">{{ $s->jabatan }}</p>
                                                    <div class="closing-space-seal">
                                                        <div class="seal-line"></div>
                                                    </div>
                                                    <p class="closing-name">{{ $s->nama_pejabat }}</p>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                </article>
                            @endforeach
                        </div>

                    </div>
                </main>

            </div>
        </div>
    </section>

    <!-- NATURAL & EDITORIAL STYLING FOR SAMBUTAN (MINIMALIS, NON-AI) -->
    <style>
        /* Card Container */
        .sambutan-card-editorial {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f6;
            padding: 36px 40px;
        }

        /* Simple Segmented Tabs Nav (Minimalis & Natural) */
        .sambutan-nav-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 36px;
            padding-bottom: 0;
            border-bottom: none;
        }
        .sambutan-simple-tabs {
            display: inline-flex;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 30px;
            border: 1px solid #e2e8f0;
            gap: 6px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.04);
        }
        .sambutan-tab-btn {
            background: transparent;
            border: none;
            padding: 9px 24px;
            border-radius: 25px;
            font-size: 0.92rem;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none;
        }
        .sambutan-tab-btn:hover {
            color: #0f172a;
        }
        .sambutan-tab-btn.active {
            background: #ffffff;
            color: #0ea5e9;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
        }

        /* Panes Visibility */
        .sambutan-pane {
            display: none;
            animation: fadeInSambutan 0.35s ease;
        }
        .sambutan-pane.active {
            display: block;
        }
        @keyframes fadeInSambutan {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Header Sambutan */
        .sambutan-header {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 36px;
        }
        .sambutan-main-title {
            font-size: 1.55rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.35;
            margin-bottom: 14px;
        }
        .sambutan-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 14px;
        }
        .divider-line {
            width: 70px;
            height: 1px;
            background: #cbd5e1;
        }
        .divider-diamond {
            color: #0ea5e9;
            font-size: 0.72rem;
        }

        /* Editorial Grid */
        .sambutan-editorial-grid {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 40px;
            align-items: start;
        }

        /* Leader Column / Portrait */
        .leader-portrait-frame {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            position: sticky;
            top: 100px;
        }
        .portrait-photo-box {
            width: 100%;
            aspect-ratio: 3/4;
            border-radius: 8px;
            overflow: hidden;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
            margin-bottom: 14px;
        }
        .leader-photo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .portrait-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #94a3b8;
            padding: 20px;
        }
        .placeholder-icon {
            font-size: 3.5rem;
            color: #cbd5e1;
        }
        .placeholder-tag {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        .leader-caption-box {
            padding-top: 6px;
        }
        .leader-caption-name {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
            line-height: 1.3;
        }
        .leader-caption-role {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 4px;
            line-height: 1.35;
        }
        .leader-caption-nip {
            font-size: 0.76rem;
            color: #94a3b8;
            font-family: 'JetBrains Mono', monospace, sans-serif;
            margin: 0;
        }

        /* Pullquote / Lead Quote */
        .sambutan-pullquote {
            background: #fafaf9;
            border-left: 4px solid #0ea5e9;
            border-radius: 0 10px 10px 0;
            padding: 18px 24px;
            margin-bottom: 28px;
            position: relative;
        }
        .pullquote-icon {
            color: #0ea5e9;
            font-size: 1.25rem;
            opacity: 0.35;
            margin-bottom: 6px;
        }
        .pullquote-text {
            font-size: 1.05rem;
            font-style: italic;
            color: #334155;
            line-height: 1.6;
            margin: 0;
            font-weight: 500;
        }

        /* Prose Body (Alami, Natural, Nyaman Dibaca) */
        .sambutan-prose-body {
            font-size: 1rem;
            line-height: 1.85;
            color: #334155;
        }
        .sambutan-prose-body p {
            margin-bottom: 1.4rem;
            text-align: justify;
        }
        .sambutan-prose-body p:first-of-type {
            font-size: 1.05rem;
            color: #1e293b;
        }

        /* Closing / Signature Block */
        .sambutan-closing-block {
            margin-top: 40px;
            padding-top: 24px;
            border-top: 1px dashed #e2e8f0;
            display: flex;
            justify-content: flex-end;
        }
        .closing-sign-box {
            text-align: center;
            min-width: 280px;
        }
        .closing-location {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 4px;
        }
        .closing-role {
            font-size: 0.85rem;
            color: #475569;
            font-weight: 600;
            margin-bottom: 14px;
        }
        .closing-space-seal {
            height: 60px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin-bottom: 10px;
        }
        .seal-line {
            width: 140px;
            height: 1px;
            background: #cbd5e1;
        }
        .closing-name {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 2px;
            text-decoration: underline;
        }
        .closing-nip {
            font-size: 0.78rem;
            color: #64748b;
            font-family: 'JetBrains Mono', monospace, sans-serif;
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .sambutan-editorial-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }
            .leader-portrait-frame {
                position: static;
                max-width: 320px;
                margin: 0 auto;
            }
            .sambutan-card-editorial {
                padding: 24px 20px;
            }
            .sambutan-main-title {
                font-size: 1.3rem;
            }
            .sambutan-closing-block {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .sambutan-simple-tabs {
                width: 100%;
                display: flex;
                flex-direction: column;
                border-radius: 14px;
            }
            .sambutan-tab-btn {
                width: 100%;
                text-align: center;
                border-radius: 10px;
                padding: 10px 16px;
            }
        }
    </style>

    <!-- VANILLA JS TAB CONTROLLER -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabButtons = document.querySelectorAll('.sambutan-tab-btn');
            const tabPanes = document.querySelectorAll('.sambutan-pane');

            tabButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-target');
                    if (!targetId) return;

                    // Deactivate all
                    tabButtons.forEach(b => {
                        b.classList.remove('active');
                        b.setAttribute('aria-selected', 'false');
                    });
                    tabPanes.forEach(p => p.classList.remove('active'));

                    // Activate selected
                    this.classList.add('active');
                    this.setAttribute('aria-selected', 'true');

                    const targetPane = document.querySelector(targetId);
                    if (targetPane) {
                        targetPane.classList.add('active');
                    }
                });
            });

            // Mobile sidebar toggle (identical to other profile views)
            const sidebarToggle = document.getElementById('profileSidebarToggle');
            const menuList = document.getElementById('profileMenuList');
            if (sidebarToggle && menuList) {
                sidebarToggle.addEventListener('click', function () {
                    menuList.classList.toggle('active');
                });
            }
        });
    </script>
@endsection

