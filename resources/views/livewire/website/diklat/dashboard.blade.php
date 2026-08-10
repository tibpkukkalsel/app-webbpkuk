<div class="gis-wrapper">
    <!-- HERO TITLE & SUBTITLE -->
    <div class="gis-header-box mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <span class="gis-subtitle-badge mb-2">
                    <i class="fa-solid fa-bar-chart"></i> Dashboard
                </span>
                <h2 class="gis-main-title mb-1">
                    Sistem Informasi Target & Realisasi Diklat
                </h2>
                <p class="gis-main-desc mb-0">
                    Balai Pelatihan Koperasi dan Usaha Kecil Provinsi Kalimantan Selatan
                </p>
            </div>
        </div>
    </div>

    <!-- FILTER BAR CARD -->
    <div class="gis-filter-card mb-4">
        <div class="gis-filter-grid {{ $filterTahun || $filterJenisSdm || $selectedWilayahId ? 'mb-3' : '' }}">
            <div class="gis-filter-item">
                <label class="gis-filter-label"><i class="fa-regular fa-calendar me-1"></i> Filter Tahun <span
                        class="text-danger">*</span></label>
                <select class="gis-filter-select" wire:model.live="filterTahun">
                    <option value="">-- Pilih Tahun --</option>
                    @foreach ($tahunOptions as $th)
                        <option value="{{ $th }}">Tahun {{ $th }}</option>
                    @endforeach
                </select>
            </div>

            <div class="gis-filter-item">
                <label class="gis-filter-label"><i class="fa-solid fa-users-gear me-1"></i> Filter Kategori SDM</label>
                <select class="gis-filter-select" wire:model.live="filterJenisSdm"
                    {{ !$filterTahun ? 'disabled' : '' }}>
                    <option value="">Semua SDM (Koperasi & UMKM)</option>
                    <option value="sdm_koperasi">SDM Koperasi</option>
                    <option value="sdm_umkm">SDM UMKM</option>
                </select>
            </div>
        </div>

        @if ($filterTahun || $filterJenisSdm || $selectedWilayahId)
            <div class="gis-filter-actions pt-3 border-top d-flex justify-content-end align-items-center gap-2">
                <span class="text-muted small"><i class="fa-solid fa-filter me-1"></i> Filter aktif</span>
                <button type="button" class="gis-btn-outline" wire:click="resetFilters">
                    <i class="fa-solid fa-arrow-rotate-left me-1"></i> Reset Filter Data
                </button>
            </div>
        @endif
    </div>

    @if ($filterTahun)
        @php
            $pctOverall = $totalTargetPeserta > 0 ? round(($totalPeserta / $totalTargetPeserta) * 100, 1) : 0;
        @endphp

        <!-- 3 SUMMARY KPI STATS CARDS -->
        <div class="row g-3 mb-4">
            <!-- 1. Target / Kuota -->
            <div class="col-md-4">
                <div class="gis-kpi-card card-amber">
                    <div class="gis-kpi-icon-box">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <div class="gis-kpi-info">
                        <span class="gis-kpi-label">Target Kuota Peserta</span>
                        <h3 class="gis-kpi-value">{{ number_format($totalTargetPeserta) }}</h3>
                        <span class="gis-kpi-badge">Kuota APBD T.A. {{ $filterTahun }}</span>
                    </div>
                </div>
            </div>

            <!-- 2. Realisasi -->
            <div class="col-md-4">
                <div class="gis-kpi-card card-green">
                    <div class="gis-kpi-icon-box">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div class="gis-kpi-info">
                        <span class="gis-kpi-label">Realisasi Peserta</span>
                        <h3 class="gis-kpi-value">{{ number_format($totalPeserta) }}</h3>
                        <span class="gis-kpi-badge">Peserta Terlatih T.A. {{ $filterTahun }}</span>
                    </div>
                </div>
            </div>

            <!-- 3. Persentase Capaian -->
            <div class="col-md-4">
                <div class="gis-kpi-card card-blue">
                    <div class="gis-kpi-icon-box">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div class="gis-kpi-info">
                        <span class="gis-kpi-label">Persentase Capaian</span>
                        <h3 class="gis-kpi-value">{{ number_format($pctOverall, 1, ',', '.') }}%</h3>
                        <span class="gis-kpi-badge">Tingkat Realisasi Target</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- PENJELASAN MAKNA INDIKATOR CARD (INFO GUIDE BOX) -->
        <div class="gis-info-guide-card mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="fa-solid fa-circle-info text-primary fs-5"></i>
                <h6 class="fw-bold text-dark mb-0">Penjelasan Indikator Dashboard Target & Realisasi T.A. {{ $filterTahun }}
                </h6>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="gis-info-guide-item h-100">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge-dot bg-amber"></span>
                            <strong class="text-dark small">Target / Kuota Peserta</strong>
                        </div>
                        <p class="gis-info-guide-desc mb-0">
                            Jumlah alokasi kuota peserta diklat yang direncanakan dan didanai oleh anggaran APBD pada T.A. {{ $filterTahun }}.
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="gis-info-guide-item h-100">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge-dot bg-green"></span>
                            <strong class="text-dark small">Realisasi Peserta Terlatih</strong>
                        </div>
                        <p class="gis-info-guide-desc mb-0">
                            Jumlah aktual peserta yang telah selesai mengikuti pelatihan Balatkop-UK Kalsel pada T.A. {{ $filterTahun }}.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TARGET TABLE SECTION -->
        <div class="gis-detail-card mb-4" wire:key="target-table-top-{{ $filterTahun }}">
            <div class="gis-summary-matrix-card">
                <div class="gis-summary-header mb-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-3 py-1">
                            <div
                                class="rounded-circle p-2 bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-bullseye fs-2"></i>
                            </div>
                            <div>
                                <h3 class="fw-extrabold text-dark mb-1"
                                    style="font-size: 1.85rem; font-weight: 800; letter-spacing: -0.5px;">Target Diklat
                                    T.A. {{ $filterTahun }}</h3>
                                <span
                                    class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1 rounded-pill fw-semibold fs-2">
                                    Alokasi Kuota Diklat Resmi APBD
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="gis-matrix-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>Judul Pendidikan dan Pelatihan</th>
                                <th style="width: 150px;" class="text-center">Kategori SDM</th>
                                <th style="width: 200px;" class="text-center">Target Kuota</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($targetList as $idx => $tRow)
                                <tr>
                                    <td class="text-center font-monospace fw-bold text-muted">{{ $idx + 1 }}</td>
                                    <td>
                                        <strong class="text-dark">{{ $tRow['nama_diklat'] }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge {{ $tRow['jenis_sdm'] === 'sdm_koperasi' ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-success-subtle text-success border-success-subtle' }}"
                                            style="font-size: 0.68rem; font-weight: 600; padding: 3px 8px; border-radius: 6px; text-transform: uppercase;">
                                            {{ $tRow['jenis_sdm'] === 'sdm_koperasi' ? 'SDM Koperasi' : 'SDM UMKM' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-bold text-warning fs-6">
                                            <i class="fa-solid fa-users me-1"></i>{{ number_format($tRow['target']) }}
                                            Orang
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Belum ada data target kuota peserta diklat untuk Tahun {{ $filterTahun }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($targetList->count() > 0)
                            <tfoot>
                                <tr class="fw-bold bg-light">
                                    <td colspan="3" class="text-end text-dark pe-3">TOTAL TARGET KUOTA PESERTA T.A.
                                        {{ $filterTahun }}:</td>
                                    <td class="text-center text-warning fs-6">
                                        {{ number_format($targetList->sum('target')) }} Orang
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <!-- CAPAIAN TARGET DIKLAT (PREMIUM CARD WITH PROGRESS BAR) -->
        <div class="gis-detail-card mb-4" wire:key="capaian-target-card-{{ $filterTahun }}">
            <div class="gis-capaian-hero-card">
                @php
                    $targetCount = $totalTargetPeserta;
                    $realisasiCount = $totalPeserta;
                    $pctVal = $targetCount > 0 ? round(($realisasiCount / $targetCount) * 100, 1) : 0;
                    $sisaTarget = max(0, $targetCount - $realisasiCount);
                    $fillWidth = min(100, max(0, $pctVal));
                @endphp

                <!-- HEADER WITH ICON & STATUS BADGE -->
                <div class="gis-capaian-hero-header mb-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="gis-icon-circle-badge bg-primary bg-opacity-10 text-primary">
                                <i class="fa-solid fa-bullseye"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold text-dark mb-0">Progres Capaian Target Diklat</h5>
                                <small class="text-muted">Progres realisasi peserta terhadap target kuota T.A. {{ $filterTahun }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MAIN BLOCK: RATIO NUMBER & PROGRESS BAR -->
                <div class="gis-capaian-main-block text-center py-2" style="max-width: 620px; margin: 0 auto;">
                    <div class="gis-capaian-ratio-value mb-2 text-center">
                        <span class="text-success fw-extrabold">{{ number_format($realisasiCount, 0, ',', '.') }}</span>
                        <span class="text-muted mx-1 fs-3">/</span>
                        <span class="text-warning fw-bold">{{ number_format($targetCount, 0, ',', '.') }}</span>
                        <span class="text-muted small ms-2 fw-semibold">Peserta Terlatih</span>
                    </div>

                    <div class="d-flex align-items-center gap-3 my-3">
                        <div class="gis-progress-track-line flex-grow-1">
                            <div class="gis-progress-bar-line {{ $pctVal >= 100 ? 'gradient-success' : ($pctVal >= 50 ? 'gradient-primary' : ($pctVal > 0 ? 'gradient-amber' : 'gradient-muted')) }}"
                                style="width: {{ $fillWidth }}%;">
                                <span class="gis-bar-shimmer"></span>
                            </div>
                        </div>
                        <span class="gis-pct-badge {{ $pctVal >= 100 ? 'pct-success' : ($pctVal > 0 ? 'pct-primary' : 'pct-muted') }}">
                            {{ number_format($pctVal, 1, ',', '.') }}%
                        </span>
                    </div>

                    <div class="gis-capaian-sisa-pill mt-3">
                        <i class="fa-solid fa-user-clock text-warning me-1"></i>
                        Sisa target: <strong class="text-dark ms-1">{{ number_format($sisaTarget, 0, ',', '.') }} Peserta</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- UNIFIED MAP & SEBARAN WILAYAH CARD -->
        <div class="gis-detail-card mb-4" wire:key="statistik-map-card-{{ $filterTahun }}">
            <div class="gis-summary-header mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="gis-icon-circle-badge bg-primary bg-opacity-10 text-primary">
                            <i class="fa-solid fa-earth-asia"></i>
                        </span>
                        <div>
                            <h3 class="fw-bold text-dark mb-1" style="font-size: 1.35rem;">Peta Sebaran Target & Realisasi Per Wilayah</h3>
                            <small class="text-muted">Data Kuota Target APBD dan Realisasi Peserta di 13 Kabupaten/Kota T.A. {{ $filterTahun }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MAP CONTAINER & REGION SIDEBAR -->
            <div class="gis-map-row mb-4">
                <!-- GIS LEAFLET MAP COL -->
                <div class="gis-map-col">
                    <div class="gis-map-wrapper">
                        <div class="gis-map-header">
                            <div class="gis-flex-center gap-2">
                                <i class="fa-solid fa-map-location-dot text-primary"></i>
                                <span class="fw-bold text-dark">Peta Kalimantan Selatan</span>
                            </div>
                            <small class="text-muted"><i class="fa-solid fa-hand-pointer me-1"></i> Klik lokasi untuk melihat rincian</small>
                        </div>
                        <div id="gisMap" class="gis-map-container" wire:ignore></div>
                    </div>
                </div>

                <!-- REGION QUICK SELECTOR SIDEBAR -->
                <div class="gis-sidebar-col">
                    <div class="gis-region-sidebar">
                        <div class="gis-sidebar-header">
                            <h5 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-list-check text-primary me-1"></i> 13 Kab/Kota Prov. Kalsel</h5>
                            <p class="small text-muted mb-0">Pilih salah satu wilayah untuk melihat rincian</p>
                        </div>

                        <div class="gis-region-list">
                            @foreach ($mapData as $m)
                                <div class="gis-region-item {{ $selectedWilayahId == $m['id_wilayah'] ? 'active' : '' }}"
                                    wire:click="selectWilayah({{ $m['id_wilayah'] }})">
                                    <div class="gis-region-item-top mb-1">
                                        <span class="gis-region-name">{{ $m['nama'] }}</span>
                                    </div>
                                    <div class="gis-region-stats-grid" style="grid-template-columns: 1fr 1fr;">
                                        <div class="stat-badge stat-amber">
                                            <span class="stat-label">Target</span>
                                            <span class="stat-val">{{ number_format($m['target']) }}</span>
                                        </div>
                                        <div class="stat-badge stat-green">
                                            <span class="stat-label">Realisasi</span>
                                            <span class="stat-val">{{ number_format($m['realisasi']) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- SELECTED REGION DETAILED BREAKDOWN SECTION -->
            <div id="regionDetailSection" class="pt-4 border-top">
                @if ($selectedWilayah)
                    <div class="gis-summary-matrix-card mb-4" wire:key="detail-{{ $selectedWilayah->id_wilayah }}">
                        <div class="gis-detail-header-row mb-4">
                            <div class="gis-detail-title-wrap">
                                <div class="gis-region-icon-circle">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <div class="gis-detail-meta">
                                        <span class="gis-badge badge-blue-pill">
                                            {{ ucfirst($selectedWilayah->jenis) }}
                                        </span>
                                    </div>
                                    <h3 class="gis-detail-title mb-1">{{ $selectedWilayah->nama }}</h3>
                                </div>
                            </div>
                            <button type="button" class="gis-btn-close"
                                wire:click="selectWilayah({{ $selectedWilayah->id_wilayah }})">
                                <i class="fa-solid fa-xmark"></i> Tutup Rincian
                            </button>
                        </div>

                        <div class="gis-summary-header mb-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-table text-primary fs-5"></i>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-0">Rincian Target & Realisasi Wilayah {{ $selectedWilayah->nama }}</h5>
                                        <small class="text-muted">Target kuota peserta dan realisasi peserta T.A. {{ $filterTahun }}</small>
                                    </div>
                                </div>
                                <span class="gis-badge badge-blue-pill">
                                    <i class="fa-regular fa-calendar me-1"></i> Tahun {{ $filterTahun }}
                                </span>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="gis-matrix-table">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;" class="text-center">No</th>
                                        <th>Nama Program Pelatihan / Judul Diklat</th>
                                        <th style="width: 150px;" class="text-center">Kategori SDM</th>
                                        <th style="width: 160px;" class="text-center">Target / Kuota</th>
                                        <th style="width: 160px;" class="text-center">Realisasi (Orang)</th>
                                        <th style="width: 160px;" class="text-center">Capaian Target</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($selectedSummaryTable as $idx => $row)
                                        <tr>
                                            <td class="text-center font-monospace fw-bold text-muted">{{ $idx + 1 }}</td>
                                            <td>
                                                <strong class="text-dark">{{ $row['nama_diklat'] }}</strong>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge {{ $row['jenis_sdm'] === 'sdm_koperasi' ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-success-subtle text-success border-success-subtle' }}"
                                                    style="font-size: 0.68rem; font-weight: 600; padding: 3px 8px; border-radius: 6px; text-transform: uppercase;">
                                                    {{ $row['jenis_sdm'] === 'sdm_koperasi' ? 'SDM Koperasi' : 'SDM UMKM' }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="fw-bold text-warning">{{ number_format($row['target']) }} Orang</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="fw-bold text-success">{{ number_format($row['alumni']) }} Orang</span>
                                            </td>
                                            <td class="text-center">
                                                @if ($row['target'] > 0)
                                                    @php $pctTrg = round(($row['alumni'] / $row['target']) * 100); @endphp
                                                    <span class="gis-status-pill {{ $pctTrg >= 100 ? 'pill-success' : ($pctTrg > 0 ? 'pill-info' : 'pill-muted') }}">
                                                        {{ $pctTrg }}% Target
                                                    </span>
                                                @else
                                                    <span class="gis-status-pill pill-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                Belum ada data target/realisasi diklat untuk {{ $selectedWilayah->nama }} pada Tahun {{ $filterTahun }}.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if ($selectedSummaryTable->count() > 0)
                                    <tfoot>
                                        <tr class="fw-bold bg-light">
                                            <td colspan="3" class="text-end text-dark pe-3">TOTAL RINCIAN WILAYAH {{ strtoupper($selectedWilayah->nama) }}:</td>
                                            <td class="text-center text-warning fs-6">{{ number_format($selectedSummaryTable->sum('target')) }} Orang</td>
                                            <td class="text-center text-success fs-6">{{ number_format($selectedSummaryTable->sum('alumni')) }} Orang</td>
                                            <td class="text-center">
                                                @php
                                                    $totTrg = $selectedSummaryTable->sum('target');
                                                    $totAlm = $selectedSummaryTable->sum('alumni');
                                                    $totPct = $totTrg > 0 ? round(($totAlm / $totTrg) * 100) : 0;
                                                @endphp
                                                <span class="gis-status-pill {{ $totPct >= 100 ? 'pill-success' : 'pill-info' }}">
                                                    {{ $totPct }}% Total
                                                </span>
                                            </td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                @endif

                <!-- TABEL DATA REKAPITULASI TARGET & REALISASI PER WILAYAH -->
                <div class="gis-summary-matrix-card" wire:key="rekap-wilayah-table-{{ $filterTahun }}">
                    <div class="gis-summary-header mb-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-map-location-dot text-primary fs-4"></i>
                                <div>
                                    <h4 class="fw-extrabold text-dark mb-0" style="font-size: 1.25rem; font-weight: 800; letter-spacing: -0.2px;">Rekapitulasi Target & Realisasi Per Wilayah T.A. {{ $filterTahun }}</h4>
                                    <small class="text-muted">Perbandingan Target Kuota dan Realisasi Peserta di 13 Kabupaten/Kota</small>
                                </div>
                            </div>
                            <span class="gis-badge badge-blue-pill">
                                <i class="fa-solid fa-earth-asia me-1"></i> 13 Kab/Kota Kalsel
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="gis-matrix-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;" class="text-center">No</th>
                                    <th>Kabupaten / Kota</th>
                                    <th style="width: 180px;" class="text-center">Target / Kuota</th>
                                    <th style="width: 180px;" class="text-center">Realisasi (Orang)</th>
                                    <th style="width: 160px;" class="text-center">Capaian Target</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($mapData as $idx => $m)
                                    @php
                                        $tVal = $m['target'];
                                        $rVal = $m['realisasi'];
                                        $pVal = $tVal > 0 ? round(($rVal / $tVal) * 100) : 0;
                                    @endphp
                                    <tr style="cursor: pointer;" wire:click="selectWilayah({{ $m['id_wilayah'] }})"
                                        class="gis-row-hover {{ $selectedWilayahId == $m['id_wilayah'] ? 'table-primary fw-bold' : '' }}">
                                        <td class="text-center font-monospace fw-bold text-muted">{{ $idx + 1 }}</td>
                                        <td>
                                            <strong class="text-dark">{{ $m['nama'] }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold text-warning">{{ number_format($tVal) }} Orang</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold text-success">{{ number_format($rVal) }} Orang</span>
                                        </td>
                                        <td class="text-center">
                                            @if ($tVal > 0)
                                                <span class="gis-status-pill {{ $pVal >= 100 ? 'pill-success' : ($pVal > 0 ? 'pill-info' : 'pill-muted') }}">
                                                    {{ $pVal }}%
                                                </span>
                                            @else
                                                <span class="gis-status-pill pill-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            Belum ada data wilayah untuk Tahun {{ $filterTahun }}.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if (count($mapData) > 0)
                                <tfoot>
                                    <tr class="fw-bold bg-light">
                                        <td colspan="2" class="text-end text-dark pe-3">TOTAL:</td>
                                        <td class="text-center text-warning fs-6">
                                            {{ number_format(collect($mapData)->sum('target')) }} Orang
                                        </td>
                                        <td class="text-center text-success fs-6">
                                            {{ number_format(collect($mapData)->sum('realisasi')) }} Orang
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $sumTrg = collect($mapData)->sum('target');
                                                $sumReal = collect($mapData)->sum('realisasi');
                                                $sumPct = $sumTrg > 0 ? round(($sumReal / $sumTrg) * 100) : 0;
                                            @endphp
                                            <span class="gis-status-pill {{ $sumPct >= 100 ? 'pill-success' : 'pill-info' }}">
                                                {{ $sumPct }}% Total
                                            </span>
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD PERBANDINGAN TARGET VS REALISASI PER PROGRAM DIKLAT (OPSI 2: BULLET / OVERLAY BAR CHART) -->
        <div class="gis-detail-card mb-4" wire:key="perbandingan-program-card-{{ $filterTahun }}">
            <div class="gis-capaian-hero-card">
                <!-- HEADER CARD WITH TITLE AND BADGE -->
                <div class="gis-capaian-hero-header mb-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="gis-icon-circle-badge bg-primary bg-opacity-10 text-primary">
                                <i class="fa-solid fa-bullseye"></i>
                            </span>
                            <div>
                                <h4 class="fw-extrabold text-dark mb-0" style="font-size: 1.25rem; font-weight: 800; letter-spacing: -0.2px;">Grafik Capaian Realisasi vs Target Per Judul Diklat</h4>
                            </div>
                        </div>
                        <span class="gis-badge badge-blue-pill">
                            <i class="fa-solid fa-list-check me-1"></i> {{ $overallSummaryTable->count() }} Program Diklat
                        </span>
                    </div>
                </div>

                <!-- MAIN BLOCK: BULLET OVERLAY BAR CARDS GRID -->
                <div class="gis-capaian-main-block py-2">
                    @if ($overallSummaryTable->count() > 0)
                        <div class="gis-hbar-grid">
                            @foreach ($overallSummaryTable as $item)
                                @php
                                    $tVal = (int) ($item['target'] ?? 0);
                                    $rVal = (int) ($item['alumni'] ?? 0);

                                    $pctCap = $tVal > 0 ? round(($rVal / $tVal) * 100, 1) : ($rVal > 0 ? 100 : 0);
                                    $fillWidth = min(100, max(0, $pctCap));
                                    $isOddLast = $loop->last && $loop->count % 2 !== 0;
                                @endphp

                                <div class="gis-hbar-card {{ $isOddLast ? 'gis-hbar-card-last-odd' : '' }}">
                                    <!-- TOP ROW: NAMA DIKLAT & BADGE KATEGORI SDM & BADGE % CAPAIAN -->
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold text-dark mb-1 lh-sm" style="font-size: 0.92rem; color: #0f172a;">
                                                {{ $item['nama_diklat'] }}
                                            </h6>
                                            <div class="d-flex align-items-center gap-2 flex-wrap mt-1">
                                                <span
                                                    class="badge {{ $item['jenis_sdm'] === 'sdm_koperasi' ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-success-subtle text-success border-success-subtle' }}"
                                                    style="font-size: 0.63rem; font-weight: 600; padding: 2px 7px; border-radius: 4px; text-transform: uppercase;">
                                                    {{ $item['jenis_sdm'] === 'sdm_koperasi' ? 'SDM Koperasi' : 'SDM UMKM' }}
                                                </span>
                                            </div>
                                        </div>

                                        <span class="gis-micro-badge flex-shrink-0 {{ $pctCap >= 100 ? 'pill-success' : ($pctCap > 0 ? 'pill-info' : 'pill-muted') }}" style="font-size: 0.68rem; font-weight: 700; padding: 1px 5px; border-radius: 4px; display: inline-flex; align-items: center; gap: 3px; line-height: 1.2;">
                                            <i class="fa-solid fa-chart-line" style="font-size: 0.62rem;"></i> {{ number_format($pctCap, 1, ',', '.') }}%
                                        </span>
                                    </div>

                                    <!-- BULLET / OVERLAY SINGLE PROGRESS BAR TRACK -->
                                    <div class="mt-3 pt-1">
                                        <div class="d-flex align-items-center justify-content-between small mb-1">
                                            <span class="text-muted fw-semibold" style="font-size: 0.78rem;">
                                                <i class="fa-solid fa-user-graduate text-success me-1"></i> Realisasi: <strong class="text-success fs-6">{{ number_format($rVal, 0, ',', '.') }}</strong> / <span class="text-muted">{{ number_format($tVal, 0, ',', '.') }} Orang</span>
                                            </span>
                                            <span class="text-muted small">
                                                Target: <strong class="text-warning">{{ number_format($tVal, 0, ',', '.') }} Orang</strong>
                                            </span>
                                        </div>

                                        <div class="gis-progress-track-line" style="height: 18px; background: #e2e8f0; border-radius: 8px; border: 1px solid #cbd5e1; overflow: hidden; position: relative;">
                                            <div class="gis-progress-bar-line {{ $pctCap >= 100 ? 'gradient-success' : ($pctCap >= 50 ? 'gradient-primary' : ($pctCap > 0 ? 'gradient-amber' : 'gradient-muted')) }}"
                                                style="width: {{ $fillWidth }}%; height: 100%; border-radius: 6px; transition: width 1s ease;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted small">
                            <i class="fa-solid fa-folder-open d-block mb-1 fs-5"></i>
                            Belum ada data perbandingan target & realisasi diklat untuk Tahun {{ $filterTahun }}.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <!-- EMPTY STATE WHEN filterTahun IS NOT SELECTED -->
        <div class="gis-empty-state-card text-center py-5">
            <div class="gis-empty-icon-wrap mb-3">
                <i class="fa-solid fa-calendar-check text-primary" style="font-size: 3.5rem;"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Silakan Pilih Tahun Anggaran Diklat</h4>
            <p class="text-muted max-w-md mx-auto mb-4">
                Pilih filter Tahun Anggaran di atas untuk menampilkan statistik target kuota APBD, realisasi alumni, dan peta sebaran wilayah.
            </p>
        </div>
    @endif
</div>
