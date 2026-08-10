<?php

namespace App\Livewire\Admin\LogPengguna;

use App\Models\UserLogin;
use Livewire\Component;
use Livewire\WithPagination;

class Table extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $filterStatus = '';
    public $filterDate = '';
    public $perPage = 10;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterDate()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filterStatus', 'filterDate']);
        $this->resetPage();
    }

    public function clearOldLogs()
    {
        if (!auth()->user()->hasRole('Superadmin')) {
            $this->dispatch('swal',
                icon: 'error',
                title: 'Akses Ditolak',
                text: 'Hanya Superadmin yang berhak membersihkan log.'
            );
            return;
        }

        // Delete logs older than 30 days
        $deleted = UserLogin::where('created_at', '<', now()->subDays(30))->delete();

        $this->dispatch('swal',
            icon: 'success',
            title: 'Berhasil Dibersihkan',
            text: "Berhasil menghapus {$deleted} log login yang berumur lebih dari 30 hari."
        );
    }

    public function render()
    {
        $query = UserLogin::with(['user.pegawai'])
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('ip_address', 'like', '%' . $this->search . '%')
                        ->orWhere('location', 'like', '%' . $this->search . '%')
                        ->orWhere('browser', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterStatus, function ($q) {
                $q->where('status', $this->filterStatus);
            })
            ->when($this->filterDate, function ($q) {
                $q->whereDate('login_at', $this->filterDate);
            })
            ->latest('login_at');

        // Dashboard Stats
        $today = now()->toDateString();
        $totalToday = UserLogin::whereDate('login_at', $today)->count();
        $successCount = UserLogin::where('status', 'Sukses')->count();
        $failedCount = UserLogin::where('status', 'Gagal')->count();
        $uniqueIpsCount = UserLogin::distinct('ip_address')->count('ip_address');

        return view('livewire.admin.log-pengguna.table', [
            'logs'            => $query->paginate($this->perPage),
            'totalToday'     => $totalToday,
            'successCount'   => $successCount,
            'failedCount'    => $failedCount,
            'uniqueIpsCount' => $uniqueIpsCount,
        ]);
    }
}
