<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'status', 'last_ip', 'last_login', 'id_pegawai', 'foto'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function post()
    {
        return $this->hasMany(Post::class,'id_user','id_user');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_pegawai');
    }

    /**
     * Resolve avatar URL consistently across header, profile, and login logs.
     */
    public function avatarUrl(?string $fallback = null): ?string
    {
        $pegawai = $this->pegawai;
        if ($pegawai && $pegawai->foto && file_exists(public_path('storage/pegawai/' . $pegawai->foto))) {
            return asset('storage/pegawai/' . $pegawai->foto);
        }

        if ($this->foto && file_exists(public_path('storage/user/' . $this->foto))) {
            return asset('storage/user/' . $this->foto);
        }

        return $fallback;
    }
}
