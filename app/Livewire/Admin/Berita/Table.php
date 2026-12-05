<?php

namespace App\Livewire\Admin\Berita;

use App\Livewire\Admin\Concerns\HasPostEditConfirmation;
use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class Table extends Component
{
    use HasPostEditConfirmation;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;

    protected $listeners = [
        'berita-refresh' => '$refresh'
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function accPost($id)
    {
        if (!auth()->user()->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Hanya Superadmin yang dapat me-ACC postingan.');
            return;
        }

        Post::findOrFail($id)->update(['status' => 2]);
        $this->dispatch('swal', icon: 'success', title: 'Berhasil ACC', text: 'Berita berhasil di-ACC dan dipublikasikan.');
        $this->dispatch('berita-refresh');
    }

    public function cancelPost($id)
    {
        if (!auth()->user()->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Hanya Superadmin yang dapat membatalkan postingan.');
            return;
        }

        Post::findOrFail($id)->update(['status' => 0]);
        $this->dispatch('swal', icon: 'info', title: 'Dibatalkan', text: 'Status berita dikembalikan ke Draft.');
        $this->dispatch('berita-refresh');
    }

    protected function editRouteName(): string
    {
        return 'berita.edit';
    }

    public function render()
    {
        $post = Post::with(['kategori', 'user'])
            ->where('jenis', 'Berita')
            ->when(!auth()->user()?->hasRole('Superadmin'), function ($q) {
                $q->where('id_user', auth()->id());
            })
            ->where('judul', 'like', '%' . $this->search . '%')
            ->orderByDesc('id_post')
            ->paginate($this->perPage);

        return view('livewire.admin.berita.table', compact('post'));
    }
}


