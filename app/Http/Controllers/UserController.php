<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    public function index()
    {
        return view('placeholder', [
            'judul' => 'Master Pengguna',
            'deskripsi' => 'CRUD data pengguna (Admin, Pemberi Kerja, dan Freelancer).',
            'penanggungJawab' => 'Hilmi (branch: feat/auth-master)',
        ]);
    }
}