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
                <th width="100" class="text-center">Thumbnail</th>
                <th width="200" class="text-center">Judul</th>
                <th width="300" class="text-center">Ringkasan</th>
                <th width="150" class="text-center">Tanggal</th>
                <th width="150" class="text-center">Kategori</th>
                <th width="150" class="text-center">Penulis</th>
                <th width="150" class="text-center">Status</th>
                <th width="150" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($post as $d)
            <tr wire:key="info-{{ md5($d->id_post) }}">
                <td class="text-center">{{ $post->firstItem() + $loop->index }}</td>
                <td style="text-align: center">
                    <img src="{{ asset('storage/post/thumbnail/'.$d->thumbnail) }}" class="img-thumbnail" style="height:100px;object-fit:cover;">
                </td>
                <td><b>{{ $d->judul }}</b></td>
                <td>{{ \Illuminate\Support\Str::limit($d->ringkasan, 70, '...') }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($d->created_at)->format('d/m/Y') }}</td>
                <td class="text-center">{{ $d->kategori?->kategori ?? '-' }}</td>
                <td class="text-center">{{ $d->user?->name ?? '-' }}</td>
                @if ($d->status == 0)
                    <td style="text-align:center;"><span class="mb-1 badge text-bg-warning">Draft</span></td>
                @elseif ($d->status == 1)
                    <td style="text-align:center;"><span class="mb-1 badge text-bg-info">Terkirim</span></td>
                @elseif ($d->status == 2)
                    <td style="text-align:center;"><span class="mb-1 badge text-bg-success">Publish</span></td>
                @endif
                <td class="text-center">
                    <div class="dropdown">
                        <button class="btn btn-sm bg-light text-dark rounded-circle round-40 p-0 d-inline-flex align-items-center justify-content-center border-0 shadow-xs"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pilihan Aksi">
                            <i class="ti ti-dots-vertical fs-5"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li>
                                @php
                                    $sitePreviewUrl = ((int) $d->status === 2)
                                        ? route('website.informasi.detail', $d->slug ?: $d->id_post)
                                        : route('website.informasi.draft', $d->slug ?: $d->id_post);
                                @endphp
                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ $sitePreviewUrl }}" target="_blank">
                                    <i class="ti ti-world {{ (int) $d->status === 2 ? 'text-success' : 'text-warning' }} fs-5"></i>
                                    {{ (int) $d->status === 2 ? 'Lihat Situs' : 'Lihat Situs (Draft)' }}
                                </a>
                            </li>
                            @if ((int) $d->status === 1)
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('post.cetak-persetujuan', $d->id_post) }}" target="_blank">
                                        <i class="ti ti-printer text-secondary fs-5"></i> Cetak Persetujuan
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->hasRole('Superadmin') && in_array((int) $d->status, [1, 2], true))
                                <li><hr class="dropdown-divider my-1"></li>
                                @if ($d->status == 1)
                                    <li>
                                        <button type="button" wire:click="accPost({{ $d->id_post }})" class="dropdown-item d-flex align-items-center gap-2 text-success">
                                            <i class="ti ti-check fs-5"></i> ACC & Publish
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" wire:click="cancelPost({{ $d->id_post }})" class="dropdown-item d-flex align-items-center gap-2 text-warning">
                                            <i class="ti ti-x fs-5"></i> Kembalikan ke Draft
                                        </button>
                                    </li>
                                @elseif ($d->status == 2)
                                    <li>
                                        <button type="button" wire:click="cancelPost({{ $d->id_post }})" class="dropdown-item d-flex align-items-center gap-2 text-secondary">
                                            <i class="ti ti-rotate-clockwise fs-5"></i> Unpublish Info & Tips
                                        </button>
                                    </li>
                                @endif
                            @endif
                            @if (auth()->id() == $d->id_user || auth()->user()->hasRole('Superadmin'))
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    @if (!auth()->user()->hasRole('Superadmin') && (int) $d->status > 0)
                                        <button type="button" wire:click="prepareEdit({{ $d->id_post }})" class="dropdown-item d-flex align-items-center gap-2 text-primary">
                                            <i class="ti ti-pencil fs-5"></i> Edit Info & Tips
                                        </button>
                                    @else
                                        <a class="dropdown-item d-flex align-items-center gap-2 text-primary" href="{{ route('info.edit',$d->id_post) }}">
                                            <i class="ti ti-pencil fs-5"></i> Edit Info & Tips
                                        </a>
                                    @endif
                                </li>
                                @if ($d->status < 2 || auth()->user()->hasRole('Superadmin'))
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 text-danger hapus" data-id="{{ $d->id_post }}" href="javascript:void(0)">
                                            <i class="ti ti-trash fs-5"></i> Hapus Info & Tips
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
                <td colspan="9" class="text-center">Tidak ada data.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th class="text-center">No.</th>
                <th class="text-center">Thumbnail</th>
                <th class="text-center">Judul</th>
                <th class="text-center">Ringkasan</th>
                <th class="text-center">Tanggal</th>
                <th class="text-center">Kategori</th>
                <th class="text-center">Penulis</th>
                <th class="text-center">Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </tfoot>
    </table>
    </div>

    <div class="row mt-3 align-items-center">
        <div class="col-md-8">
            <small>Menampilkan {{ $post->firstItem() ?? 0 }} sampai {{ $post->lastItem() ?? 0 }} dari {{ $post->total() }} data</small>
        </div>
        <div class="col-md-5 text-end">
            {{ $post->links() }}
        </div>
    </div>

    @include('livewire.admin.partials.post-edit-confirm-modal', ['editPostLabel' => 'Info & Tips'])
</div>
