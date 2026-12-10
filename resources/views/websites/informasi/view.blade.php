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

            <!-- FILTER PENCARIAN & KATEGORI LANGSUNG DI ATAS -->
            <div class="info-top-filter-bar">
                <form action="{{ url('/informasi') }}" method="GET" id="informasiInlineFilterForm" class="info-top-filter-form">
                    <div class="info-top-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="q" id="filterSearch" class="info-top-input"
                            placeholder="Cari berita, artikel, atau kata kunci..." value="{{ $search ?? '' }}">
                    </div>

                    <div class="info-top-select-wrap">
                        <select name="kategori" id="filterKategori" class="info-top-select">
                            <option value="" {{ empty($selectedKategori) ? 'selected' : '' }}>Semua Kategori</option>
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat->slug ?? $kat->id_kategori }}"
                                    {{ (string)($selectedKategori ?? '') === (string)($kat->slug ?? '') || (string)($selectedKategori ?? '') === (string)$kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->kategori }}
                                </option>
                            @endforeach
                        </select>
                        <span class="info-top-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>

                    <div class="info-top-select-wrap">
                        <select name="jenis" id="filterJenis" class="info-top-select">
                            <option value="" {{ empty($selectedJenis) ? 'selected' : '' }}>Semua Jenis</option>
                            <option value="berita" {{ strtolower($selectedJenis ?? '') === 'berita' ? 'selected' : '' }}>Berita</option>
                            <option value="tips" {{ in_array(strtolower($selectedJenis ?? ''), ['tips', 'info', 'info-dan-tips']) ? 'selected' : '' }}>Info &amp; Tips</option>
                            <option value="artikel" {{ strtolower($selectedJenis ?? '') === 'artikel' ? 'selected' : '' }}>Artikel</option>
                        </select>
                        <span class="info-top-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>

                    <div class="info-top-actions">
                        <button type="submit" class="info-top-submit-btn">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Cari</span>
                        </button>
                        @if ($hasActiveFilter)
                            <a href="{{ url('/informasi') }}" class="info-top-reset-btn" title="Hapus Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if (!$hasActiveFilter && (($carouselPosts ?? collect())->isNotEmpty() || ($popularPosts ?? collect())->isNotEmpty()))
                <!-- HIGHLIGHT: CAROUSEL 3 INFORMASI TERBARU & INFORMASI TERPOPULER -->
                <div class="info-highlight-grid">
                    <!-- Kiri: Carousel 3 Informasi Terbaru -->
                    <div class="info-hero-carousel" id="infoHeroCarousel">
                        <div class="info-hero-slides">
                            @foreach ($carouselPosts as $idx => $cp)
                                @php
                                    $cpDate = $cp->created_at ? $cp->created_at->timezone('Asia/Makassar') : null;
                                    $cpDateText = $cpDate ? $cpDate->format('d') . ' ' . bulan_indo_full($cpDate) . ' ' . $cpDate->format('Y') : '';
                                    $cpBadge = $cp->jenis ?? 'Berita';
                                    $cpThumb = $cp->thumbnail ? asset('storage/post/thumbnail/' . $cp->thumbnail) : null;
                                @endphp
                                <a href="{{ route('website.informasi.detail', $cp->slug ?? $cp->id_post) }}"
                                    class="info-hero-slide {{ $idx === 0 ? 'is-active' : '' }}"
                                    data-slide-index="{{ $idx }}">
                                    @if ($cpThumb)
                                        <img src="{{ $cpThumb }}" alt="{{ $cp->judul }}" loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                                    @else
                                        <div class="info-hero-placeholder">
                                            <i class="fa-solid fa-newspaper"></i>
                                        </div>
                                    @endif
                                    <div class="info-hero-scrim"></div>
                                    <div class="info-hero-content">
                                        <span class="info-hero-badge">{{ $cpBadge }}</span>
                                        @if ($cpDateText !== '')
                                            <span class="info-hero-date">{{ $cpDateText }}</span>
                                        @endif
                                        <h3 class="info-hero-title">{{ $cp->judul }}</h3>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        @if ($carouselPosts->count() > 1)
                            <div class="info-hero-controls">
                                <button type="button" class="info-hero-btn" id="infoCarouselPrev" aria-label="Slide Sebelumnya">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <button type="button" class="info-hero-btn" id="infoCarouselNext" aria-label="Slide Berikutnya">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>

                            <div class="info-hero-dots" id="infoCarouselDots">
                                @foreach ($carouselPosts as $idx => $cp)
                                    <button type="button" class="info-hero-dot {{ $idx === 0 ? 'is-active' : '' }}"
                                        data-target-slide="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Kanan: Informasi Terpopuler -->
                    <aside class="info-popular-card">
                        <div class="info-popular-header">
                            <h3 class="info-popular-title">Terpopuler</h3>
                        </div>

                        <div class="info-popular-list">
                            @forelse ($popularPosts as $pIdx => $pop)
                                @php
                                    $popThumb = $pop->thumbnail ? asset('storage/post/thumbnail/' . $pop->thumbnail) : null;
                                @endphp
                                <a href="{{ route('website.informasi.detail', $pop->slug ?? $pop->id_post) }}"
                                    class="info-popular-item">
                                    <span class="info-popular-rank {{ $pIdx < 3 ? 'is-top' : '' }}">{{ $pIdx + 1 }}</span>
                                    <div class="info-popular-thumb">
                                        @if ($popThumb)
                                            <img src="{{ $popThumb }}" alt="{{ $pop->judul }}" loading="lazy">
                                        @else
                                            <i class="fa-solid fa-newspaper"></i>
                                        @endif
                                    </div>
                                    <div class="info-popular-info">
                                        <span class="info-popular-name">{{ $pop->judul }}</span>
                                        <span class="info-popular-views">{{ number_format($pop->view_count ?? 0) }} kali dibaca</span>
                                    </div>
                                </a>
                            @empty
                                <p class="text-muted mb-0" style="font-size: 0.85rem;">Belum ada informasi terpopuler.</p>
                            @endforelse
                        </div>
                    </aside>
                </div>
            @endif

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
            // Carousel 3 Informasi Terbaru
            (function initInfoHeroCarousel() {
                const carousel = document.getElementById('infoHeroCarousel');
                if (!carousel) return;

                const slides = carousel.querySelectorAll('.info-hero-slide');
                const dots = carousel.querySelectorAll('.info-hero-dot');
                const prevBtn = document.getElementById('infoCarouselPrev');
                const nextBtn = document.getElementById('infoCarouselNext');

                if (slides.length <= 1) return;

                let currentIdx = 0;
                let autoTimer = null;

                function showSlide(index) {
                    currentIdx = (index + slides.length) % slides.length;
                    slides.forEach((s, i) => s.classList.toggle('is-active', i === currentIdx));
                    dots.forEach((d, i) => d.classList.toggle('is-active', i === currentIdx));
                }

                function resetAuto() {
                    if (autoTimer) clearInterval(autoTimer);
                    autoTimer = setInterval(() => showSlide(currentIdx + 1), 6000);
                }

                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        showSlide(currentIdx - 1);
                        resetAuto();
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        showSlide(currentIdx + 1);
                        resetAuto();
                    });
                }

                dots.forEach(dot => {
                    dot.addEventListener('click', () => {
                        const target = parseInt(dot.getAttribute('data-target-slide'), 10);
                        if (!isNaN(target)) {
                            showSlide(target);
                            resetAuto();
                        }
                    });
                });

                carousel.addEventListener('mouseenter', () => {
                    if (autoTimer) clearInterval(autoTimer);
                });
                carousel.addEventListener('mouseleave', resetAuto);

                resetAuto();
            })();
        });
    </script>
@endpush
