<?php

namespace App\Livewire\Admin\Video;

use App\Models\Kategori;
use App\Services\VideoService;
use Livewire\Component;

class Create extends Component
{
    protected VideoService $videoService;

    public $videoId = null;
    public $judul = '';
    public $url_youtube = '';
    public $youtube_id = '';
    public $sumber = 'youtube';
    public $ringkasan = '';
    public $status = '0';
    public $id_kategori = '';

    public $lastSavedAt = '';
    public $isDirty = false;

    protected $listeners = [
        'auto-save' => 'autoSave'
    ];

    public function boot(VideoService $videoService)
    {
        $this->videoService = $videoService;
    }

    protected function rules()
    {
        return [
            'judul' => 'required|min:3|max:255',
            'url_youtube' => 'required',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'status' => 'required|in:0,1,2',
            'ringkasan' => 'nullable|max:1000',
        ];
    }

    protected function messages()
    {
        return [
            'judul.required' => 'Judul video wajib diisi.',
            'url_youtube.required' => 'URL Video (YouTube / Instagram) wajib diisi.',
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'status.required' => 'Status wajib dipilih.',
        ];
    }

    public function updated($propertyName)
    {
        $this->isDirty = true;

        if ($propertyName === 'url_youtube') {
            $info = $this->videoService->ekstrakVideoInfo($this->url_youtube);
            $this->sumber = $info['sumber'];
            $this->youtube_id = $info['id'];
        }
    }

    protected function saveDraft()
    {
        if (blank($this->judul) || blank($this->id_kategori) || blank($this->url_youtube)) {
            return false;
        }

        $info = $this->videoService->ekstrakVideoInfo($this->url_youtube);
        $this->sumber = $info['sumber'];
        $this->youtube_id = $info['id'];
        if (!$this->youtube_id) {
            return false;
        }

        $targetStatus = (string) $this->status;
        if (!auth()->user()?->hasRole('Superadmin') && $targetStatus === '2') {
            $targetStatus = '0';
            $this->status = '0';
        }

        $video = $this->videoService->saveDraft(
            $this->videoId,
            [
                'judul' => $this->judul,
                'url_youtube' => $this->url_youtube,
                'sumber' => $this->sumber,
                'ringkasan' => $this->ringkasan,
                'id_kategori' => $this->id_kategori,
                'status' => $targetStatus
            ]
        );

        $this->videoId = $video->id_video;
        $this->youtube_id = $video->youtube_id;
        $this->sumber = $video->sumber;

        return true;
    }

    public function autoSave()
    {
        if (!$this->isDirty) {
            return;
        }

        if (!$this->saveDraft()) {
            return;
        }

        $this->isDirty = false;
        $this->lastSavedAt = now()->format('H:i:s');
    }

    public function simpanDraftManual()
    {
        if (!$this->saveDraft()) {
            $this->dispatch('swal',
                icon: 'warning',
                title: 'Perhatian',
                text: 'Lengkapi Judul, Kategori, dan URL Video (YouTube/Instagram) yang valid.'
            );
            return;
        }

        $this->isDirty = false;
        $this->lastSavedAt = now()->format('H:i:s');

        $this->dispatch('swal',
            icon: 'success',
            title: 'Berhasil',
            text: 'Draft video berhasil disimpan.'
        );
    }

    public function simpan()
    {
        $this->validate();

        $info = $this->videoService->ekstrakVideoInfo($this->url_youtube);
        if (!$info['id']) {
            $this->addError('url_youtube', 'URL Video (YouTube atau Instagram) tidak valid.');
            return;
        }

        if (!$this->saveDraft()) {
            $this->dispatch('swal',
                icon: 'warning',
                title: 'Perhatian',
                text: 'Lengkapi data video dengan benar.'
            );
            return;
        }

        $targetStatus = (string) $this->status;
        if (!auth()->user()?->hasRole('Superadmin') && $targetStatus === '2') {
            $targetStatus = '0';
            $this->status = '0';
        }

        $this->videoService->publish($this->videoId, $targetStatus);

        $this->dispatch('swal',
            icon: 'success',
            title: 'Berhasil',
            text: 'Video berhasil disimpan.'
        );
    }

    public function render()
    {
        return view('livewire.admin.video.create', [
            'kategori' => Kategori::orderBy('kategori')->get()
        ]);
    }
}
