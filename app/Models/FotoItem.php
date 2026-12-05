<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoItem extends Model
{
    protected $table = 'foto_item';
    protected $primaryKey = 'id_foto_item';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_foto',
        'gambar',
        'keterangan',
        'urutan',
        'ukuran_file',
        'mime_type',
    ];

    public function foto()
    {
        return $this->belongsTo(Foto::class, 'id_foto', 'id_foto');
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset('storage/galeri-foto/' . $this->gambar) : null;
    }
}
