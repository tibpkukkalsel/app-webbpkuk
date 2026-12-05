<?php

namespace App\Livewire\Admin\Foto;

use App\Livewire\Admin\Concerns\HasPostEditConfirmation;
use App\Models\Foto;
use App\Services\FotoService;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use HasPostEditConfirmation;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;

    protected FotoService $fotoService;

    protected $listeners = [
        'foto-refresh' => '$refresh',
    ];

    public function boot(FotoService $fotoService): void
    {
        $this->fotoService = $fotoService;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    protected function editRouteName(): string
    {
        return 'foto.edit';
    }

    protected function targetModelClass(): string
    {
        return Foto::class;
    }

    public function accPost(int $id): void
    {
        if (!auth()->user()?->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Hanya Superadmin yang dapat me-ACC foto.');
            return;
        }

        Foto::findOrFail($id)->update(['status' => 2]);
        $this->dispatch('swal', icon: 'success', title: 'Berhasil ACC', text: 'Galeri foto berhasil di-ACC dan dipublikasikan.');
        $this->dispatch('foto-refresh');
    }

    public function cancelPost(int $id): void
    {
        if (!auth()->user()?->hasRole('Superadmin')) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Hanya Superadmin yang dapat membatalkan publikasi foto.');
            return;
        }

        Foto::findOrFail($id)->update(['status' => 0]);
        $this->dispatch('swal', icon: 'info', title: 'Dibatalkan', text: 'Status foto dikembalikan ke Draft.');
        $this->dispatch('foto-refresh');
    }

    public function render()
    {
        $fotos = $this->fotoService->getPaginatedData($this->search, (int) $this->perPage);

        return view('livewire.admin.foto.index', compact('fotos'));
    }
}
