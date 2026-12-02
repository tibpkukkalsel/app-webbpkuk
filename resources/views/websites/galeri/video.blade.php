@extends('layouts.websites')

@section('title', 'Galeri Video')

@section('content')

    <!-- PAGE BANNER / BREADCRUMB HEADER (IDENTICAL TO INFORMASI PAGE) -->
    <div class="profile-page-banner"
        style="background-image: url('{{ asset('storage/profileweb/' . $tentang->firstWhere('status', 'file')?->keterangan) }}');">
        <div class="profile-banner-overlay"></div>
        <div class="profile-banner-container">
            <div class="profile-breadcrumb">
                <a href="{{ url('/') }}">BERANDA</a>
                <span class="separator">/</span>
                <span class="current">GALERI VIDEO</span>
            </div>
            <h1 class="profile-banner-title">Galeri Video</h1>
        </div>
    </div>

    <!-- MAIN GALERI VIDEO GRID SECTION & FILTER -->
    <section class="informasi-main-section">
        <div class="informasi-container">

            @php
                $hasActiveFilter = !empty($selectedKategori) || !empty($search);
            @endphp

            <!-- Section Header & Filter Button -->
            <div class="informasi-header-row align-items-center mb-4">
                <h2 class="informasi-section-heading mb-0" style="font-size: 1.55rem; font-weight: 700; color: #1e293b;">
                    Galeri Video Balatkop-UK Prov. Kalsel
                </h2>

                <div class="informasi-action-buttons">
                    <button type="button"
                        class="btn-filter-toggle {{ $hasActiveFilter ? 'has-filter is-open' : '' }}"
                        id="informasiFilterToggle" title="Tampilkan / Sembunyikan Filter">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Filter</span>
                        @if ($hasActiveFilter)
                            <span class="filter-dot-active"></span>
                        @endif
                    </button>
                </div>
            </div>

            <!-- INLINE FILTER ROW (MUNCUL DI BAWAH KETIKA TOMBOL FILTER DITEKAN) -->
            <div class="page-filter-collapse mb-4 {{ $hasActiveFilter ? 'show' : '' }}" id="videoFilterCollapse"
                style="{{ $hasActiveFilter ? 'display: block;' : 'display: none;' }}">
                <form action="{{ url('/galeri/video') }}" method="GET" id="videoInlineFilterForm" class="page-inline-filter-form">
                    <div class="page-filter-row cols-2">
                        <!-- Input Kategori -->
                        <div class="page-filter-col">
                            <label class="page-filter-label" for="videoFilterKategori">Kategori</label>
                            <div class="page-select-wrapper">
                                <select name="kategori" id="videoFilterKategori" class="page-filter-select">
                                    <option value="" {{ empty($selectedKategori) ? 'selected' : '' }}>Semua Kategori</option>
                                    @foreach ($kategoriList as $kat)
                                        <option value="{{ $kat->id_kategori }}"
                                            {{ (string) ($selectedKategori ?? '') === (string) $kat->id_kategori ? 'selected' : '' }}>
                                            {{ $kat->kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="page-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </div>
                        </div>

                        <!-- Pencarian -->
                        <div class="page-filter-col">
                            <label class="page-filter-label" for="videoFilterSearch">Pencarian</label>
                            <div class="page-search-wrapper">
                                <input type="text" name="q" id="videoFilterSearch" class="page-filter-input"
                                    placeholder="Ketik kata kunci video ..." value="{{ $search ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Filter -->
                    <div class="page-filter-actions">
                        <button type="submit" class="page-filter-btn-submit">
                            <i class="fa-solid fa-filter"></i>
                            <span>Terapkan Filter</span>
                        </button>
                        @if ($hasActiveFilter)
                            <a href="{{ url('/galeri/video') }}" class="page-filter-btn-reset" title="Hapus Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset Filter</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Video Cards Grid (3 Columns) -->
            <div class="informasi-grid-wrapper">
                @forelse ($galeriVideo as $v)
                    <article class="news-card">
                        <div class="news-image-box">
                            <a href="{{ url('/galeri/video/' . ($v->slug ?: $v->id_video)) }}"
                                class="news-img-link" title="Tonton Video">
                                <img src="{{ $v->thumbnail_url }}"
                                    alt="{{ $v->judul }}" loading="lazy" decoding="async"
                                    style="width:100%; height:100%; object-fit:cover;">
                                <div class="video-play-btn-center">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                                <div class="blue-overlay-hover">
                                    <div class="read-more-btn">
                                        <i class="fa-solid {{ $v->is_instagram ? 'fa-brands fa-instagram' : 'fa-circle-play' }}"></i>
                                        <span>Tonton Video</span>
                                    </div>
                                </div>
                            </a>
                            <!-- Date Badge Overlay at Bottom Right -->
                            <div class="date-badge">
                                <span class="day-text">{{ $v->created_at ? $v->created_at->format('d') : '01' }}</span>
                                <span class="month-text">{{ bulan_indo($v->created_at) }}
                                    {{ $v->created_at ? $v->created_at->format('Y') : '2026' }}</span>
                            </div>
                        </div>
                        <div class="news-details">
                            <span class="news-category-label">
                                @if ($v->is_instagram)
                                    <i class="fa-brands fa-instagram me-1 text-danger"></i> INSTAGRAM
                                @else
                                    <i class="fa-solid fa-video me-1 text-blue"></i> VIDEO
                                @endif
                                @if ($v->kategori)
                                    &nbsp;&nbsp;&nbsp;&nbsp;<i class="fa-solid fa-folder-open me-1"></i>
                                    {{ strtoupper($v->kategori->kategori) }}
                                @endif
                            </span>

                            <h3 class="news-title">
                                <a href="{{ url('/galeri/video/' . ($v->slug ?: $v->id_video)) }}">{{ $v->judul }}</a>
                            </h3>
                        </div>
                    </article>
                @empty
                    <div class="informasi-empty-state">
                        <i class="fa-solid fa-video empty-icon"></i>
                        <h3 class="empty-title">Tidak Ada Galeri Video</h3>
                        <p class="empty-desc">Maaf, belum ada data galeri video yang sesuai dengan filter pilihan Anda.</p>
                        <a href="{{ url('/galeri/video') }}" class="btn-outline-blue mt-3">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination Controls -->
            @if ($galeriVideo->hasPages())
                <div class="informasi-pagination-container">
                    <div class="pagination-info-text">
                        Menampilkan {{ $galeriVideo->firstItem() }} - {{ $galeriVideo->lastItem() }} dari total
                        {{ $galeriVideo->total() }}
                        data video
                    </div>

                    <ul class="custom-pagination-list">
                        @if ($galeriVideo->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true"><i
                                        class="fa-solid fa-chevron-left"></i></span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $galeriVideo->previousPageUrl() }}" class="page-link" rel="prev"
                                    aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
                            </li>
                        @endif

                        @foreach ($galeriVideo->getUrlRange(1, $galeriVideo->lastPage()) as $page => $url)
                            @if ($page == $galeriVideo->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        @if ($galeriVideo->hasMorePages())
                            <li class="page-item">
                                <a href="{{ $galeriVideo->nextPageUrl() }}" class="page-link" rel="next"
                                    aria-label="Selanjutnya"><i class="fa-solid fa-chevron-right"></i></a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true"><i
                                        class="fa-solid fa-chevron-right"></i></span>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif

        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterToggle = document.getElementById('informasiFilterToggle');
            const filterCollapse = document.getElementById('videoFilterCollapse');

            if (filterToggle && filterCollapse) {
                filterToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const isHidden = window.getComputedStyle(filterCollapse).display === 'none';
                    if (isHidden) {
                        filterCollapse.style.display = 'block';
                        filterCollapse.classList.add('show');
                        filterToggle.classList.add('is-open');
                    } else {
                        filterCollapse.style.display = 'none';
                        filterCollapse.classList.remove('show');
                        filterToggle.classList.remove('is-open');
                    }
                });
            }
        });
    </script>
@endpush
