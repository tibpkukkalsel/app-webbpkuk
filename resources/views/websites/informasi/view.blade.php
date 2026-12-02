@extends('layouts.websites')

@section('title', 'Berita & Informasi')

@section('content')

    <!-- PAGE BANNER / BREADCRUMB HEADER -->
    <div class="profile-page-banner"
        style="background-image: url('{{ asset('storage/profileweb/' . $tentang->firstWhere('status', 'file')?->keterangan) }}');">
        <div class="profile-banner-overlay"></div>
        <div class="profile-banner-container">
            <div class="profile-breadcrumb">
                <a href="{{ url('/') }}">BERANDA</a>
                <span class="separator">/</span>
                <span class="current">INFORMASI</span>
            </div>
            <h1 class="profile-banner-title">Pusat Informasi</h1>
        </div>
    </div>

    <!-- MAIN INFORMASI GRID SECTION & FILTER -->
    <section class="informasi-main-section">
        <div class="informasi-container">

            @php
                $hasActiveFilter = !empty($selectedJenis) || !empty($selectedKategori) || !empty($search);
            @endphp

            <!-- Section Header & Filter Button -->
            <div class="informasi-header-row align-items-center mb-4">
                <h2 class="informasi-section-heading mb-0" style="font-size: 1.55rem; font-weight: 700; color: #1e293b;">
                    Informasi Balatkop-UK Prov. Kalsel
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
            <div class="page-filter-collapse mb-4 {{ $hasActiveFilter ? 'show' : '' }}" id="informasiFilterCollapse"
                style="{{ $hasActiveFilter ? 'display: block;' : 'display: none;' }}">
                <form action="{{ url('/informasi') }}" method="GET" id="informasiInlineFilterForm" class="page-inline-filter-form">
                    <div class="page-filter-row cols-3">
                        <!-- Input Jenis -->
                        <div class="page-filter-col">
                            <label class="page-filter-label" for="filterJenis">Jenis Informasi</label>
                            <div class="page-select-wrapper">
                                <select name="jenis" id="filterJenis" class="page-filter-select">
                                    <option value="" {{ empty($selectedJenis) ? 'selected' : '' }}>Semua Jenis</option>
                                    <option value="berita" {{ strtolower($selectedJenis ?? '') === 'berita' ? 'selected' : '' }}>Berita</option>
                                    <option value="tips" {{ in_array(strtolower($selectedJenis ?? ''), ['tips', 'info', 'info-dan-tips']) ? 'selected' : '' }}>Info &amp; Tips</option>
                                    <option value="artikel" {{ strtolower($selectedJenis ?? '') === 'artikel' ? 'selected' : '' }}>Artikel</option>
                                </select>
                                <span class="page-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </div>
                        </div>

                        <!-- Input Kategori -->
                        <div class="page-filter-col">
                            <label class="page-filter-label" for="filterKategori">Kategori</label>
                            <div class="page-select-wrapper">
                                <select name="kategori" id="filterKategori" class="page-filter-select">
                                    <option value="" {{ empty($selectedKategori) ? 'selected' : '' }}>Semua Kategori</option>
                                    @foreach ($kategoriList as $kat)
                                        <option value="{{ $kat->slug ?? $kat->id_kategori }}"
                                            {{ (string)($selectedKategori ?? '') === (string)($kat->slug ?? '') || (string)($selectedKategori ?? '') === (string)$kat->id_kategori ? 'selected' : '' }}>
                                            {{ $kat->kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="page-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </div>
                        </div>

                        <!-- Pencarian -->
                        <div class="page-filter-col">
                            <label class="page-filter-label" for="filterSearch">Pencarian</label>
                            <div class="page-search-wrapper">
                                <input type="text" name="q" id="filterSearch" class="page-filter-input"
                                    placeholder="Ketik kata kunci ..." value="{{ $search ?? '' }}">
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
                            <a href="{{ url('/informasi') }}" class="page-filter-btn-reset" title="Hapus Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset Filter</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Posts Cards Grid (3 Columns) -->
            <div class="informasi-grid-wrapper">
                @forelse ($posts as $b)
                    @php
                        $thumbUrl = null;
                        if ($b->thumbnail) {
                            $thumbUrl = asset('storage/post/thumbnail/' . $b->thumbnail);
                        }
                    @endphp
                    <article class="news-card">
                        <div class="news-image-box">
                            <a href="{{ route('website.informasi.detail', $b->slug ?? $b->id_post) }}"
                                class="news-img-link" title="{{ $b->judul }}">
                                @if ($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="{{ $b->judul }}" loading="lazy"
                                        decoding="async" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <div class="placeholder-img-bg bg-gradient-1">
                                        <i class="fa-solid fa-newspaper placeholder-icon"></i>
                                    </div>
                                @endif
                                <div class="blue-overlay-hover"></div>
                            </a>
                            <!-- Date Badge Overlay at Bottom Right -->
                            <div class="date-badge">
                                <span class="day-text">{{ $b->created_at ? $b->created_at->format('d') : '01' }}</span>
                                <span class="month-text">{{ bulan_indo($b->created_at) }}
                                    {{ $b->created_at ? $b->created_at->format('Y') : '2026' }}</span>
                            </div>
                        </div>
                        <div class="news-details">
                            @php
                                $jenisIcon = 'fa-solid fa-newspaper';
                                if (in_array(strtolower($b->jenis ?? ''), ['tips', 'info'])) {
                                    $jenisIcon = 'fa-solid fa-lightbulb';
                                } elseif (strtolower($b->jenis ?? '') === 'artikel') {
                                    $jenisIcon = 'fa-solid fa-file-pen';
                                }
                            @endphp
                            <span class="news-category-label">
                                <i class="{{ $jenisIcon }} me-1"></i> {{ strtoupper($b->jenis ?? 'BERITA') }}
                                @if ($b->kategori)
                                    &nbsp;&nbsp;&nbsp;&nbsp;<i class="fa-solid fa-folder-open me-1"></i>
                                    {{ strtoupper($b->kategori->kategori) }}
                                @endif
                            </span>



                            <h3 class="news-title">
                                <a
                                    href="{{ route('website.informasi.detail', $b->slug ?? $b->id_post) }}">{{ $b->judul }}</a>
                            </h3>

                            @php
                                $rawSummary = !empty(trim($b->ringkasan ?? '')) ? $b->ringkasan : $b->isi;
                                $cleanSummary = trim(html_entity_decode(strip_tags($rawSummary ?? '')));
                            @endphp
                            <p class="news-excerpt">
                                {{ Str::limit($cleanSummary, 120) }}
                            </p>
                            @if ($b->hashtags && $b->hashtags->count() > 0)
                                <div class="news-card-hashtags mt-2">
                                    @foreach ($b->hashtags as $hTag)
                                        <a href="{{ url('/informasi?q=' . urlencode($hTag->hashtag)) }}"
                                            class="news-hashtag-badge">
                                            #{{ $hTag->hashtag }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="informasi-empty-state">
                        <i class="fa-solid fa-folder-open empty-icon"></i>
                        <h3 class="empty-title">Tidak Ada Data Informasi</h3>
                        <p class="empty-desc">Maaf, belum ada data informasi yang sesuai dengan filter pilihan Anda.</p>
                        <a href="{{ url('/informasi') }}" class="btn-outline-blue mt-3">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination Controls (Indonesian & Ultra-Clean Custom Styled) -->
            @if ($posts->hasPages())
                <div class="informasi-pagination-container">
                    <div class="pagination-info-text">
                        Menampilkan {{ $posts->firstItem() }} - {{ $posts->lastItem() }} dari total {{ $posts->total() }}
                        data
                    </div>

                    <ul class="custom-pagination-list">
                        {{-- Previous Page Link --}}
                        @if ($posts->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true"><i
                                        class="fa-solid fa-chevron-left"></i></span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $posts->previousPageUrl() }}" class="page-link" rel="prev"
                                    aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
                            </li>
                        @endif

                        {{-- Page Number Links --}}
                        @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                            @if ($page == $posts->currentPage())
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
                        @if ($posts->hasMorePages())
                            <li class="page-item">
                                <a href="{{ $posts->nextPageUrl() }}" class="page-link" rel="next"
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
            const filterCollapse = document.getElementById('informasiFilterCollapse');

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
