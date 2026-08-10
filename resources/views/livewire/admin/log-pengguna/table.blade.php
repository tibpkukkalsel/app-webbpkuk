<div>
    {{-- STATISTIK KARTU KINERJA KEAMANAN LOG --}}
    <div class="row mb-4 g-3">
        <div class="col-md-3 col-sm-6">
            <div class="card bg-info-subtle border-0 shadow-none mb-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold text-info fs-2 d-block mb-1">Login Hari Ini</span>
                            <h4 class="fw-bold mb-0 text-info">{{ number_format($totalToday) }}</h4>
                        </div>
                        <div class="btn btn-info rounded-circle round-40 d-flex align-items-center justify-content-center p-0">
                            <i class="ti ti-calendar-event fs-6 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card bg-success-subtle border-0 shadow-none mb-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold text-success fs-2 d-block mb-1">Total Login Sukses</span>
                            <h4 class="fw-bold mb-0 text-success">{{ number_format($successCount) }}</h4>
                        </div>
                        <div class="btn btn-success rounded-circle round-40 d-flex align-items-center justify-content-center p-0">
                            <i class="ti ti-circle-check fs-6 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card bg-danger-subtle border-0 shadow-none mb-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold text-danger fs-2 d-block mb-1">Percobaan Gagal</span>
                            <h4 class="fw-bold mb-0 text-danger">{{ number_format($failedCount) }}</h4>
                        </div>
                        <div class="btn btn-danger rounded-circle round-40 d-flex align-items-center justify-content-center p-0">
                            <i class="ti ti-alert-triangle fs-6 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card bg-warning-subtle border-0 shadow-none mb-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold text-warning-emphasis fs-2 d-block mb-1">Total IP Unik</span>
                            <h4 class="fw-bold mb-0 text-warning-emphasis">{{ number_format($uniqueIpsCount) }}</h4>
                        </div>
                        <div class="btn btn-warning rounded-circle round-40 d-flex align-items-center justify-content-center p-0">
                            <i class="ti ti-world-latitude fs-6 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- HEADER KARTU DATATABLE SAMA DENGAN TABEL LAIN --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="card-title mb-0">Data Log Aktivitas Login Pengguna</h4>
        @if (auth()->user()->hasRole('Superadmin'))
            <button type="button" 
                    onclick="confirm('Yakin ingin menghapus log yang berusia lebih dari 30 hari?') && @this.clearOldLogs()" 
                    class="btn btn-danger">
                <i class="ti ti-trash me-1"></i> Bersihkan Log Tua (>30 Hari)
            </button>
        @endif
    </div>

    {{-- FILTER BAR PERSIS SEPERTI TABEL PEGAWAI / PENGGUNA --}}
    <div class="row mb-3 align-items-center g-2">
        <div class="col-md-3">
            <div class="d-flex align-items-center">
                <span class="me-2">Show</span>
                <select class="form-select form-select-sm w-auto" wire:model.live="perPage">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="ms-2">entries</span>
            </div>
        </div>
        <div class="col-md-3">
            <select wire:model.live="filterStatus" class="form-select form-select-sm">
                <option value="">-- Semua Status --</option>
                <option value="Sukses">Sukses</option>
                <option value="Gagal">Gagal</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" wire:model.live="filterDate" class="form-control form-control-sm" title="Filter Tanggal">
        </div>
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <input type="text" class="form-control form-control-sm" placeholder="Cari Nama, Email, IP, Lokasi..." wire:model.live.debounce.300ms="search">
                @if ($search || $filterStatus || $filterDate)
                    <button wire:click="resetFilters" class="btn btn-outline-secondary" type="button" title="Reset Filter">
                        <i class="ti ti-refresh"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- TABEL UTAMA SAMA DENGAN TABEL PENGGUNA / PEGAWAI --}}
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th width="60" class="text-center">No.</th>
                    <th class="text-center">Waktu Login</th>
                    <th class="text-center">Nama & Email</th>
                    <th width="140" class="text-center">IP Address</th>
                    <th class="text-center">Lokasi & ISP</th>
                    <th class="text-center">Perangkat & Browser</th>
                    <th width="110" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $index => $log)
                    <tr wire:key="log-{{ $log->id }}">
                        <td class="text-center">{{ $logs->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold text-dark fs-3">
                                {{ $log->login_at ? $log->login_at->format('d M Y, H:i:s') : '-' }} WITA
                            </div>
                            <small class="text-muted fs-2">
                                {{ $log->login_at ? $log->login_at->diffForHumans() : '' }}
                            </small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                @php
                                    $avatarUrl = null;
                                    if ($log->user) {
                                        if ($log->user->foto && file_exists(public_path('storage/user/' . $log->user->foto))) {
                                            $avatarUrl = asset('storage/user/' . $log->user->foto);
                                        } elseif ($log->user->pegawai && $log->user->pegawai->foto && file_exists(public_path('storage/pegawai/' . $log->user->pegawai->foto))) {
                                            $avatarUrl = asset('storage/pegawai/' . $log->user->pegawai->foto);
                                        }
                                    }
                                @endphp

                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="{{ $log->name }}"
                                         class="rounded-circle border me-2 flex-shrink-0" width="40" height="40" style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center border me-2 flex-shrink-0"
                                         style="width: 40px; height: 40px; font-weight: bold; font-size: 0.85rem;">
                                        {{ strtoupper(substr($log->name ?: 'P', 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold text-dark">{{ $log->name }}</div>
                                    <small class="text-muted">{{ $log->email ?: '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border font-monospace px-2 py-1 fs-2">
                                <i class="ti ti-server me-1 text-primary"></i> {{ $log->ip_address }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark fs-2">
                                <i class="ti ti-map-pin text-danger me-1"></i> {{ $log->location }}
                            </div>
                            @if ($log->isp)
                                <small class="text-muted fs-1 d-block">ISP: {{ $log->isp }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info fw-semibold px-2 py-1 me-1 fs-2">
                                <i class="ti ti-brand-chrome me-1"></i> {{ $log->browser }}
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary fw-semibold px-2 py-1 fs-2">
                                <i class="ti ti-device-laptop me-1"></i> {{ $log->platform }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if ($log->status === 'Sukses')
                                <span class="badge bg-success-subtle text-success fw-semibold px-3 py-1 fs-2">
                                    Sukses
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger fw-semibold px-3 py-1 fs-2">
                                    Gagal
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="ti ti-history-off fs-7 d-block mb-2 text-secondary opacity-50"></i>
                            Tidak ada catatan log login ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- BOTTOM PAGINATION BAR PERSIS SEPERTI TABEL LAIN --}}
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
</div>
