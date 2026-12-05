<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    protected $table = 'foto';
    protected $primaryKey = 'id_foto';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'judul',
        'slug',
        'thumbnail',
        'id_kategori',
        'status',
        'view_count',
        'id_user',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function items()
    {
        return $this->hasMany(FotoItem::class, 'id_foto', 'id_foto')
            ->orderBy('urutan')
            ->orderBy('id_foto_item');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/galeri-foto/' . $this->thumbnail) : null;
    }

    public function getCoverUrlAttribute(): ?string
    {
        if ($this->thumbnail) {
            return $this->thumbnail_url;
        }

        $first = $this->relationLoaded('items') ? $this->items->first() : $this->items()->first();
        return $first?->gambar ? asset('storage/galeri-foto/' . $first->gambar) : null;
    }
}
