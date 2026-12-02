@extends('layouts.websites')

@section('title', 'Agenda Kegiatan')

@section('content')

    <!-- PAGE BANNER / BREADCRUMB HEADER -->
    <div class="profile-page-banner"
        style="background-image: url('{{ asset('storage/profileweb/' . $tentang->firstWhere('status', 'file')?->keterangan) }}');">
        <div class="profile-banner-overlay"></div>
        <div class="profile-banner-container">
            <div class="profile-breadcrumb">
                <a href="{{ url('/') }}">BERANDA</a>
                <span class="separator">/</span>
                <span class="current">AGENDA</span>
            </div>
            <h1 class="profile-banner-title">Agenda</h1>
        </div>
    </div>

    <!-- MAIN AGENDA GRID SECTION & FILTER (TANPA BATAS KOTAK) -->
    <section class="informasi-main-section" style="background-color: #ffffff; padding-top: 40px;">
        <div class="informasi-container">

            <!-- Section Header & Filter Button -->
            <div class="informasi-header-row align-items-center mb-4">
                <div>
                    <h2 class="informasi-section-heading mb-0"
                        style="font-size: 1.55rem; font-weight: 700; color: #1e293b;">
                        Agenda Kegiatan
                    </h2>
                </div>

                <div class="informasi-action-buttons">
                    <button type="button" class="btn-filter-toggle {{ $hasActiveFilter ? 'has-filter is-open' : '' }}"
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
            <div class="agenda-filter-collapse mb-4 {{ $hasActiveFilter ? 'show' : '' }}" id="agendaFilterCollapse"
                style="{{ $hasActiveFilter ? 'display: block;' : 'display: none;' }}">
                <form action="{{ url('/agenda') }}" method="GET" id="agendaInlineFilterForm"
                    class="agenda-inline-filter-form">
                    <div class="agenda-filter-row">
                        <!-- Pilih Kategori / Status -->
                        <div class="agenda-filter-col">
                            <label class="agenda-filter-label" for="agendaFilterStatus">Pilih kategori</label>
                            <div class="agenda-select-wrapper">
                                <select name="status_agenda" id="agendaFilterStatus" class="agenda-filter-select">
                                    <option value="" {{ empty($statusAgenda) ? 'selected' : '' }}>Semua</option>
                                    <option value="upcoming" {{ $statusAgenda === 'upcoming' ? 'selected' : '' }}>Belum
                                        Dimulai</option>
                                    <option value="active" {{ $statusAgenda === 'active' ? 'selected' : '' }}>Sedang
                                        Berlangsung</option>
                                    <option value="ended" {{ $statusAgenda === 'ended' ? 'selected' : '' }}>Selesai
                                    </option>
                                </select>
                                <span class="agenda-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </div>
                        </div>

                        <!-- Dari Tanggal -->
                        <div class="agenda-filter-col">
                            <label class="agenda-filter-label" for="agendaFilterTglDari">Dari</label>
                            <div class="agenda-input-wrapper">
                                <input type="date" name="tgl_dari" id="agendaFilterTglDari" class="agenda-filter-input"
                                    value="{{ $tglDari ?? '' }}">
                            </div>
                        </div>

                        <!-- Sampai Tanggal -->
                        <div class="agenda-filter-col">
                            <label class="agenda-filter-label" for="agendaFilterTglSampai">Sampai</label>
                            <div class="agenda-input-wrapper">
                                <input type="date" name="tgl_sampai" id="agendaFilterTglSampai"
                                    class="agenda-filter-input" value="{{ $tglSampai ?? '' }}">
                            </div>
                        </div>

                        <!-- Pencarian -->
                        <div class="agenda-filter-col">
                            <label class="agenda-filter-label" for="agendaFilterSearch">Pencarian</label>
                            <div class="agenda-search-wrapper">
                                <input type="text" name="q" id="agendaFilterSearch" class="agenda-filter-input"
                                    placeholder="Cari Event ..." value="{{ $search ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Filter -->
                    <div class="agenda-filter-actions">
                        <button type="submit" class="agenda-filter-btn-submit">
                            <i class="fa-solid fa-filter"></i>
                            <span>Terapkan Filter</span>
                        </button>
                        @if ($hasActiveFilter)
                            <a href="{{ url('/agenda') }}" class="agenda-filter-btn-reset" title="Hapus Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset Filter</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>



            <!-- Agenda Grid Container (Matching Reference Screenshot - 3 Columns Grid) -->
            <div class="agenda-page-grid">
                @forelse ($agendas as $a)
                    @php
                        $tglAwal = $a->tgl_awal ? \Carbon\Carbon::parse($a->tgl_awal) : null;
                        $tglAkhirObj = $a->tgl_akhir ? \Carbon\Carbon::parse($a->tgl_akhir) : null;

                        $dayNum = '01';
                        $monthCode = 'JAN';

                        if ($tglAwal) {
                            $dayNum = $tglAwal->format('d');
                            $monthCode = bulan_indo($tglAwal);

                            if ($tglAkhirObj && $tglAkhirObj->format('Y-m-d') !== $tglAwal->format('Y-m-d')) {
                                if ($tglAwal->format('m-Y') === $tglAkhirObj->format('m-Y')) {
                                    $dayNum = $tglAwal->format('d') . '-' . $tglAkhirObj->format('d');
                                }
                            }
                        }

                        // Format rentang tanggal awal s.d. tanggal akhir
                        $dateFormatted = \App\Helpers\DateHelper::formatRentangAgenda($a->tgl_awal, $a->tgl_akhir);

                        // Format tanggal pendek (09.01.26)
                        $dateShort = '-';
                        if ($tglAwal) {
                            $dateShort = $tglAwal->format('d.m.y');
                            if ($tglAkhirObj && $tglAkhirObj->format('Y-m-d') !== $tglAwal->format('Y-m-d')) {
                                $dateShort .= ' - ' . $tglAkhirObj->format('d.m.y');
                            }
                        }

                        // Format rentang jam awal s.d. jam akhir
                        $timeFormatted = '';
                        if ($a->jam_mulai) {
                            $jamMulai = \Carbon\Carbon::parse($a->jam_mulai)->format('H:i');
                            $timeFormatted = $jamMulai;
                            if ($a->jam_akhir) {
                                $jamAkhir = \Carbon\Carbon::parse($a->jam_akhir)->format('H:i');
                                $timeFormatted .= ' - ' . $jamAkhir;
                            }
                            $timeFormatted .= ' WITA';
                        }

                        $now = \Carbon\Carbon::now();
                        $tglAkhirVal = $tglAkhirObj
                            ? $tglAkhirObj->copy()->endOfDay()
                            : ($tglAwal
                                ? $tglAwal->copy()->endOfDay()
                                : null);

                        $statusText = 'Belum Dimulai';
                        $statusBadgeClass = 'status-upcoming-badge';

                        if ($tglAwal && $tglAkhirVal) {
                            if ($now->between($tglAwal->copy()->startOfDay(), $tglAkhirVal)) {
                                $statusText = 'Sedang Berlangsung';
                                $statusBadgeClass = 'status-active-badge';
                            } elseif ($now->gt($tglAkhirVal)) {
                                $statusText = 'Selesai';
                                $statusBadgeClass = 'status-ended-badge';
                            }
                        }
                    @endphp

                    <div class="agenda-ref-card" style="cursor: pointer;" data-title="{{ e($a->nama) }}"
                        data-status-text="{{ $statusText }}" data-status-class="{{ $statusBadgeClass }}"
                        data-date="{{ $dateFormatted }}" data-date-short="{{ $dateShort }}"
                        data-time="{{ $timeFormatted }}" data-location="{{ e($a->tempat ?? '') }}"
                        data-description="{{ e($a->deskripsi ?? '') }}" onclick="openAgendaModalFromCard(this)">
                        <!-- Left Calendar Date Badge Box -->
                        <div class="agenda-ref-date-box">
                            <div class="agenda-ref-day" style="{{ strlen($dayNum) > 2 ? 'font-size: 1.05rem;' : '' }}">
                                {{ $dayNum }}
                            </div>
                            <div class="agenda-ref-month">{{ $monthCode }}</div>
                        </div>

                        <!-- Right Content Details -->
                        <div class="agenda-ref-details">
                            <span class="agenda-ref-status {{ $statusBadgeClass }}">{{ $statusText }}</span>
                            <h3 class="agenda-ref-title">
                                <a href="javascript:void(0)"
                                    onclick="openAgendaModalFromCard(this.closest('.agenda-ref-card')); event.stopPropagation();"
                                    title="{{ $a->nama }}">
                                    {{ $a->nama }}
                                </a>
                            </h3>
                            <div class="agenda-ref-meta-row">
                                <span class="agenda-ref-meta-item" title="Tanggal Pelaksanaan">
                                    <i class="fa-regular fa-calendar text-blue"></i>
                                    <span>{{ $dateShort }}</span>
                                </span>
                                @if ($timeFormatted)
                                    <span class="agenda-ref-meta-item" title="Waktu Pelaksanaan">
                                        <i class="fa-regular fa-clock text-blue"></i>
                                        <span>{{ $timeFormatted }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="informasi-empty-state" style="grid-column: 1 / -1;">
                        <i class="fa-regular fa-calendar-xmark empty-icon"></i>
                        <h3 class="empty-title">Tidak Ada Agenda Kegiatan</h3>
                        <p class="empty-desc">Maaf, belum ada data agenda kegiatan yang sesuai dengan kriteria filter
                            pilihan Anda.</p>
                        <a href="{{ url('/agenda') }}" class="btn-outline-blue mt-3">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            <!-- Custom Pagination -->
            @if ($agendas->hasPages())
                <div class="informasi-pagination-container">
                    <div class="pagination-info-text">
                        Menampilkan {{ $agendas->firstItem() }} - {{ $agendas->lastItem() }} dari total
                        {{ $agendas->total() }}
                        data agenda
                    </div>

                    <ul class="custom-pagination-list">
                        @if ($agendas->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true"><i
                                        class="fa-solid fa-chevron-left"></i></span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $agendas->previousPageUrl() }}" class="page-link" rel="prev"
                                    aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
                            </li>
                        @endif

                        @foreach ($agendas->getUrlRange(1, $agendas->lastPage()) as $page => $url)
                            @if ($page == $agendas->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        @if ($agendas->hasMorePages())
                            <li class="page-item">
                                <a href="{{ $agendas->nextPageUrl() }}" class="page-link" rel="next"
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

    <!-- AGENDA DETAIL MODAL (MATCHING REFERENCE DESIGN) -->
    <div class="agenda-modal-overlay" id="agendaDetailModal" role="dialog" aria-modal="true"
        aria-labelledby="agendaModalTitle">
        <div class="agenda-modal-backdrop" id="agendaModalBackdrop"></div>
        <div class="agenda-modal-dialog">
            <div class="agenda-modal-card">

                <!-- Close Button (Top Right Blue Square Button) -->
                <button type="button" class="agenda-modal-close-btn" id="agendaModalCloseBtn" aria-label="Tutup Modal">
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <!-- Left Blue Accent Container -->
                <div class="agenda-accent-container">
                    <!-- Status Badge (Tetap di Atas) -->
                    <div class="agenda-status-wrap">
                        <span class="agenda-custom-badge" id="agendaModalStatusBadge">Belum Dimulai</span>
                    </div>

                    <!-- Judul Agenda di Atas Berwarna Biru -->
                    <div class="agenda-field-block">
                        <h3 class="agenda-val-title" id="agendaModalTitle">Judul Agenda Kegiatan</h3>
                    </div>

                    <!-- Mulai (Date & Time) -->
                    <div class="agenda-field-block">
                        <span class="agenda-field-title">Mulai</span>
                        <div class="agenda-meta-row">
                            <div class="agenda-meta-inline">
                                <i class="fa-regular fa-calendar agenda-icon-blue"></i>
                                <span class="agenda-val-bold" id="agendaModalDate">-</span>
                            </div>
                            <div class="agenda-meta-inline" id="agendaModalTimeWrap">
                                <i class="fa-regular fa-clock agenda-icon-blue"></i>
                                <span class="agenda-val-bold" id="agendaModalTime">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tempat (Location) -->
                    <div class="agenda-field-block" id="agendaModalLocationWrap">
                        <span class="agenda-field-title">Tempat</span>
                        <div class="agenda-meta-row">
                            <div class="agenda-meta-inline location-inline">
                                <i class="fa-solid fa-location-dot agenda-icon-blue"></i>
                                <span class="agenda-val-bold" id="agendaModalLocation">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi / Keterangan (Jika ada) -->
                    <div class="agenda-field-block agenda-desc-block" id="agendaModalDescWrap" style="display: none;">
                        <span class="agenda-field-title">Keterangan</span>
                        <div class="agenda-desc-text" id="agendaModalDescBody"></div>
                    </div>
                </div>

                <!-- Bagikan Section -->
                <div class="agenda-share-section">
                    <h4 class="agenda-share-heading">Bagikan</h4>
                    <div class="agenda-share-btn-group">
                        <!-- WhatsApp -->
                        <button type="button" class="agenda-share-btn share-whatsapp" id="shareWhatsAppBtn"
                            title="Bagikan ke WhatsApp">
                            <span class="share-icon-box"><i class="fa-brands fa-whatsapp"></i></span>
                            <span class="share-label-box">WhatsApp</span>
                        </button>

                        <!-- Facebook -->
                        <button type="button" class="agenda-share-btn share-facebook" id="shareFacebookBtn"
                            title="Bagikan ke Facebook">
                            <span class="share-icon-box"><i class="fa-brands fa-facebook-f"></i></span>
                            <span class="share-label-box">Facebook</span>
                        </button>

                        <!-- Instagram -->
                        <button type="button" class="agenda-share-btn share-instagram" id="shareInstagramBtn"
                            title="Bagikan ke Instagram">
                            <span class="share-icon-box"><i class="fa-brands fa-instagram"></i></span>
                            <span class="share-label-box">Instagram</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Toast Helper
        function showAgendaToast(msg) {
            let toast = document.getElementById('agendaShareToast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'agendaShareToast';
                toast.className = 'agenda-share-toast';
                document.body.appendChild(toast);
            }
            toast.innerHTML = `<i class="fa-solid fa-circle-check text-success me-1"></i> ${msg}`;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3200);
        }

        function openAgendaModalFromCard(cardEl) {
            if (!cardEl) return;

            const title = cardEl.getAttribute('data-title') || 'Agenda Kegiatan';
            const statusText = cardEl.getAttribute('data-status-text') || 'Belum Dimulai';
            const statusClass = cardEl.getAttribute('data-status-class') || 'status-upcoming-badge';
            const date = cardEl.getAttribute('data-date-short') || cardEl.getAttribute('data-date') || '-';
            const time = cardEl.getAttribute('data-time') || '';
            const location = cardEl.getAttribute('data-location') || '';
            const description = cardEl.getAttribute('data-description') || '';

            const modal = document.getElementById('agendaDetailModal');
            const badgeEl = document.getElementById('agendaModalStatusBadge');
            const titleEl = document.getElementById('agendaModalTitle');
            const dateEl = document.getElementById('agendaModalDate');
            const timeEl = document.getElementById('agendaModalTime');
            const timeWrap = document.getElementById('agendaModalTimeWrap');
            const locationEl = document.getElementById('agendaModalLocation');
            const locationWrap = document.getElementById('agendaModalLocationWrap');
            const descBody = document.getElementById('agendaModalDescBody');
            const descWrap = document.getElementById('agendaModalDescWrap');

            if (badgeEl) {
                badgeEl.textContent = statusText;
                badgeEl.className = 'agenda-custom-badge ' + statusClass;
            }

            if (titleEl) titleEl.textContent = title;
            if (dateEl) dateEl.textContent = date;

            if (time && time.trim() !== '') {
                if (timeEl) timeEl.textContent = time;
                if (timeWrap) timeWrap.style.display = 'inline-flex';
            } else {
                if (timeWrap) timeWrap.style.display = 'none';
            }

            if (location && location.trim() !== '') {
                if (locationEl) locationEl.textContent = location;
                if (locationWrap) locationWrap.style.display = 'flex';
            } else {
                if (locationWrap) locationWrap.style.display = 'none';
            }

            if (descBody) {
                if (description && description.trim() !== '') {
                    descBody.innerHTML = description;
                    if (descWrap) descWrap.style.display = 'flex';
                } else {
                    if (descWrap) descWrap.style.display = 'none';
                }
            }

            // Current agenda cache for sharing
            window._currentAgenda = {
                title: title,
                date: date,
                time: time,
                location: location,
                url: window.location.origin + '/agenda'
            };

            if (modal) {
                modal.classList.add('is-active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeAgendaDetailModal() {
            const modal = document.getElementById('agendaDetailModal');
            if (modal) {
                modal.classList.remove('is-active');
                document.body.style.overflow = '';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const modalCloseBtn = document.getElementById('agendaModalCloseBtn');
            const modalBackdrop = document.getElementById('agendaModalBackdrop');
            const fbBtn = document.getElementById('shareFacebookBtn');
            const waBtn = document.getElementById('shareWhatsAppBtn');
            const igBtn = document.getElementById('shareInstagramBtn');

            if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeAgendaDetailModal);
            if (modalBackdrop) modalBackdrop.addEventListener('click', closeAgendaDetailModal);

            document.addEventListener('keydown', function(e) {
                const modal = document.getElementById('agendaDetailModal');
                if (e.key === 'Escape' && modal && modal.classList.contains('is-active')) {
                    closeAgendaDetailModal();
                }
            });

            // Facebook Share
            if (fbBtn) {
                fbBtn.addEventListener('click', function() {
                    const item = window._currentAgenda || {};
                    const url = item.url || (window.location.origin + '/agenda');
                    const title = item.title || 'Agenda Balatkop-UK Prov. Kalsel';
                    const fbUrl =
                        `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}&quote=${encodeURIComponent(title + ' - Balatkop-UK Prov. Kalsel')}`;
                    window.open(fbUrl, '_blank', 'width=620,height=520,scrollbars=yes,resizable=yes');
                });
            }

            // WhatsApp Share
            if (waBtn) {
                waBtn.addEventListener('click', function() {
                    const item = window._currentAgenda || {};
                    const title = item.title || 'Agenda Balatkop-UK Prov. Kalsel';
                    const date = item.date || '';
                    const time = item.time || '';
                    const loc = item.location || '';
                    const url = item.url || (window.location.origin + '/agenda');

                    let msg = `*${title}*\n`;
                    if (date && date !== '-') msg += `📅 *Tanggal:* ${date}\n`;
                    if (time) msg += `⏰ *Waktu:* ${time}\n`;
                    if (loc) msg += `📍 *Tempat:* ${loc}\n`;
                    msg += `\nInformasi Agenda Balatkop-UK Prov. Kalsel:\n${url}`;

                    const waUrl = `https://api.whatsapp.com/send?text=${encodeURIComponent(msg)}`;
                    window.open(waUrl, '_blank');
                });
            }

            // Instagram Share
            if (igBtn) {
                igBtn.addEventListener('click', function() {
                    const item = window._currentAgenda || {};
                    const title = item.title || 'Agenda Balatkop-UK Prov. Kalsel';
                    const date = item.date || '';
                    const time = item.time || '';
                    const loc = item.location || '';
                    const url = item.url || (window.location.origin + '/agenda');

                    let copyText = `${title}\n`;
                    if (date && date !== '-') copyText += `Tanggal: ${date}\n`;
                    if (time) copyText += `Waktu: ${time}\n`;
                    if (loc) copyText += `Tempat: ${loc}\n`;
                    copyText += `Tautan: ${url}`;

                    if (navigator.share) {
                        navigator.share({
                            title: title,
                            text: copyText,
                            url: url
                        }).catch(() => {});
                    } else {
                        if (navigator.clipboard) {
                            navigator.clipboard.writeText(copyText).then(() => {
                                showAgendaToast(
                                    'Informasi & link agenda disalin! Membuka Instagram...');
                                setTimeout(() => {
                                    window.open('https://www.instagram.com/', '_blank');
                                }, 800);
                            }).catch(() => {
                                window.open('https://www.instagram.com/', '_blank');
                            });
                        } else {
                            window.open('https://www.instagram.com/', '_blank');
                        }
                    }
                });
            }

            // Inline Filter Toggle (Muncul di Bawah Tombol Filter)
            const filterToggle = document.getElementById('informasiFilterToggle');
            const filterCollapse = document.getElementById('agendaFilterCollapse');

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
