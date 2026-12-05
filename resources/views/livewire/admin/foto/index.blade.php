<div>
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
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

        <div class="col-md-6">
            <input type="text" class="form-control form-control-sm w-50 float-end" placeholder="Cari Judul..." wire:model.live.debounce.300ms="search">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th width="40" class="text-center">No.</th>
                    <th width="120" class="text-center">Cover</th>
                    <th width="240" class="text-center">Judul</th>
                    <th width="120" class="text-center">Tanggal</th>
                    <th width="140" class="text-center">Kategori</th>
                    <th width="140" class="text-center">Penulis</th>
                    <th width="100" class="text-center">Status</th>
                    <th width="90" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($fotos as $d)
                <tr wire:key="foto-{{ md5($d->id_foto) }}">
                    <td class="text-center">{{ $fotos->firstItem() + $loop->index }}</td>
                    <td class="text-center">
                        @if($d->cover_url)
                            <img src="{{ $d->cover_url }}" alt="{{ $d->judul }}" class="img-thumbnail" style="height:70px; width:110px; object-fit:cover;">
                        @else
                            <span class="text-muted small">Belum ada foto</span>
                        @endif
                    </td>
                    <td>
                        <b>{{ $d->judul }}</b>
                        <div class="mt-1">
                            <span class="badge bg-primary-subtle text-primary">
                                <i class="ti ti-photo me-1"></i> {{ $d->items_count ?? $d->items->count() }} Foto
                            </span>
                        </div>
                    </td>
                    <td class="text-center">{{ $d->created_at ? $d->created_at->timezone('Asia/Makassar')->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $d->kategori?->kategori ?? '-' }}</td>
                    <td class="text-center">{{ $d->user?->name ?? '-' }}</td>
                    <td class="text-center">
                        @if ($d->status == 0)
                            <span class="mb-1 badge text-bg-warning">Draft</span>
                        @elseif ($d->status == 1)
                            <span class="mb-1 badge text-bg-info">Terkirim</span>
                        @elseif ($d->status == 2)
                            <span class="mb-1 badge text-bg-success">Publish</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="dropdown">
                            <button class="btn btn-sm bg-light text-dark rounded-circle round-40 p-0 d-inline-flex align-items-center justify-content-center border-0 shadow-xs"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pilihan Aksi">
                                <i class="ti ti-dots-vertical fs-5"></i>
                            </button>
                            @php
                                $statusInt = (int) $d->status;
                                $hasTopItem = in_array($statusInt, [1, 2], true);
                                $hasSuperadminItem = auth()->user()->hasRole('Superadmin') && in_array($statusInt, [1, 2], true);
                            @endphp
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                @if ($statusInt === 2)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('website.galeri.detail', $d->slug ?: $d->id_foto) }}" target="_blank">
                                            <i class="ti ti-world text-success fs-5"></i> Lihat Situs
                                        </a>
                                    </li>
                                @endif
                                @if ($statusInt === 1)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('foto.cetak-persetujuan', $d->id_foto) }}" target="_blank">
                                            <i class="ti ti-printer text-secondary fs-5"></i> Cetak Persetujuan
                                        </a>
                                    </li>
                                @endif
                                @if ($hasSuperadminItem)
                                    @if ($hasTopItem)
                                        <li><hr class="dropdown-divider my-1"></li>
                                    @endif
                                    @if ($statusInt === 1)
                                        <li>
                                            <button type="button" wire:click="accPost({{ $d->id_foto }})" class="dropdown-item d-flex align-items-center gap-2 text-success">
                                                <i class="ti ti-check fs-5"></i> ACC &amp; Publish
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button" wire:click="cancelPost({{ $d->id_foto }})" class="dropdown-item d-flex align-items-center gap-2 text-warning">
                                                <i class="ti ti-x fs-5"></i> Kembalikan ke Draft
                                            </button>
                                        </li>
                                    @elseif ($statusInt === 2)
                                        <li>
                                            <button type="button" wire:click="cancelPost({{ $d->id_foto }})" class="dropdown-item d-flex align-items-center gap-2 text-secondary">
                                                <i class="ti ti-rotate-clockwise fs-5"></i> Unpublish Foto
                                            </button>
                                        </li>
                                    @endif
                                @endif
                                @if (auth()->id() == $d->id_user || auth()->user()->hasRole('Superadmin'))
                                    @if ($hasTopItem || $hasSuperadminItem)
                                        <li><hr class="dropdown-divider my-1"></li>
                                    @endif
                                    <li>
                                        @if (!auth()->user()->hasRole('Superadmin') && $statusInt > 0)
                                            <button type="button" wire:click="prepareEdit({{ $d->id_foto }})" class="dropdown-item d-flex align-items-center gap-2 text-primary">
                                                <i class="ti ti-pencil fs-5"></i> Edit Foto
                                            </button>
                                        @else
                                            <a class="dropdown-item d-flex align-items-center gap-2 text-primary" href="{{ route('foto.edit', $d->id_foto) }}">
                                                <i class="ti ti-pencil fs-5"></i> Edit Foto
                                            </a>
                                        @endif
                                    </li>
                                    @if ($statusInt < 2 || auth()->user()->hasRole('Superadmin'))
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2 text-danger hapus" data-id="{{ $d->id_foto }}" href="javascript:void(0)">
                                                <i class="ti ti-trash fs-5"></i> Hapus Foto
                                            </a>
                                        </li>
                                    @endif
                                @endif
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="row mt-3 align-items-center">
        <div class="col-md-6">
            <small>Menampilkan {{ $fotos->firstItem() ?? 0 }} sampai {{ $fotos->lastItem() ?? 0 }} dari {{ $fotos->total() }} data</small>
        </div>
        <div class="col-md-6 text-end">
            {{ $fotos->links() }}
        </div>
    </div>

    @include('livewire.admin.partials.post-edit-confirm-modal', ['editPostLabel' => 'Foto'])
</div>
