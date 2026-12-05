<?php

namespace App\Livewire\Admin\Video;

use App\Models\Kategori;
use App\Models\Video;
use App\Services\VideoService;
use Livewire\Component;

class Edit extends Component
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
    public $isReadOnly = false;

    protected $listeners = [
        'auto-save' => 'autoSave'
    ];

    public function boot(VideoService $videoService)
    {
        $this->videoService = $videoService;
    }

    public function mount($id)
    {
        $video = $this->videoService->load($id);

        $this->isReadOnly = ($video->id_user != auth()->id() && !auth()->user()->hasRole('Superadmin'));

        $this->loadVideo($video);
    }

    protected function loadVideo(Video $video)
    {
        $this->videoId = $video->id_video;
        $this->judul = $video->judul;
        $this->sumber = $video->sumber ?: 'youtube';
        $this->youtube_id = $video->youtube_id;
        if ($this->sumber === 'instagram') {
            $this->url_youtube = "https://www.instagram.com/reel/{$video->youtube_id}/";
        } else {
            $this->url_youtube = "https://www.youtube.com/watch?v={$video->youtube_id}";
        }
        $this->ringkasan = $video->ringkasan;
        $this->status = (string) $video->status;
        $this->id_kategori = $video->id_kategori;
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
        if ($this->isReadOnly) {
            return false;
        }

        if (blank($this->judul) || blank($this->id_kategori) || blank($this->url_youtube)) {
            return false;
        }

        $info = $this->videoService->ekstrakVideoInfo($this->url_youtube);
        $this->sumber = $info['sumber'];
        $this->youtube_id = $info['id'];
        if (!$this->youtube_id) {
            return false;
        }

        $isSuperadmin = (bool) auth()->user()?->hasRole('Superadmin');
        $wasPublished = $this->videoId && (int) Video::where('id_video', $this->videoId)->value('status') === 2;

        $payload = [
            'judul' => $this->judul,
            'url_youtube' => $this->url_youtube,
            'sumber' => $this->sumber,
            'ringkasan' => $this->ringkasan,
            'id_kategori' => $this->id_kategori,
            'status' => $this->status
        ];

        if (!$isSuperadmin && ($wasPublished || (string) $this->status === '2')) {
            $payload['status'] = 0;
            $this->status = '0';
        }

        $video = $this->videoService->saveDraft(
            $this->videoId,
            $payload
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
        if ($this->isReadOnly) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak berhak mengedit video milik pengguna lain.');
            return;
        }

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
            text: 'Perubahan draft berhasil disimpan.'
        );
    }

    public function simpan()
    {
        if ($this->isReadOnly) {
            $this->dispatch('swal', icon: 'error', title: 'Akses Ditolak', text: 'Anda tidak berhak mengedit video milik pengguna lain.');
            return;
        }

        $isSuperadmin = (bool) auth()->user()?->hasRole('Superadmin');
        $wasPublished = $this->videoId && (int) Video::where('id_video', $this->videoId)->value('status') === 2;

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
        if (!$isSuperadmin && ($wasPublished || $targetStatus === '2')) {
            $targetStatus = '0';
            $this->status = '0';
        }

        $this->videoService->publish($this->videoId, $targetStatus);

        $this->dispatch('swal',
            icon: 'success',
            title: 'Berhasil',
            text: ($wasPublished && !$isSuperadmin)
                ? 'Perubahan berhasil disimpan. Status video dikembalikan ke Draft.'
                : 'Perubahan video berhasil disimpan.'
        );
    }

    public function render()
    {
        return view('livewire.admin.video.edit', [
            'kategori' => Kategori::orderBy('kategori')->get()
        ]);
    }
}
