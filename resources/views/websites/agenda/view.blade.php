@extends('layouts.websites')

@section('title', 'Jadwal Pelatihan')

@section('content')

    <!-- PAGE BANNER / BREADCRUMB HEADER -->
    <div class="profile-page-banner"
        style="background-image: url('{{ asset('storage/profileweb/' . $tentang->firstWhere('status', 'file')?->keterangan) }}');">
        <div class="profile-banner-overlay"></div>
        <div class="profile-banner-container">
            <div class="profile-breadcrumb">
                <a href="{{ url('/') }}">BERANDA</a>
                <span class="separator">/</span>
                <span class="current">JADWAL PELATIHAN</span>
            </div>
            <h1 class="profile-banner-title">Jadwal Pelatihan</h1>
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
                        Jadwal Pelatihan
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
                                    placeholder="Cari Jadwal Pelatihan ..." value="{{ $search ?? '' }}">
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



            @php
                $nowWita = \Carbon\Carbon::now('Asia/Makassar');
                $todayWitaStr = $nowWita->format('Y-m-d');

                $calendarItems = ($calendarAgendas ?? collect())->map(function ($ca) use ($nowWita) {
                    $cAwal = $ca->tgl_awal ? \Carbon\Carbon::parse($ca->tgl_awal) : null;
                    $cAkhir = $ca->tgl_akhir ? \Carbon\Carbon::parse($ca->tgl_akhir) : null;
                    $cAkhirVal = $cAkhir ? $cAkhir->copy()->endOfDay() : ($cAwal ? $cAwal->copy()->endOfDay() : null);

                    $cStatusText = 'Belum Dimulai';
                    $cStatusClass = 'status-upcoming-badge';
                    if ($cAwal && $cAkhirVal) {
                        if ($nowWita->between($cAwal->copy()->startOfDay(), $cAkhirVal)) {
                            $cStatusText = 'Sedang Berlangsung';
                            $cStatusClass = 'status-active-badge';
                        } elseif ($nowWita->gt($cAkhirVal)) {
                            $cStatusText = 'Selesai';
                            $cStatusClass = 'status-ended-badge';
                        }
                    }

                    $cDateWithDay = \App\Helpers\DateHelper::formatAgendaDenganHari($ca->tgl_awal, $ca->tgl_akhir);

                    $cTime = '';
                    if ($ca->jam_mulai) {
                        $cTime = \Carbon\Carbon::parse($ca->jam_mulai)->format('H:i');
                        if ($ca->jam_akhir) {
                            $cTime .= ' - ' . \Carbon\Carbon::parse($ca->jam_akhir)->format('H:i');
                        }
                        $cTime .= ' WITA';
                    }

                    return [
                        'id' => $ca->id_agenda,
                        'title' => $ca->nama,
                        'start' => $cAwal ? $cAwal->format('Y-m-d') : null,
                        'end' => ($cAkhir ?? $cAwal) ? ($cAkhir ?? $cAwal)->format('Y-m-d') : null,
                        'date' => $cDateWithDay,
                        'time' => $cTime,
                        'location' => $ca->tempat ?? '',
                        'description' => $ca->deskripsi ?? '',
                        'statusText' => $cStatusText,
                        'statusClass' => $cStatusClass,
                    ];
                })->values();

                // Kalender kiri otomatis menampilkan tanggal & bulan yang sedang berjalan (WITA)
                $initialCalDate = $todayWitaStr;

                // Kelompokkan item linimasa per Bulan & Tahun
                $groupedAgendas = $agendas->getCollection()->groupBy(function ($item) {
                    if (!$item->tgl_awal) {
                        return 'Lainnya';
                    }
                    $dt = \Carbon\Carbon::parse($item->tgl_awal);
                    return bulan_indo_full($dt) . ' ' . $dt->format('Y');
                });
            @endphp

            <!-- KONSEP SPLIT: KALENDER MINI + LINIMASA AGENDA -->
            <div class="agenda-concept-layout">
                <!-- Kolom Kiri: Kalender Mini Interaktif -->
                <aside class="agenda-calendar-aside">
                    <div class="agenda-calendar-card" id="agendaMiniCalendar">
                        <div class="agenda-cal-header">
                            <button type="button" class="agenda-cal-btn" id="agendaCalPrev" title="Bulan Sebelumnya" aria-label="Bulan Sebelumnya">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <h3 class="agenda-cal-month-title" id="agendaCalMonthLabel">-</h3>
                            <button type="button" class="agenda-cal-btn" id="agendaCalNext" title="Bulan Berikutnya" aria-label="Bulan Berikutnya">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>

                        <div class="agenda-cal-weekdays">
                            <span>Min</span>
                            <span>Sen</span>
                            <span>Sel</span>
                            <span>Rab</span>
                            <span>Kam</span>
                            <span>Jum</span>
                            <span>Sab</span>
                        </div>

                        <div class="agenda-cal-days" id="agendaCalDaysGrid"></div>

                        <div class="agenda-day-preview" id="agendaDayPreview" style="display: none;">
                            <div class="agenda-day-preview-head">
                                <span class="agenda-day-preview-date" id="agendaDayPreviewTitle">-</span>
                                <button type="button" class="agenda-day-preview-clear" id="agendaDayPreviewClear">Tutup</button>
                            </div>
                            <div class="agenda-day-preview-list" id="agendaDayPreviewList"></div>
                        </div>
                    </div>
                </aside>

                <!-- Kolom Kanan: Linimasa Agenda Terkelompok per Bulan -->
                <div class="agenda-timeline-main">
                    @forelse ($groupedAgendas as $monthLabel => $itemsInMonth)
                        <div class="agenda-month-group">
                            <div class="agenda-month-heading">
                                <div class="agenda-month-heading-left">
                                    <i class="fa-regular fa-calendar text-blue"></i>
                                    <h3 class="agenda-month-heading-title">{{ $monthLabel }}</h3>
                                </div>
                            </div>

                            <div class="agenda-timeline-rail">
                                @foreach ($itemsInMonth as $a)
                                    @php
                                        $tglAwal = $a->tgl_awal ? \Carbon\Carbon::parse($a->tgl_awal) : null;
                                        $tglAkhirObj = $a->tgl_akhir ? \Carbon\Carbon::parse($a->tgl_akhir) : null;

                                        $dayNum = '01';
                                        $monthCode = 'JAN';
                                        $durasiHari = '1 Hari';

                                        if ($tglAwal) {
                                            $dayNum = $tglAwal->format('d');
                                            $monthCode = bulan_indo($tglAwal);

                                            if ($tglAkhirObj && $tglAkhirObj->format('Y-m-d') !== $tglAwal->format('Y-m-d')) {
                                                if ($tglAwal->format('m-Y') === $tglAkhirObj->format('m-Y')) {
                                                    $dayNum = $tglAwal->format('d') . '-' . $tglAkhirObj->format('d');
                                                }
                                                $diffDays = $tglAwal->copy()->startOfDay()->diffInDays($tglAkhirObj->copy()->startOfDay()) + 1;
                                                $durasiHari = $diffDays . ' Hari';
                                            }
                                        }

                                        $dateWithDay = \App\Helpers\DateHelper::formatAgendaDenganHari($a->tgl_awal, $a->tgl_akhir);

                                        $dateShort = '-';
                                        if ($tglAwal) {
                                            $dateShort = $tglAwal->format('d.m.y');
                                            if ($tglAkhirObj && $tglAkhirObj->format('Y-m-d') !== $tglAwal->format('Y-m-d')) {
                                                $dateShort .= ' - ' . $tglAkhirObj->format('d.m.y');
                                            }
                                        }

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

                                        $tglAkhirVal = $tglAkhirObj
                                            ? $tglAkhirObj->copy()->endOfDay()
                                            : ($tglAwal ? $tglAwal->copy()->endOfDay() : null);

                                        $statusText = 'Belum Dimulai';
                                        $statusBadgeClass = 'status-upcoming-badge';
                                        $nodeClass = '';

                                        if ($tglAwal && $tglAkhirVal) {
                                            if ($nowWita->between($tglAwal->copy()->startOfDay(), $tglAkhirVal)) {
                                                $statusText = 'Sedang Berlangsung';
                                                $statusBadgeClass = 'status-active-badge';
                                                $nodeClass = 'status-active-node';
                                            } elseif ($nowWita->gt($tglAkhirVal)) {
                                                $statusText = 'Selesai';
                                                $statusBadgeClass = 'status-ended-badge';
                                                $nodeClass = 'status-ended-node';
                                            }
                                        }

                                        $excerpt = trim(strip_tags($a->deskripsi ?? ''));
                                    @endphp

                                    <div class="agenda-timeline-item">
                                        <div class="agenda-tl-card"
                                            data-title="{{ e($a->nama) }}"
                                            data-status-text="{{ $statusText }}"
                                            data-status-class="{{ $statusBadgeClass }}"
                                            data-date="{{ $dateWithDay }}"
                                            data-time="{{ $timeFormatted }}"
                                            data-location="{{ e($a->tempat ?? '') }}"
                                            data-description="{{ e($a->deskripsi ?? '') }}"
                                            onclick="openAgendaModalFromCard(this)">

                                            <div class="agenda-tl-date-col">
                                                <div class="agenda-tl-date-box">
                                                    <div class="agenda-tl-day {{ strlen($dayNum) > 2 ? 'is-range' : '' }}">
                                                        {{ $dayNum }}
                                                    </div>
                                                    <div class="agenda-tl-month">{{ $monthCode }}</div>
                                                </div>
                                                <span class="agenda-tl-duration">{{ $durasiHari }}</span>
                                            </div>

                                            <div class="agenda-tl-body">
                                                <div class="agenda-tl-top">
                                                    <div class="agenda-tl-top-left">
                                                        <span class="agenda-ref-status mb-0 {{ $statusBadgeClass }}">{{ $statusText }}</span>
                                                    </div>
                                                </div>

                                                <h3 class="agenda-tl-title">{{ $a->nama }}</h3>

                                                @if ($excerpt !== '')
                                                    <p class="agenda-tl-desc">{{ \Illuminate\Support\Str::limit($excerpt, 130) }}</p>
                                                @endif

                                                <div class="agenda-tl-meta-row">
                                                    <span class="agenda-tl-meta-item" title="Tanggal Pelaksanaan">
                                                        <i class="fa-regular fa-calendar"></i>
                                                        <span>{{ $dateShort }}</span>
                                                    </span>
                                                    @if ($timeFormatted)
                                                        <span class="agenda-tl-meta-item" title="Waktu Pelaksanaan">
                                                            <i class="fa-regular fa-clock"></i>
                                                            <span>{{ $timeFormatted }}</span>
                                                        </span>
                                                    @endif
                                                    @if (!empty($a->tempat))
                                                        <span class="agenda-tl-meta-item" title="Lokasi">
                                                            <i class="fa-solid fa-location-dot"></i>
                                                            <span>{{ $a->tempat }}</span>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="informasi-empty-state">
                            <i class="fa-regular fa-calendar-xmark empty-icon"></i>
                            <h3 class="empty-title">Tidak Ada Jadwal Pelatihan</h3>
                            <p class="empty-desc">Maaf, belum ada data jadwal pelatihan yang sesuai dengan kriteria filter pilihan Anda.</p>
                            <a href="{{ url('/agenda') }}" class="btn-outline-blue mt-3">Reset Filter</a>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Custom Pagination -->
            @if ($agendas->hasPages())
                <div class="informasi-pagination-container">
                    <div class="pagination-info-text">
                        Menampilkan {{ $agendas->firstItem() }} - {{ $agendas->lastItem() }} dari total
                        {{ $agendas->total() }}
                        jadwal pelatihan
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

                        @php
                            $curPage = $agendas->currentPage();
                            $lastPage = $agendas->lastPage();
                            $pageNumbers = [];

                            if ($lastPage <= 7) {
                                $pageNumbers = range(1, $lastPage);
                            } else {
                                $pageNumbers[] = 1;
                                if ($curPage > 3) {
                                    $pageNumbers[] = '...';
                                }
                                for ($p = max(2, $curPage - 1); $p <= min($lastPage - 1, $curPage + 1); $p++) {
                                    $pageNumbers[] = $p;
                                }
                                if ($curPage < $lastPage - 2) {
                                    $pageNumbers[] = '...';
                                }
                                $pageNumbers[] = $lastPage;
                            }
                        @endphp

                        @foreach ($pageNumbers as $page)
                            @if ($page === '...')
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @elseif ($page == $curPage)
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $agendas->url($page) }}" class="page-link">{{ $page }}</a>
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

                    <!-- Judul Jadwal di Atas Berwarna Biru -->
                    <div class="agenda-field-block">
                        <h3 class="agenda-val-title" id="agendaModalTitle">Judul Jadwal Pelatihan</h3>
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

        function openAgendaModalFromData(item) {
            if (!item) return;

            const title = item.title || 'Jadwal Pelatihan';
            const statusText = item.statusText || 'Belum Dimulai';
            const statusClass = item.statusClass || 'status-upcoming-badge';
            const date = item.date || '-';
            const time = item.time || '';
            const location = item.location || '';
            const description = item.description || '';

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

        function openAgendaModalFromCard(cardEl) {
            if (!cardEl) return;
            openAgendaModalFromData({
                title: cardEl.getAttribute('data-title') || 'Jadwal Pelatihan',
                statusText: cardEl.getAttribute('data-status-text') || 'Belum Dimulai',
                statusClass: cardEl.getAttribute('data-status-class') || 'status-upcoming-badge',
                date: cardEl.getAttribute('data-date') || '-',
                time: cardEl.getAttribute('data-time') || '',
                location: cardEl.getAttribute('data-location') || '',
                description: cardEl.getAttribute('data-description') || ''
            });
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
                    const title = item.title || 'Jadwal Pelatihan Balatkop-UK Prov. Kalsel';
                    const fbUrl =
                        `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}&quote=${encodeURIComponent(title + ' - Balatkop-UK Prov. Kalsel')}`;
                    window.open(fbUrl, '_blank', 'width=620,height=520,scrollbars=yes,resizable=yes');
                });
            }

            // WhatsApp Share
            if (waBtn) {
                waBtn.addEventListener('click', function() {
                    const item = window._currentAgenda || {};
                    const title = item.title || 'Jadwal Pelatihan Balatkop-UK Prov. Kalsel';
                    const date = item.date || '';
                    const time = item.time || '';
                    const loc = item.location || '';
                    const url = item.url || (window.location.origin + '/agenda');

                    let msg = `*${title}*\n`;
                    if (date && date !== '-') msg += `📅 *Tanggal:* ${date}\n`;
                    if (time) msg += `⏰ *Waktu:* ${time}\n`;
                    if (loc) msg += `📍 *Tempat:* ${loc}\n`;
                    msg += `\nInformasi Jadwal Pelatihan Balatkop-UK Prov. Kalsel:\n${url}`;

                    const waUrl = `https://api.whatsapp.com/send?text=${encodeURIComponent(msg)}`;
                    window.open(waUrl, '_blank');
                });
            }

            // Instagram Share
            if (igBtn) {
                igBtn.addEventListener('click', function() {
                    const item = window._currentAgenda || {};
                    const title = item.title || 'Jadwal Pelatihan Balatkop-UK Prov. Kalsel';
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
                                    'Informasi & link jadwal pelatihan disalin! Membuka Instagram...');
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

            // Kalender Mini Interaktif
            (function initAgendaMiniCalendar() {
                const events = @json($calendarItems);
                const todayIso = @json($todayWitaStr);
                const initialIso = @json($initialCalDate);

                const monthNames = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                const monthLabelEl = document.getElementById('agendaCalMonthLabel');
                const daysGridEl = document.getElementById('agendaCalDaysGrid');
                const prevBtn = document.getElementById('agendaCalPrev');
                const nextBtn = document.getElementById('agendaCalNext');
                const previewWrap = document.getElementById('agendaDayPreview');
                const previewTitle = document.getElementById('agendaDayPreviewTitle');
                const previewList = document.getElementById('agendaDayPreviewList');
                const previewClear = document.getElementById('agendaDayPreviewClear');

                if (!monthLabelEl || !daysGridEl) return;

                function parseIsoParts(iso) {
                    const p = (iso || todayIso).split('-').map(Number);
                    return { y: p[0], m: p[1] - 1, d: p[2] };
                }

                function toIso(y, m, d) {
                    const mm = String(m + 1).padStart(2, '0');
                    const dd = String(d).padStart(2, '0');
                    return `${y}-${mm}-${dd}`;
                }

                function eventsForIso(iso) {
                    return events.filter(ev => ev.start && iso >= ev.start && iso <= (ev.end || ev.start));
                }

                const initParts = parseIsoParts(initialIso);
                let viewYear = initParts.y;
                let viewMonth = initParts.m;
                let selectedIso = todayIso;

                function renderDayPreview(iso) {
                    if (!previewWrap || !previewTitle || !previewList) return;
                    const p = parseIsoParts(iso);
                    previewTitle.textContent = `${p.d} ${monthNames[p.m]} ${p.y}`;

                    previewList.innerHTML = '';
                    const dayEvents = eventsForIso(iso);

                    if (dayEvents.length === 0) {
                        const emptyP = document.createElement('p');
                        emptyP.className = 'agenda-day-preview-empty';
                        emptyP.textContent = 'Tidak ada jadwal pelatihan pada tanggal ini.';
                        previewList.appendChild(emptyP);
                    } else {
                        dayEvents.forEach(ev => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'agenda-day-preview-item';

                            const titleSpan = document.createElement('span');
                            titleSpan.className = 'agenda-day-preview-title';
                            titleSpan.textContent = ev.title;

                            const metaSpan = document.createElement('span');
                            metaSpan.className = 'agenda-day-preview-meta';
                            metaSpan.textContent = [ev.time, ev.location].filter(Boolean).join(' • ') || ev.statusText;

                            btn.appendChild(titleSpan);
                            btn.appendChild(metaSpan);
                            btn.addEventListener('click', () => openAgendaModalFromData(ev));
                            previewList.appendChild(btn);
                        });
                    }

                    previewWrap.style.display = 'block';
                }

                function renderCalendar() {
                    monthLabelEl.textContent = `${monthNames[viewMonth]} ${viewYear}`;
                    daysGridEl.innerHTML = '';

                    const firstDayWeekday = new Date(viewYear, viewMonth, 1).getDay();
                    const totalDays = new Date(viewYear, viewMonth + 1, 0).getDate();

                    for (let i = 0; i < firstDayWeekday; i++) {
                        const emptyCell = document.createElement('span');
                        emptyCell.className = 'agenda-cal-day is-empty';
                        daysGridEl.appendChild(emptyCell);
                    }

                    for (let d = 1; d <= totalDays; d++) {
                        const iso = toIso(viewYear, viewMonth, d);
                        const dayEvents = eventsForIso(iso);
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'agenda-cal-day';
                        if (iso === todayIso) btn.classList.add('is-today');
                        if (dayEvents.length > 0) btn.classList.add('has-event');
                        if (iso === selectedIso) btn.classList.add('is-selected');

                        const numSpan = document.createElement('span');
                        numSpan.textContent = String(d);
                        btn.appendChild(numSpan);

                        if (dayEvents.length > 0) {
                            const dot = document.createElement('span');
                            dot.className = 'agenda-cal-dot';
                            btn.appendChild(dot);
                            btn.title = `${dayEvents.length} kegiatan`;
                        }

                        btn.addEventListener('click', () => {
                            selectedIso = iso;
                            renderCalendar();
                            renderDayPreview(iso);
                        });

                        daysGridEl.appendChild(btn);
                    }
                }

                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        viewMonth--;
                        if (viewMonth < 0) {
                            viewMonth = 11;
                            viewYear--;
                        }
                        renderCalendar();
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        viewMonth++;
                        if (viewMonth > 11) {
                            viewMonth = 0;
                            viewYear++;
                        }
                        renderCalendar();
                    });
                }

                if (previewClear) {
                    previewClear.addEventListener('click', () => {
                        selectedIso = null;
                        if (previewWrap) previewWrap.style.display = 'none';
                        renderCalendar();
                    });
                }

                renderCalendar();
                renderDayPreview(todayIso);
            })();
        });
    </script>
@endpush
