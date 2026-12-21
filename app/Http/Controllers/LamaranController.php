<?php

namespace App\Http\Controllers;

class LamaranController extends Controller
{
    public function create()
    {
        return view('placeholder', [
            'judul' => 'Transaksi Lamaran',
            'deskripsi' => 'Form pengajuan lamaran micro-job untuk freelancer dan pemilihan pelamar.',
            'penanggungJawab' => 'Kaira (branch: feat/lamaran-riwayat)',
        ]);
    }

    public function riwayat()
    {
        return view('placeholder', [
            'judul' => 'Riwayat & Manajemen Lamaran',
            'deskripsi' => 'Riwayat lamaran, aksi terima/tolak, tandai selesai, dan rekap total upah.',
            'penanggungJawab' => 'Kaira (branch: feat/lamaran-riwayat)',
        ]);
    }
}