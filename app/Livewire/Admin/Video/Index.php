<?php

namespace App\Livewire\Admin\Video;

use App\Livewire\Admin\Concerns\HasPostEditConfirmation;
use App\Models\Video;
use App\Services\VideoService;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use HasPostEditConfirmation;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;

    protected VideoService $videoService;

    protected $listeners = [
        'video-refresh' => '$refresh',
    ];

    public function boot(VideoService $videoService)
    {
        $this->videoService = $videoService;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    protected function editRouteName(): string
    {
        return 'video.edit';
    }

    protected function targetModelClass(): string
    {
        return Video::class;
    }

    public function accPost($id)
    {
        if (!auth()->user()?->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Hanya Superadmin yang dapat me-ACC video.');
            return;
        }

        Video::findOrFail($id)->update(['status' => 2]);
        $this->dispatch('swal', icon: 'success', title: 'Berhasil ACC', text: 'Video berhasil di-ACC dan dipublikasikan.');
        $this->dispatch('video-refresh');
    }

    public function cancelPost($id)
    {
        if (!auth()->user()?->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Hanya Superadmin yang dapat membatalkan publikasi video.');
            return;
        }

        Video::findOrFail($id)->update(['status' => 0]);
        $this->dispatch('swal', icon: 'info', title: 'Dibatalkan', text: 'Status video dikembalikan ke Draft.');
        $this->dispatch('video-refresh');
    }

    public function render()
    {
        $videos = $this->videoService->getPaginatedData($this->search, $this->perPage);

        return view('livewire.admin.video.index', compact('videos'));
    }
}
