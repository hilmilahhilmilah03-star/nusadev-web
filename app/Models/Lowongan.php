<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    protected $table = 'lowongan';
    protected $primaryKey = 'id_lowongan';

    public $timestamps = true;

    protected $fillable = [
        'id_pemberi_kerja',
        'id_kategori',
        'judul_pekerjaan',
        'deskripsi_tugas',
        'lokasi',
        'tenggat_waktu',
        'nominal_upah',
        'status_lowongan',
    ];

    protected function casts(): array
    {
        return [
            'tenggat_waktu' => 'date',
            'nominal_upah' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function pemberiKerja()
    {
        return $this->belongsTo(User::class, 'id_pemberi_kerja', 'id_user');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function lamaran()
    {
        return $this->hasMany(Lamaran::class, 'id_lowongan', 'id_lowongan');
    }
}