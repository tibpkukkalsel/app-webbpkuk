@extends('layouts.websites')

@section('title', $video->judul)

@section('content')
    @php
        $bgBanner = $video->thumbnail_url
            ?: ($tentang->firstWhere('status', 'file')?->keterangan
                ? asset('storage/profileweb/' . $tentang->firstWhere('status', 'file')->keterangan)
                : 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1920&auto=format&fit=crop');
        $shareUrl = url()->current();
    @endphp

    <!-- PAGE BANNER / BREADCRUMB HEADER -->
    <div class="profile-page-banner banner-compact" style="background-image: url('{{ $bgBanner }}');">
        <div class="profile-banner-overlay"></div>
        <div class="profile-banner-container">
            <div class="profile-breadcrumb">
                <a href="{{ url('/') }}">BERANDA</a>
                <span class="separator">/</span>
                <a href="{{ url('/galeri/video') }}">GALERI VIDEO</a>
                <span class="separator">/</span>
                <span class="current" title="{{ $video->judul }}">{{ Str::limit($video->judul, 60, '...') }}</span>
            </div>
        </div>
    </div>

    <!-- MAIN VIDEO DETAIL & SIDEBAR SECTION -->
    <section class="informasi-detail-section">
        <div class="informasi-detail-container">
            <div class="informasi-detail-grid">

                <!-- LEFT COLUMN: MAIN VIDEO PLAYER CARD -->
                <article class="informasi-article-card">

                    <!-- 1. JUDUL VIDEO -->
                    <h1 class="detail-post-title">{{ $video->judul }}</h1>

                    <!-- 2. METADATA VIDEO -->
                    <div class="detail-post-meta">
                        <!-- Tanggal Release -->
                        <div class="meta-item">
                            <i class="fa-regular fa-calendar-days text-blue me-2"></i>
                            <span>{{ $video->created_at ? $video->created_at->format('d') . ' ' . bulan_indo_full($video->created_at) . ' ' . $video->created_at->format('Y') : '-' }}</span>
                        </div>

                        <!-- Kategori -->
                        @if ($video->kategori)
                            <div class="meta-item">
                                <i class="fa-solid fa-folder-open text-blue me-2"></i>
                                <span>{{ strtoupper($video->kategori->kategori) }}</span>
                            </div>
                        @endif

                        <!-- Pengunggah -->
                        <div class="meta-item">
                            <i class="fa-solid fa-user-pen text-blue me-2"></i>
                            @php
                                $rawAuthor = $video->user->name ?? ($video->user->username ?? 'Admin');
                                $authorName = in_array(strtolower(trim($rawAuthor)), ['superadmin', 'super admin'])
                                    ? 'Admin'
                                    : $rawAuthor;
                            @endphp
                            <span>{{ $authorName }}</span>
                        </div>

                        <!-- View Count -->
                        <div class="meta-item ms-auto">
                            <i class="fa-regular fa-eye me-2 text-muted"></i>
                            <span class="text-muted">{{ number_format($video->view_count ?? 0, 0, ',', '.') }}x dilihat</span>
                        </div>
                    </div>

                    <!-- 3. MAIN IN-PAGE EMBEDDED VIDEO PLAYER CONTAINER -->
                    @if ($video->is_instagram)
                        <div class="main-video-player-box mb-4" style="max-width: 480px; margin: 0 auto 28px auto;">
                            <div class="rounded-20 shadow-lg border overflow-hidden bg-dark">
                                <iframe src="https://www.instagram.com/p/{{ $video->youtube_id }}/embed"
                                    title="{{ $video->judul }}"
                                    style="width:100%; height:540px; border:0;"
                                    allowfullscreen></iframe>
                            </div>
                        </div>
                    @else
                        <div class="main-video-player-box mb-4" style="max-width: 680px; margin: 0 auto 28px auto;">
                            <div class="video-responsive-wrapper rounded-20 shadow-lg border">
                                <iframe src="https://www.youtube.com/embed/{{ $video->youtube_id }}?autoplay=1&rel=0"
                                    title="{{ $video->judul }}"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen></iframe>
                            </div>
                        </div>
                    @endif

                    <!-- 5. TOMBOL SHARE (WHATSAPP, FACEBOOK, INSTAGRAM, SALIN LINK) -->
                    <div class="detail-share-section">
                        <h3 class="share-heading">Bagikan</h3>
                        <div class="share-buttons-row">
                            @php
                                $shareUrl = url()->current();
                                $waText = rawurlencode($video->judul . "\n" . $shareUrl);
                                $waUrl = 'https://api.whatsapp.com/send?text=' . $waText;
                                $fbUrl = 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode($shareUrl);
                            @endphp
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                                class="btn-share-box" title="Bagikan ke WhatsApp">
                                <span class="share-box-icon">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </span>
                                <span class="share-box-label">WhatsApp</span>
                            </a>
                            <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer"
                                class="btn-share-box" title="Bagikan ke Facebook">
                                <span class="share-box-icon">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </span>
                                <span class="share-box-label">Facebook</span>
                            </a>
                            <button type="button" class="btn-share-box" id="btnShareIg"
                                onclick="shareToInstagram('{{ $shareUrl }}')" title="Bagikan ke Instagram">
                                <span class="share-box-icon">
                                    <i class="fa-brands fa-instagram"></i>
                                </span>
                                <span class="share-box-label">Instagram</span>
                            </button>
                            <button type="button" class="btn-share-box" id="btnCopyLink"
                                onclick="copyShareLink('{{ $shareUrl }}')" title="Salin Tautan">
                                <span class="share-box-icon">
                                    <i class="fa-solid fa-link" id="copyBtnIcon"></i>
                                </span>
                                <span class="share-box-label" id="copyBtnText">Salin Link</span>
                            </button>
                        </div>
                    </div>

                </article>

                <!-- RIGHT COLUMN: SIDEBAR -->
                <aside class="informasi-sidebar-wrap">

                    <!-- WIDGET 1: 5 VIDEO TERBARU -->
                    <div class="sidebar-widget-card">
                        <div class="widget-header">
                            <h3 class="widget-header-title">
                                <span>Video Lainnya</span>
                            </h3>
                        </div>
                        <div class="widget-body">
                            <div class="latest-info-list">
                                @forelse ($latestVideos as $lv)
                                    <a href="{{ url('/galeri/video/' . ($lv->slug ?: $lv->id_video)) }}"
                                        class="latest-info-item">
                                        <div class="latest-info-thumb position-relative overflow-hidden rounded-12">
                                            <img src="{{ $lv->thumbnail_url }}"
                                                alt="{{ $lv->judul }}" loading="lazy">
                                        </div>
                                        <div class="latest-info-details">
                                            <span class="latest-info-meta">
                                                {{ $lv->created_at ? $lv->created_at->format('d') . ' ' . bulan_indo($lv->created_at) . ' ' . $lv->created_at->format('Y') : '-' }}
                                            </span>
                                            <h4 class="latest-info-title">{{ Str::limit($lv->judul, 50) }}</h4>
                                        </div>
                                    </a>
                                @empty
                                    <div class="sidebar-empty-text">Belum ada video lainnya.</div>
                                @endforelse
                            </div>
                        </div>
                        <div class="widget-footer text-center mt-3">
                            <a href="{{ url('/galeri/video') }}" class="btn-sidebar-more">
                                <span>Lihat Semua Galeri Video</span>
                            </a>
                        </div>
                    </div>

                    <!-- WIDGET 2: KATEGORI VIDEO -->
                    @if (isset($kategoriList) && $kategoriList->count() > 0)
                        <div class="sidebar-widget-card mt-4">
                            <div class="widget-header">
                                <h3 class="widget-header-title">
                                    <span>Kategori Video</span>
                                </h3>
                            </div>
                            <div class="widget-body">
                                <div class="filter-pills-wrap">
                                    @foreach ($kategoriList as $kat)
                                        <a href="{{ url('/galeri/video?kategori=' . $kat->id_kategori) }}"
                                            class="filter-pill {{ (string) ($video->id_kategori ?? '') === (string) $kat->id_kategori ? 'active' : '' }}">
                                            {{ $kat->kategori }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                </aside>

            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            function copyShareLink(url) {
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(url).then(() => showCopySuccess()).catch(() => fallbackCopy(url));
                } else {
                    fallbackCopy(url);
                }
            }

            function fallbackCopy(text) {
                const textArea = document.createElement("textarea");
                textArea.value = text;
                textArea.style.position = "fixed";
                textArea.style.left = "-999999px";
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                try {
                    document.execCommand('copy');
                    showCopySuccess();
                } catch (err) {
                    alert('Gagal menyalin tautan.');
                }
                document.body.removeChild(textArea);
            }

            function showCopySuccess() {
                const copyBtnText = document.getElementById('copyBtnText');
                const copyBtnIcon = document.getElementById('copyBtnIcon');
                if (copyBtnText && copyBtnIcon) {
                    const originalText = copyBtnText.textContent;
                    copyBtnText.textContent = 'Tersalin!';
                    copyBtnIcon.className = 'fa-solid fa-check me-2 text-success';
                    setTimeout(() => {
                        copyBtnText.textContent = originalText;
                        copyBtnIcon.className = 'fa-solid fa-link me-2';
                    }, 2500);
                }
            }

            function shareToInstagram(url) {
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(url).then(() => {
                        alert('Link video berhasil disalin! Silakan tempelkan (paste) link di postingan/story Instagram Anda.');
                    });
                } else {
                    fallbackCopy(url);
                }
            }
        </script>
    @endpush
@endsection
