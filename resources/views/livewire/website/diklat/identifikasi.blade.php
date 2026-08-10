<div class="gis-wrapper">
    <!-- HERO TITLE & SUBTITLE -->
    <div class="gis-header-box mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <span class="gis-subtitle-badge mb-2">
                    <i class="fa-solid fa-clipboard-list"></i> Identifikasi Kebutuhan Pelatihan
                </span>
                <h2 class="gis-main-title mb-1">
                    Hasil Survei Identifikasi Kebutuhan Pelatihan (IKP)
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
        <!-- 2 SUMMARY KPI STATS CARDS -->
        <div class="row g-3 mb-4">
            <!-- 1. Total Responden -->
            <div class="col-md-6">
                <div class="gis-kpi-card card-blue">
                    <div class="gis-kpi-icon-box">
                        <i class="fa-solid fa-people-group"></i>
                    </div>
                    <div class="gis-kpi-info">
                        <span class="gis-kpi-label">Total Responden IKP</span>
                        <h3 class="gis-kpi-value">{{ number_format($totalResponden) }}</h3>
                        <span class="gis-kpi-badge">Pelaku Koperasi & UMKM Pengisi Survei T.A. {{ $filterTahun }}</span>
                    </div>
                </div>
            </div>

            <!-- 2. Hasil Survei Kebutuhan -->
            <div class="col-md-6">
                <div class="gis-kpi-card card-cyan">
                    <div class="gis-kpi-icon-box">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <div class="gis-kpi-info">
                        <span class="gis-kpi-label">Usulan Kebutuhan Diklat</span>
                        <h3 class="gis-kpi-value">{{ number_format($totalKebutuhan) }}</h3>
                        <span class="gis-kpi-badge">Akumulasi Permintaan Program Pelatihan T.A. {{ $filterTahun }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- PENJELASAN MAKNA INDIKATOR CARD -->
        <div class="gis-info-guide-card mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="fa-solid fa-circle-info text-primary fs-5"></i>
                <h6 class="fw-bold text-dark mb-0">Penjelasan Indikator Identifikasi Kebutuhan Pelatihan T.A. {{ $filterTahun }}
                </h6>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="gis-info-guide-item h-100">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge-dot bg-blue"></span>
                            <strong class="text-dark small">Total Responden IKP</strong>
                        </div>
                        <p class="gis-info-guide-desc mb-0">
                            Jumlah pelaku Koperasi & UMKM dari 13 Kabupaten/Kota yang berpartisipasi mengisi formulir survei Identifikasi Kebutuhan Pelatihan (IKP) untuk usulan program diklat.
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="gis-info-guide-item h-100">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge-dot bg-cyan"></span>
                            <strong class="text-dark small">Usulan Kebutuhan Diklat</strong>
                        </div>
                        <p class="gis-info-guide-desc mb-0">
                            Akumulasi pilihan judul/program pelatihan yang diminati dan diusulkan oleh para responden guna peningkatan kompetensi kewirausahaan.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRAFIK PERINGKAT KEBUTUHAN PELATIHAN PALING DIMINATI -->
        <div class="gis-detail-card mb-4" wire:key="ranking-ikp-card-{{ $filterTahun }}">
            <div class="gis-capaian-hero-card">
                <div class="gis-capaian-hero-header mb-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="gis-icon-circle-badge bg-primary bg-opacity-10 text-primary">
                                <i class="fa-solid fa-fire text-danger"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold text-dark mb-0">Peringkat Program Diklat Paling Diminati Responden</h5>
                                <small class="text-muted">Daftar judul pelatihan dengan usulan kebutuhan tertinggi T.A. {{ $filterTahun }}</small>
                            </div>
                        </div>
                        <span class="gis-badge badge-blue-pill">
                            <i class="fa-solid fa-list-ol me-1"></i> {{ $rankingKebutuhan->count() }} Program Diklat Usulan
                        </span>
                    </div>
                </div>

                <div class="gis-capaian-main-block py-2">
                    @if ($rankingKebutuhan->count() > 0)
                        @php
                            $maxUsulan = $rankingKebutuhan->max('total_usulan') ?: 1;
                        @endphp
                        <div class="gis-hbar-grid">
                            @foreach ($rankingKebutuhan as $item)
                                @php
                                    $pct = round(($item['total_usulan'] / $maxUsulan) * 100, 1);
                                    $isOddLast = $loop->last && $loop->count % 2 !== 0;
                                @endphp
                                <div class="gis-hbar-card {{ $isOddLast ? 'gis-hbar-card-last-odd' : '' }}">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                        <h6 class="fw-bold text-dark mb-0 lh-sm" style="font-size: 0.95rem;">
                                            {{ $loop->iteration }}. {{ $item['nama_diklat'] }}
                                        </h6>
                                        <span class="badge {{ $item['jenis_sdm'] === 'sdm_koperasi' ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-success-subtle text-success border-success-subtle' }} flex-shrink-0"
                                            style="font-size: 0.65rem; font-weight: 600; padding: 3px 8px; border-radius: 6px; text-transform: uppercase;">
                                            {{ $item['jenis_sdm'] === 'sdm_koperasi' ? 'SDM Koperasi' : 'SDM UMKM' }}
                                        </span>
                                    </div>
                                    <div class="gis-hbar-row">
                                        <span class="gis-hbar-label" style="width: 80px;">Usulan</span>
                                        <div class="gis-hbar-track">
                                            <div class="gis-hbar-fill gis-hbar-cyan" style="width: {{ $pct }}%;"></div>
                                        </div>
                                        <span class="gis-hbar-val fw-bold text-primary">{{ number_format($item['total_usulan']) }} Orang</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted small">
                            <i class="fa-solid fa-folder-open d-block mb-1 fs-5"></i>
                            Belum ada data usulan kebutuhan pelatihan untuk Tahun {{ $filterTahun }}.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- UNIFIED MAP & SEBARAN WILAYAH CARD -->
        <div class="gis-detail-card mb-4" wire:key="map-ikp-card-{{ $filterTahun }}">
            <div class="gis-summary-header mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="gis-icon-circle-badge bg-primary bg-opacity-10 text-primary">
                            <i class="fa-solid fa-earth-asia"></i>
                        </span>
                        <div>
                            <h3 class="fw-bold text-dark mb-1" style="font-size: 1.35rem;">Peta Sebaran Responden & Kebutuhan IKP</h3>
                            <small class="text-muted">Visualisasi lokasi partisipasi survei Koperasi & UMKM di Kalimantan Selatan T.A. {{ $filterTahun }}</small>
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
                            <p class="small text-muted mb-0">Pilih salah satu wilayah untuk melihat detail usulan</p>
                        </div>

                        <div class="gis-region-list">
                            @foreach ($mapData as $m)
                                <div class="gis-region-item {{ $selectedWilayahId == $m['id_wilayah'] ? 'active' : '' }}"
                                    wire:click="selectWilayah({{ $m['id_wilayah'] }})">
                                    <div class="gis-region-item-top mb-1">
                                        <span class="gis-region-name">{{ $m['nama'] }}</span>
                                    </div>
                                    <div class="gis-region-stats-grid" style="grid-template-columns: 1fr 1fr;">
                                        <div class="stat-badge stat-blue">
                                            <span class="stat-label">Responden</span>
                                            <span class="stat-val">{{ number_format($m['responden']) }}</span>
                                        </div>
                                        <div class="stat-badge stat-cyan">
                                            <span class="stat-label">Kebutuhan</span>
                                            <span class="stat-val">{{ number_format($m['kebutuhan']) }}</span>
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
                    <div class="gis-summary-matrix-card mb-4" wire:key="detail-ikp-{{ $selectedWilayah->id_wilayah }}">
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
                                    <div class="mt-1">
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-6">
                                            <i class="fa-solid fa-users me-1"></i> Total {{ number_format($selectedWilayahResponden) }} Responden Survei IKP
                                        </span>
                                    </div>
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
                                        <h5 class="fw-bold text-dark mb-0">Rincian Usulan Kebutuhan Diklat {{ $selectedWilayah->nama }}</h5>
                                        <small class="text-muted">Rincian jenis pelatihan yang diusulkan oleh responden T.A. {{ $filterTahun }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="gis-matrix-table">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;" class="text-center">No</th>
                                        <th>Nama Program Pelatihan / Judul Diklat</th>
                                        <th style="width: 150px;" class="text-center">Kategori SDM</th>
                                        <th style="width: 200px;" class="text-center">Jumlah Usulan</th>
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
                                                <span class="fw-bold text-primary fs-6">
                                                    <i class="fa-solid fa-users me-1"></i>{{ number_format($row['kebutuhan']) }} Orang
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                Belum ada data rincian usulan diklat untuk {{ $selectedWilayah->nama }} pada Tahun {{ $filterTahun }}.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if ($selectedSummaryTable->count() > 0)
                                    <tfoot>
                                        <tr class="fw-bold bg-light">
                                            <td colspan="3" class="text-end text-dark pe-3">TOTAL USULAN DIKLAT WILAYAH {{ strtoupper($selectedWilayah->nama) }}:</td>
                                            <td class="text-center text-primary fs-6">
                                                {{ number_format($selectedSummaryTable->sum('kebutuhan')) }} Orang
                                            </td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                @endif

                <!-- TABEL DATA REKAPITULASI IKP PER WILAYAH -->
                <div class="gis-summary-matrix-card" wire:key="rekap-wilayah-ikp-table-{{ $filterTahun }}">
                    <div class="gis-summary-header mb-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-map-location-dot text-primary fs-4"></i>
                                <div>
                                    <h5 class="fw-bold text-dark mb-0">Rekapitulasi Responden & Kebutuhan IKP Per Wilayah T.A. {{ $filterTahun }}</h5>
                                    <small class="text-muted">Perbandingan Jumlah Responden dan Akumulasi Usulan Kebutuhan di 13 Kabupaten/Kota</small>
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
                                    <th style="width: 200px;" class="text-center">Responden IKP</th>
                                    <th style="width: 200px;" class="text-center">Total Usulan Kebutuhan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($mapData as $idx => $m)
                                    <tr style="cursor: pointer;" wire:click="selectWilayah({{ $m['id_wilayah'] }})"
                                        class="gis-row-hover {{ $selectedWilayahId == $m['id_wilayah'] ? 'table-primary fw-bold' : '' }}">
                                        <td class="text-center font-monospace fw-bold text-muted">{{ $idx + 1 }}</td>
                                        <td>
                                            <strong class="text-dark">{{ $m['nama'] }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold text-primary">{{ number_format($m['responden']) }} Orang</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold text-info">{{ number_format($m['kebutuhan']) }} Usulan</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            Belum ada data wilayah untuk Tahun {{ $filterTahun }}.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if (count($mapData) > 0)
                                <tfoot>
                                    <tr class="fw-bold bg-light">
                                        <td colspan="2" class="text-end text-dark pe-3">TOTAL KALSEL:</td>
                                        <td class="text-center text-primary fs-6">
                                            {{ number_format(collect($mapData)->sum('responden')) }} Orang
                                        </td>
                                        <td class="text-center text-info fs-6">
                                            {{ number_format(collect($mapData)->sum('kebutuhan')) }} Usulan
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- EMPTY STATE WHEN filterTahun IS NOT SELECTED -->
        <div class="gis-empty-state-card text-center py-5">
            <div class="gis-empty-icon-wrap mb-3">
                <i class="fa-solid fa-calendar-check text-primary" style="font-size: 3.5rem;"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Silakan Pilih Tahun Identifikasi Kebutuhan Pelatihan</h4>
            <p class="text-muted max-w-md mx-auto mb-4">
                Pilih filter Tahun Anggaran di atas untuk menampilkan statistik responden, peta sebaran wilayah, serta peringkat usulan diklat.
            </p>
        </div>
    @endif
</div>
