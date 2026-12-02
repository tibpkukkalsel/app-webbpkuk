<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $table = 'video';
    protected $primaryKey = 'id_video';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'judul',
        'slug',
        'sumber',
        'youtube_id',
        'ringkasan',
        'id_kategori',
        'status',
        'view_count',
        'id_user'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function getIsInstagramAttribute()
    {
        return $this->sumber === 'instagram';
    }

    public function getIsYoutubeAttribute()
    {
        return $this->sumber !== 'instagram';
    }

    public function getThumbnailUrlAttribute()
    {
        if ($this->is_instagram) {
            $localFile = "video/thumbnail/{$this->youtube_id}.jpg";
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($localFile)) {
                return asset('storage/' . $localFile);
            }
            return "https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?q=80&w=600&auto=format&fit=crop";
        }
        return $this->youtube_id ? "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg" : null;
    }

    public function getEmbedUrlAttribute()
    {
        if (!$this->youtube_id) {
            return null;
        }

        if ($this->is_instagram) {
            return "https://www.instagram.com/p/{$this->youtube_id}/embed";
        }

        return "https://www.youtube.com/embed/{$this->youtube_id}";
    }
}
