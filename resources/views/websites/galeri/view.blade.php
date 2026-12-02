@extends('layouts.websites')

@section('title', 'Galeri Foto')

@section('content')

    <!-- PAGE BANNER / BREADCRUMB HEADER (IDENTICAL TO INFORMASI PAGE) -->
    <div class="profile-page-banner"
        style="background-image: url('{{ asset('storage/profileweb/' . $tentang->firstWhere('status', 'file')?->keterangan) }}');">
        <div class="profile-banner-overlay"></div>
        <div class="profile-banner-container">
            <div class="profile-breadcrumb">
                <a href="{{ url('/') }}">BERANDA</a>
                <span class="separator">/</span>
                <span class="current">GALERI FOTO</span>
            </div>
            <h1 class="profile-banner-title">Galeri Foto</h1>
        </div>
    </div>

    <!-- MAIN GALERI GRID SECTION & FILTER -->
    <section class="informasi-main-section">
        <div class="informasi-container">

            @php
                $hasActiveFilter = !empty($selectedKategori) || !empty($search);
            @endphp

            <!-- Section Header & Filter Button -->
            <div class="informasi-header-row align-items-center mb-4">
                <h2 class="informasi-section-heading mb-0" style="font-size: 1.55rem; font-weight: 700; color: #1e293b;">
                    Galeri Foto Balatkop-UK Prov. Kalsel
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
            <div class="page-filter-collapse mb-4 {{ $hasActiveFilter ? 'show' : '' }}" id="galeriFilterCollapse"
                style="{{ $hasActiveFilter ? 'display: block;' : 'display: none;' }}">
                <form action="{{ url('/galeri') }}" method="GET" id="galeriInlineFilterForm" class="page-inline-filter-form">
                    <div class="page-filter-row cols-2">
                        <!-- Input Kategori -->
                        <div class="page-filter-col">
                            <label class="page-filter-label" for="galeriFilterKategori">Kategori</label>
                            <div class="page-select-wrapper">
                                <select name="kategori" id="galeriFilterKategori" class="page-filter-select">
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
                            <label class="page-filter-label" for="galeriFilterSearch">Pencarian</label>
                            <div class="page-search-wrapper">
                                <input type="text" name="q" id="galeriFilterSearch" class="page-filter-input"
                                    placeholder="Ketik kata kunci galeri foto ..." value="{{ $search ?? '' }}">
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
                            <a href="{{ url('/galeri') }}" class="page-filter-btn-reset" title="Hapus Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset Filter</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Galeri Cards Grid (3 Columns) -->
            <div class="informasi-grid-wrapper">
                @forelse ($galeriFoto as $b)
                    @php
                        $thumbUrl = $b->thumbnail
                            ? asset('storage/post/thumbnail/' . $b->thumbnail)
                            : ($b->galeri->first()?->gambar
                                ? asset('storage/post/galeri/' . $b->galeri->first()->gambar)
                                : null);
                        $totalFoto = $b->galeri->count() + ($b->thumbnail ? 1 : 0);
                    @endphp
                    <article class="news-card">
                        <div class="news-image-box">
                            <a href="{{ route('website.galeri.detail', $b->slug ?? $b->id_post) }}" class="news-img-link"
                                title="{{ $b->judul }}">
                                @if ($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="{{ $b->judul }}" loading="lazy"
                                        decoding="async" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <div class="placeholder-img-bg bg-gradient-2">
                                        <i class="fa-solid fa-images placeholder-icon"></i>
                                    </div>
                                @endif
                                <div class="blue-overlay-hover">
                                    <div class="read-more-btn">
                                        <i class="fa-solid fa-images"></i>
                                        <span>Lihat {{ $totalFoto }} Foto</span>
                                    </div>
                                </div>
                            </a>
                            <!-- Date Badge Overlay at Bottom Right -->
                            <div class="date-badge">
                                <span class="day-text">{{ $b->created_at ? $b->created_at->format('d') : '01' }}</span>
                                <span class="month-text">{{ bulan_indo($b->created_at) }}
                                    {{ $b->created_at ? $b->created_at->format('Y') : '2026' }}</span>
                            </div>
                        </div>
                        <div class="news-details">
                            <span class="news-category-label">
                                <i class="fa-solid fa-images me-1 text-blue"></i> {{ $totalFoto }} FOTO
                                @if ($b->kategori)
                                    &nbsp;&nbsp;&nbsp;&nbsp;<i class="fa-solid fa-folder-open me-1"></i>
                                    {{ strtoupper($b->kategori->kategori) }}
                                @endif
                            </span>

                            <h3 class="news-title">
                                <a
                                    href="{{ route('website.galeri.detail', $b->slug ?? $b->id_post) }}">{{ $b->judul }}</a>
                            </h3>
                        </div>
                    </article>
                @empty
                    <div class="informasi-empty-state">
                        <i class="fa-solid fa-images empty-icon"></i>
                        <h3 class="empty-title">Tidak Ada Galeri Foto</h3>
                        <p class="empty-desc">Maaf, belum ada data galeri foto yang sesuai dengan filter pilihan Anda.</p>
                        <a href="{{ url('/galeri') }}" class="btn-outline-blue mt-3">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination Controls (Indonesian & Ultra-Clean Custom Styled) -->
            @if ($galeriFoto->hasPages())
                <div class="informasi-pagination-container">
                    <div class="pagination-info-text">
                        Menampilkan {{ $galeriFoto->firstItem() }} - {{ $galeriFoto->lastItem() }} dari total
                        {{ $galeriFoto->total() }}
                        data galeri
                    </div>

                    <ul class="custom-pagination-list">
                        {{-- Previous Page Link --}}
                        @if ($galeriFoto->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true"><i
                                        class="fa-solid fa-chevron-left"></i></span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $galeriFoto->previousPageUrl() }}" class="page-link" rel="prev"
                                    aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
                            </li>
                        @endif

                        {{-- Page Number Links --}}
                        @foreach ($galeriFoto->getUrlRange(1, $galeriFoto->lastPage()) as $page => $url)
                            @if ($page == $galeriFoto->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($galeriFoto->hasMorePages())
                            <li class="page-item">
                                <a href="{{ $galeriFoto->nextPageUrl() }}" class="page-link" rel="next"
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
            const filterCollapse = document.getElementById('galeriFilterCollapse');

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
