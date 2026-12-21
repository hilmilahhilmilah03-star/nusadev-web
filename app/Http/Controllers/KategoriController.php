<?php

namespace App\Http\Controllers;

class KategoriController extends Controller
{
    public function index()
    {
        return view('placeholder', [
            'judul' => 'Master Kategori',
            'deskripsi' => 'CRUD kategori pekerjaan (Desain Grafis, Media Sosial, Bantuan Harian).',
            'penanggungJawab' => 'Hilmi (branch: feat/auth-master)',
        ]);
    }
}