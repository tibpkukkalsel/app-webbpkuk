<?php

namespace App\Livewire\Admin\AuditAktivitas;

use App\Models\AdminActivityLog;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Table extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $filterModule = '';
    public $filterAction = '';
    public $filterUser = '';
    public $filterDate = '';
    public $perPage = 10;

    public $selectedLog = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterModule()
    {
        $this->resetPage();
    }

    public function updatingFilterAction()
    {
        $this->resetPage();
    }

    public function updatingFilterUser()
    {
        $this->resetPage();
    }

    public function updatingFilterDate()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filterModule', 'filterAction', 'filterUser', 'filterDate']);
        $this->resetPage();
    }

    public function showDetail($id)
    {
        $this->selectedLog = AdminActivityLog::with(['user.pegawai'])->find($id);
        if ($this->selectedLog) {
            $this->dispatch('open-audit-detail-modal');
        }
    }

    public function clearOldLogs()
    {
        if (!Auth::user()?->hasRole('Superadmin')) {
            $this->dispatch('swal',
                icon: 'error',
                title: 'Akses Ditolak',
                text: 'Hanya Superadmin yang berhak membersihkan riwayat audit.'
            );
            return;
        }

        $deleted = AdminActivityLog::where('created_at', '<', now()->subDays(90))->delete();

        $this->dispatch('swal',
            icon: 'success',
            title: 'Berhasil Dibersihkan',
            text: "Berhasil menghapus {$deleted} riwayat audit yang berumur lebih dari 90 hari."
        );
    }

    public function render()
    {
        $query = AdminActivityLog::with(['user.pegawai'])
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('user_name', 'like', '%' . $this->search . '%')
                        ->orWhere('module', 'like', '%' . $this->search . '%')
                        ->orWhere('action', 'like', '%' . $this->search . '%')
                        ->orWhere('subject_label', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%')
                        ->orWhere('ip_address', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterModule, fn($q) => $q->where('module', $this->filterModule))
            ->when($this->filterAction, fn($q) => $q->where('action', $this->filterAction))
            ->when($this->filterUser, fn($q) => $q->where('user_id', $this->filterUser))
            ->when($this->filterDate, fn($q) => $q->whereDate('created_at', $this->filterDate))
            ->latest('created_at')
            ->latest('id');

        $today = now()->timezone('Asia/Makassar')->toDateString();

        $totalToday = AdminActivityLog::whereDate('created_at', $today)->count();
        $kontenCount = AdminActivityLog::whereIn('module', ['Berita', 'Artikel', 'Info & Tips', 'Informasi', 'Agenda', 'Foto', 'Item Foto', 'Video'])->count();
        $fasilitasCount = AdminActivityLog::whereIn('module', ['Sewa Fasilitas', 'Katalog Fasilitas', 'Tarif Fasilitas', 'Foto Fasilitas', 'Halaman Fasilitas'])->count();
        $helpdeskCount = AdminActivityLog::where('module', 'Helpdesk')->count();
        $produkUmkmCount = AdminActivityLog::where('module', 'Produk UMKM')->count();

        $modules = AdminActivityLog::select('module')->distinct()->orderBy('module')->pluck('module');
        $actions = AdminActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $actors = AdminActivityLog::select('user_id', 'user_name')
            ->whereNotNull('user_id')
            ->distinct()
            ->orderBy('user_name')
            ->get();

        return view('livewire.admin.audit-aktivitas.table', [
            'logs'            => $query->paginate($this->perPage),
            'totalToday'      => $totalToday,
            'kontenCount'     => $kontenCount,
            'fasilitasCount'  => $fasilitasCount,
            'helpdeskCount'   => $helpdeskCount,
            'produkUmkmCount' => $produkUmkmCount,
            'modules'         => $modules,
            'actions'         => $actions,
            'actors'          => $actors,
        ]);
    }
}
