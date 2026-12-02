<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sambutan extends Model
{
    protected $table = 'sambutan';
    protected $primaryKey = 'id_sambutan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'kategori',
        'judul',
        'nama_pejabat',
        'jabatan',
        'nip',
        'foto',
        'kutipan',
        'isi',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];
}

