<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLowonganTerbuka = Lowongan::where('status_lowongan', 'terbuka')->count();
        $totalPengguna = User::count();
        $totalSedangDikerjakan = Lowongan::where('status_lowongan', 'sedang_dikerjakan')->count();
        $totalUpahSelesai = Lowongan::where('status_lowongan', 'selesai')->sum('nominal_upah');

        $lamaranTerbaru = Lamaran::with(['lowongan.kategori', 'freelancer'])
            ->orderByDesc('id_lamaran')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalLowonganTerbuka',
            'totalPengguna',
            'totalSedangDikerjakan',
            'totalUpahSelesai',
            'lamaranTerbaru'
        ));
    }
}