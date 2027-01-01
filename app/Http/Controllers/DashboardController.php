<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $kpiCards = [
                [
                    'label' => 'Lowongan Terbuka',
                    'value' => Lowongan::where('status_lowongan', 'terbuka')->count(),
                    'subtext' => 'Siap dilamar freelancer',
                    'color' => '#1D4ED8',
                ],
                [
                    'label' => 'Total Pengguna',
                    'value' => User::count(),
                    'subtext' => 'Admin, UMKM & Freelancer',
                    'color' => '#059669',
                ],
                [
                    'label' => 'Sedang Dikerjakan',
                    'value' => Lowongan::where('status_lowongan', 'sedang_dikerjakan')->count(),
                    'subtext' => 'Proyek aktif berjalan',
                    'color' => '#D97706',
                ],
                [
                    'label' => 'Total Upah Selesai',
                    'value' => 'Rp ' . number_format(
                        Lowongan::where('status_lowongan', 'selesai')->sum('nominal_upah'),
                        0, ',', '.'
                    ),
                    'subtext' => 'Total proyek selesai',
                    'color' => '#475569',
                ],
            ];

            $lamaranTerbaru = Lamaran::with(['lowongan.kategori', 'lowongan.pemberiKerja', 'freelancer'])
                ->orderByDesc('id_lamaran')
                ->limit(5)
                ->get();

            $judulTabel = 'Lamaran Terbaru';
            $kolomPihak = 'Freelancer';
            $pesanKosong = 'Belum ada data lamaran terbaru.';
        } elseif ($user->role === 'pemberi_kerja') {
            $kpiCards = [
                [
                    'label' => 'Lowongan Terbuka Saya',
                    'value' => Lowongan::where('id_pemberi_kerja', $user->id_user)
                        ->where('status_lowongan', 'terbuka')
                        ->count(),
                    'subtext' => 'Aktif mencari pelamar',
                    'color' => '#1D4ED8',
                ],
                [
                    'label' => 'Total Pelamar Masuk',
                    'value' => Lamaran::whereHas('lowongan', function ($q) use ($user) {
                        $q->where('id_pemberi_kerja', $user->id_user);
                    })->count(),
                    'subtext' => 'Ke semua lowongan Anda',
                    'color' => '#059669',
                ],
                [
                    'label' => 'Sedang Dikerjakan',
                    'value' => Lowongan::where('id_pemberi_kerja', $user->id_user)
                        ->where('status_lowongan', 'sedang_dikerjakan')
                        ->count(),
                    'subtext' => 'Proyek aktif Anda',
                    'color' => '#D97706',
                ],
                [
                    'label' => 'Biaya Proyek Selesai',
                    'value' => 'Rp ' . number_format(
                        Lowongan::where('id_pemberi_kerja', $user->id_user)
                            ->where('status_lowongan', 'selesai')
                            ->sum('nominal_upah'),
                        0, ',', '.'
                    ),
                    'subtext' => 'Total proyek selesai Anda',
                    'color' => '#475569',
                ],
            ];

            $lamaranTerbaru = Lamaran::with(['lowongan.kategori', 'lowongan.pemberiKerja', 'freelancer'])
                ->whereHas('lowongan', function ($q) use ($user) {
                    $q->where('id_pemberi_kerja', $user->id_user);
                })
                ->orderByDesc('id_lamaran')
                ->limit(5)
                ->get();

            $judulTabel = 'Pelamar Masuk Terbaru';
            $kolomPihak = 'Freelancer';
            $pesanKosong = 'Belum ada pelamar masuk ke lowongan Anda.';
        } else {
            // Freelancer
            $totalPendapatan = Lamaran::where('lamaran.id_freelancer', $user->id_user)
                ->where('lamaran.status_lamaran', 'diterima')
                ->join('lowongan', 'lamaran.id_lowongan', '=', 'lowongan.id_lowongan')
                ->where('lowongan.status_lowongan', 'selesai')
                ->sum('lowongan.nominal_upah');

            $kpiCards = [
                [
                    'label' => 'Lowongan Terbuka',
                    'value' => Lowongan::where('status_lowongan', 'terbuka')->count(),
                    'subtext' => 'Siap Anda lamar',
                    'color' => '#1D4ED8',
                ],
                [
                    'label' => 'Lamaran Menunggu',
                    'value' => Lamaran::where('id_freelancer', $user->id_user)
                        ->where('status_lamaran', 'menunggu')
                        ->count(),
                    'subtext' => 'Menunggu keputusan UMKM',
                    'color' => '#D97706',
                ],
                [
                    'label' => 'Proyek Diterima',
                    'value' => Lamaran::where('id_freelancer', $user->id_user)
                        ->where('status_lamaran', 'diterima')
                        ->whereHas('lowongan', function ($q) {
                            $q->where('status_lowongan', 'sedang_dikerjakan');
                        })
                        ->count(),
                    'subtext' => 'Sedang dikerjakan',
                    'color' => '#059669',
                ],
                [
                    'label' => 'Pendapatan Selesai',
                    'value' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
                    'subtext' => 'Total upah proyek selesai',
                    'color' => '#475569',
                ],
            ];

            $lamaranTerbaru = Lamaran::with(['lowongan.kategori', 'lowongan.pemberiKerja', 'freelancer'])
                ->where('id_freelancer', $user->id_user)
                ->orderByDesc('id_lamaran')
                ->limit(5)
                ->get();

            $judulTabel = 'Riwayat Lamaran Terbaru Saya';
            $kolomPihak = 'Pemberi Kerja';
            $pesanKosong = 'Anda belum mengajukan lamaran.';
        }

        return view('dashboard', compact(
            'kpiCards',
            'lamaranTerbaru',
            'judulTabel',
            'kolomPihak',
            'pesanKosong'
        ));
    }
}