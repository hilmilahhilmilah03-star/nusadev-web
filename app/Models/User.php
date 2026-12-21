<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    public $timestamps = true;

    protected $rememberTokenName = '';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'role',
        'no_hp',
        'alamat_lokasi',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function lowongan()
    {
        return $this->hasMany(Lowongan::class, 'id_pemberi_kerja', 'id_user');
    }

    public function lamaran()
    {
        return $this->hasMany(Lamaran::class, 'id_freelancer', 'id_user');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPemberiKerja(): bool
    {
        return $this->role === 'pemberi_kerja';
    }

    public function isFreelancer(): bool
    {
        return $this->role === 'freelancer';
    }
}