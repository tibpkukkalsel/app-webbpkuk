<div>
    {{-- STATISTIK RINGKASAN AUDIT AKTIVITAS ADMIN --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 mb-4 g-2">
        <div class="col">
            <div class="card bg-info-subtle border-0 shadow-none h-100 mb-0">
                <div class="card-body py-2 px-3">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="min-w-0">
                            <span class="fw-semibold text-info d-block text-truncate" style="font-size: 0.73rem;">Aktivitas Hari Ini</span>
                            <h5 class="fw-bold mb-0 text-info">{{ number_format($totalToday) }}</h5>
                        </div>
                        <div class="btn btn-info rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 32px; height: 32px;">
                            <i class="ti ti-activity fs-4 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card bg-primary-subtle border-0 shadow-none h-100 mb-0">
                <div class="card-body py-2 px-3">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="min-w-0">
                            <span class="fw-semibold text-primary d-block text-truncate" style="font-size: 0.73rem;">Konten & Informasi</span>
                            <h5 class="fw-bold mb-0 text-primary">{{ number_format($kontenCount) }}</h5>
                        </div>
                        <div class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 32px; height: 32px;">
                            <i class="ti ti-news fs-4 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card bg-success-subtle border-0 shadow-none h-100 mb-0">
                <div class="card-body py-2 px-3">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="min-w-0">
                            <span class="fw-semibold text-success d-block text-truncate" style="font-size: 0.73rem;">Sewa Fasilitas</span>
                            <h5 class="fw-bold mb-0 text-success">{{ number_format($fasilitasCount) }}</h5>
                        </div>
                        <div class="btn btn-success rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 32px; height: 32px;">
                            <i class="ti ti-building fs-4 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card bg-warning-subtle border-0 shadow-none h-100 mb-0">
                <div class="card-body py-2 px-3">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="min-w-0">
                            <span class="fw-semibold text-warning-emphasis d-block text-truncate" style="font-size: 0.73rem;">Respon Helpdesk</span>
                            <h5 class="fw-bold mb-0 text-warning-emphasis">{{ number_format($helpdeskCount) }}</h5>
                        </div>
                        <div class="btn btn-warning rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 32px; height: 32px;">
                            <i class="ti ti-mail-forward fs-4 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card bg-secondary-subtle border-0 shadow-none h-100 mb-0">
                <div class="card-body py-2 px-3">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="min-w-0">
                            <span class="fw-semibold text-secondary d-block text-truncate" style="font-size: 0.73rem;">Produk UMKM</span>
                            <h5 class="fw-bold mb-0 text-secondary">{{ number_format($produkUmkmCount) }}</h5>
                        </div>
                        <div class="btn btn-secondary rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 32px; height: 32px;">
                            <i class="ti ti-shopping-bag fs-4 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- HEADER TABEL AUDIT --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="card-title mb-0">Riwayat Audit Aktivitas Admin</h4>
            <small class="text-muted">Mencatat seluruh penambahan, perubahan, publikasi, ACC sewa fasilitas, balasan helpdesk, pengelolaan produk UMKM, cetak, dan penghapusan data.</small>
        </div>
        @if (auth()->user()->hasRole('Superadmin'))
            <button type="button"
                onclick="confirm('Yakin ingin menghapus riwayat audit yang berusia lebih dari 90 hari?') && @this.clearOldLogs()"
                class="btn btn-danger btn-sm">
                <i class="ti ti-trash me-1"></i> Bersihkan Audit Lama (>90 Hari)
            </button>
        @endif
    </div>

    {{-- FILTER BAR --}}
    <div class="row mb-3 align-items-center g-2">
        <div class="col-md-2">
            <div class="d-flex align-items-center">
                <span class="me-2 fs-2">Show</span>
                <select class="form-select form-select-sm w-auto" wire:model.live="perPage">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <select wire:model.live="filterModule" class="form-select form-select-sm">
                <option value="">-- Semua Modul --</option>
                @foreach ($modules as $mod)
                    <option value="{{ $mod }}">{{ $mod }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select wire:model.live="filterAction" class="form-select form-select-sm">
                <option value="">-- Semua Aksi --</option>
                @foreach ($actions as $act)
                    <option value="{{ $act }}">{{ $act }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select wire:model.live="filterUser" class="form-select form-select-sm">
                <option value="">-- Semua Admin --</option>
                @foreach ($actors as $actor)
                    <option value="{{ $actor->user_id }}">{{ $actor->user_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" wire:model.live="filterDate" class="form-control form-control-sm" title="Filter Tanggal">
        </div>
        <div class="col-md-2">
            <div class="input-group input-group-sm">
                <input type="text" class="form-control form-control-sm" placeholder="Cari aktivitas..."
                    wire:model.live.debounce.300ms="search">
                @if ($search || $filterModule || $filterAction || $filterUser || $filterDate)
                    <button wire:click="resetFilters" class="btn btn-outline-secondary" type="button" title="Reset Filter">
                        <i class="ti ti-refresh"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- TABEL AUDIT --}}
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th width="50" class="text-center">No.</th>
                    <th width="165" class="text-center">Waktu (WITA)</th>
                    <th width="220" class="text-center">Admin Pelaku</th>
                    <th width="135" class="text-center">Modul</th>
                    <th width="120" class="text-center">Aksi</th>
                    <th class="text-center">Keterangan & Target Data</th>
                    <th width="90" class="text-center">Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $index => $log)
                    <tr wire:key="audit-{{ $log->id }}">
                        <td class="text-center">{{ $logs->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold text-dark fs-2">
                                {{ $log->created_at ? $log->created_at->timezone('Asia/Makassar')->format('d M Y, H:i:s') : '-' }} WITA
                            </div>
                            <small class="text-muted fs-2">
                                {{ $log->created_at ? $log->created_at->diffForHumans() : '' }}
                            </small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                @php
                                    $avatarUrl = $log->user?->avatarUrl();
                                @endphp
                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="{{ $log->user_name }}"
                                        class="rounded-circle border me-2 flex-shrink-0" width="36" height="36"
                                        style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center border me-2 flex-shrink-0"
                                        style="width: 36px; height: 36px; font-weight: bold; font-size: 0.8rem;">
                                        {{ strtoupper(substr($log->user_name ?: 'A', 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold text-dark fs-2">{{ $log->user_name }}</div>
                                    <span class="badge bg-light text-secondary border fs-1 px-2 py-0">{{ $log->user_role ?: 'Admin' }}</span>
                                    @if ($log->ip_address)
                                        <small class="text-muted d-block fs-1 font-monospace">{{ $log->ip_address }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info-subtle text-info fw-semibold px-2 py-1 fs-2">
                                {{ $log->module }}
                            </span>
                        </td>
                        <td class="text-center">
                            @php
                                $badgeClass = match ($log->action) {
                                    'Tambah', 'Publish', 'ACC / Setujui', 'Aktifkan' => 'bg-success-subtle text-success',
                                    'Edit', 'Balas Email' => 'bg-primary-subtle text-primary',
                                    'Draft', 'Cetak', 'Nonaktifkan' => 'bg-warning-subtle text-warning-emphasis',
                                    'Hapus', 'Batalkan' => 'bg-danger-subtle text-danger',
                                    default => 'bg-secondary-subtle text-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }} fw-semibold px-2 py-1 fs-2">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td>
                            @if ($log->subject_label)
                                <div class="fw-semibold text-dark fs-2 mb-1">{{ $log->subject_label }}</div>
                            @endif
                            <div class="text-muted fs-2">{{ $log->description }}</div>
                        </td>
                        <td class="text-center">
                            <button type="button" wire:click="showDetail({{ $log->id }})"
                                class="btn btn-sm bg-primary-subtle text-primary rounded-circle round-32 d-inline-flex align-items-center justify-content-center p-0"
                                title="Lihat Detail Perubahan">
                                <i class="ti ti-eye fs-4"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="ti ti-clipboard-off fs-7 d-block mb-2 text-secondary opacity-50"></i>
                            Belum ada catatan aktivitas admin ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="row align-items-center mt-3">
        <div class="col-md-6">
            <span class="text-muted fs-2">
                Showing {{ $logs->firstItem() ?: 0 }} to {{ $logs->lastItem() ?: 0 }} of {{ $logs->total() }} entries
            </span>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            {{ $logs->links() }}
        </div>
    </div>

    {{-- MODAL DETAIL PERUBAHAN AUDIT --}}
    <div class="modal fade" id="auditDetailModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">
                        <i class="ti ti-shield-check text-primary me-1"></i> Detail Audit Aktivitas Admin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if ($selectedLog)
                        <div class="row g-2 mb-3 p-3 bg-light rounded border">
                            <div class="col-md-6">
                                <small class="text-muted d-block">Admin Pelaku</small>
                                <strong class="text-dark">{{ $selectedLog->user_name }}</strong>
                                <span class="badge bg-secondary-subtle text-secondary ms-1">{{ $selectedLog->user_role }}</span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Waktu Aktivitas (WITA)</small>
                                <strong class="text-dark">
                                    {{ $selectedLog->created_at?->timezone('Asia/Makassar')->format('d M Y, H:i:s') }} WITA
                                </strong>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Modul & Aksi</small>
                                <span class="badge bg-info-subtle text-info">{{ $selectedLog->module }}</span>
                                <span class="badge bg-primary-subtle text-primary">{{ $selectedLog->action }}</span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">IP Address</small>
                                <span class="font-monospace text-dark">{{ $selectedLog->ip_address ?: '-' }}</span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">ID Data Target</small>
                                <span class="font-monospace text-dark">{{ $selectedLog->subject_id ?: '-' }}</span>
                            </div>
                            <div class="col-12 mt-2">
                                <small class="text-muted d-block">Deskripsi Aktivitas</small>
                                <span class="text-dark">{{ $selectedLog->description }}</span>
                            </div>
                            @if ($selectedLog->user_agent)
                                <div class="col-12 mt-1">
                                    <small class="text-muted d-block">Perangkat / Browser (User-Agent)</small>
                                    <small class="text-secondary font-monospace">{{ $selectedLog->user_agent }}</small>
                                </div>
                            @endif
                        </div>

                        @php
                            $oldVals = $selectedLog->old_values ?? [];
                            $newVals = $selectedLog->new_values ?? [];
                            $allKeys = array_unique(array_merge(array_keys($oldVals), array_keys($newVals)));
                        @endphp

                        @if (!empty($allKeys))
                            <h6 class="fw-bold mb-2">Rincian Perubahan Data</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="160">Kolom</th>
                                            <th>Nilai Sebelumnya</th>
                                            <th>Nilai Baru</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($allKeys as $key)
                                            <tr>
                                                <td class="fw-semibold font-monospace fs-2">{{ $key }}</td>
                                                <td class="text-danger fs-2" style="word-break: break-word;">
                                                    @if (array_key_exists($key, $oldVals))
                                                        {{ is_array($oldVals[$key]) ? json_encode($oldVals[$key]) : ($oldVals[$key] ?? '-') }}
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-success fs-2" style="word-break: break-word;">
                                                    @if (array_key_exists($key, $newVals))
                                                        {{ is_array($newVals[$key]) ? json_encode($newVals[$key]) : ($newVals[$key] ?? '-') }}
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-light border text-muted mb-0">
                                Tidak ada rincian perubahan kolom tambahan pada aktivitas ini.
                            </div>
                        @endif
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
