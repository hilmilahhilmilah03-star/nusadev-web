<?php

namespace App\Http\Controllers;

class LowonganController extends Controller
{
    public function index()
    {
        return view('placeholder', [
            'judul' => 'Daftar Lowongan',
            'deskripsi' => 'Katalog micro-job, filter kategori/lokasi, detail lowongan, dan CRUD lowongan.',
            'penanggungJawab' => 'Rifa (branch: feat/lowongan-crud)',
        ]);
    }
}