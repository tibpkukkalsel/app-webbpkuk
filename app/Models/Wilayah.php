<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilayah extends Model
{
    protected $table = 'wilayah';
    protected $primaryKey = 'id_wilayah';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'kode_bps',
        'nama',
        'jenis',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    public function produkUmkms(): HasMany
    {
        return $this->hasMany(ProdukUmkm::class, 'id_wilayah', 'id_wilayah');
    }
}

