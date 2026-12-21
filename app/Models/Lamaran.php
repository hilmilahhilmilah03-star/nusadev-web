<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    protected $table = 'lamaran';
    protected $primaryKey = 'id_lamaran';

    public $timestamps = false;

    protected $fillable = [
        'id_lowongan',
        'id_freelancer',
        'catatan_penawaran',
        'status_lamaran',
        'tanggal_lamar',
        'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lamar' => 'datetime',
            'tanggal_selesai' => 'datetime',
        ];
    }

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class, 'id_lowongan', 'id_lowongan');
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'id_freelancer', 'id_user');
    }
}