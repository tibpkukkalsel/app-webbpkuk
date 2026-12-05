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
                    <th width="120" class="text-center">Thumbnail</th>
                    <th width="200" class="text-center">Judul</th>
                    <th width="250" class="text-center">Ringkasan</th>
                    <th width="120" class="text-center">Tanggal</th>
                    <th width="120" class="text-center">Kategori</th>
                    <th width="120" class="text-center">Penulis</th>
                    <th width="100" class="text-center">Status</th>
                    <th width="120" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($videos as $d)
                <tr wire:key="video-{{ md5($d->id_video) }}">
                    <td class="text-center">{{ $videos->firstItem() + $loop->index }}</td>
                    <td class="text-center">
                        @if($d->youtube_id)
                            <a href="{{ $d->is_instagram ? 'https://www.instagram.com/p/'.$d->youtube_id.'/' : 'https://www.youtube.com/watch?v='.$d->youtube_id }}" target="_blank">
                                <img src="{{ $d->thumbnail_url }}" class="img-thumbnail" style="height:70px; width:110px; object-fit:cover;">
                            </a>
                        @else
                            <span class="text-muted">No Video</span>
                        @endif
                    </td>
                    <td>
                        <b>{{ $d->judul }}</b>
                        <div class="mt-1">
                            @if($d->is_instagram)
                                <span class="badge bg-danger-subtle text-danger"><i class="ti ti-brand-instagram me-1"></i> Instagram Reel</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger"><i class="ti ti-brand-youtube me-1"></i> YouTube Video</span>
                            @endif
                        </div>
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($d->ringkasan, 70, '...') }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($d->created_at)->format('d/m/Y') }}</td>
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
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('website.galeri.video.detail', $d->slug ?: $d->id_video) }}" target="_blank">
                                            <i class="ti ti-world text-success fs-5"></i> Lihat Situs
                                        </a>
                                    </li>
                                @endif
                                @if ($statusInt === 1)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('video.cetak-persetujuan', $d->id_video) }}" target="_blank">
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
                                            <button type="button" wire:click="accPost({{ $d->id_video }})" class="dropdown-item d-flex align-items-center gap-2 text-success">
                                                <i class="ti ti-check fs-5"></i> ACC &amp; Publish
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button" wire:click="cancelPost({{ $d->id_video }})" class="dropdown-item d-flex align-items-center gap-2 text-warning">
                                                <i class="ti ti-x fs-5"></i> Kembalikan ke Draft
                                            </button>
                                        </li>
                                    @elseif ($statusInt === 2)
                                        <li>
                                            <button type="button" wire:click="cancelPost({{ $d->id_video }})" class="dropdown-item d-flex align-items-center gap-2 text-secondary">
                                                <i class="ti ti-rotate-clockwise fs-5"></i> Unpublish Video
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
                                            <button type="button" wire:click="prepareEdit({{ $d->id_video }})" class="dropdown-item d-flex align-items-center gap-2 text-primary">
                                                <i class="ti ti-pencil fs-5"></i> Edit Video
                                            </button>
                                        @else
                                            <a class="dropdown-item d-flex align-items-center gap-2 text-primary" href="{{ route('video.edit', $d->id_video) }}">
                                                <i class="ti ti-pencil fs-5"></i> Edit Video
                                            </a>
                                        @endif
                                    </li>
                                    @if ($statusInt < 2 || auth()->user()->hasRole('Superadmin'))
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2 text-danger hapus" data-id="{{ $d->id_video }}" href="javascript:void(0)">
                                                <i class="ti ti-trash fs-5"></i> Hapus Video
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
                    <td colspan="9" class="text-center">Tidak ada data video.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="row mt-3 align-items-center">
        <div class="col-md-6">
            <small>Menampilkan {{ $videos->firstItem() ?? 0 }} sampai {{ $videos->lastItem() ?? 0 }} dari {{ $videos->total() }} data</small>
        </div>
        <div class="col-md-6 text-end">
            {{ $videos->links() }}
        </div>
    </div>

    @include('livewire.admin.partials.post-edit-confirm-modal', ['editPostLabel' => 'Video'])
</div>
