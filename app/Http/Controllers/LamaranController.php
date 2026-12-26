<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LamaranController extends Controller
{
    public function create(Request $request)
    {
        $user = Auth::user();

        // Pemberi kerja tidak boleh membuka form pengajuan lamaran
        if ($user->role === 'pemberi_kerja') {
            abort(403, 'Pemberi Kerja tidak dapat mengajukan lamaran.');
        }

        $lowonganList = Lowongan::with(['kategori', 'pemberiKerja'])
            ->where('status_lowongan', 'terbuka')
            ->orderByDesc('id_lowongan')
            ->get();

        $freelancerList = User::where('role', 'freelancer')
            ->orderBy('nama_lengkap')
            ->get();

        $selectedLowonganId = $request->query('id_lowongan');

        return view('lamaran.create', compact('lowonganList', 'freelancerList', 'selectedLowonganId'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Pemberi kerja tidak boleh mengirim lamaran
        if ($user->role === 'pemberi_kerja') {
            abort(403, 'Pemberi Kerja tidak dapat mengajukan lamaran.');
        }

        $rules = [
            'id_lowongan' => ['required', 'exists:lowongan,id_lowongan'],
            'catatan_penawaran' => ['required', 'string', 'max:1000'],
        ];

        // Admin bisa memilih freelancer; jika yang login freelancer, otomatis pakai id sendiri
        if ($user->role !== 'freelancer') {
            $rules['id_freelancer'] = ['required', 'exists:users,id_user'];
        }

        $validated = $request->validate($rules, [
            'id_lowongan.required' => 'Lowongan wajib dipilih.',
            'catatan_penawaran.required' => 'Catatan penawaran wajib diisi.',
        ]);

        $idFreelancer = $user->role === 'freelancer'
            ? $user->id_user
            : $validated['id_freelancer'];

        $lowongan = Lowongan::findOrFail($validated['id_lowongan']);
        if ($lowongan->status_lowongan !== 'terbuka') {
            return back()->with('error', 'Lowongan ini sudah tidak menerima lamaran.')->withInput();
        }

        $sudahMelamar = Lamaran::where('id_lowongan', $validated['id_lowongan'])
            ->where('id_freelancer', $idFreelancer)
            ->exists();

        if ($sudahMelamar) {
            return back()->with('error', 'Freelancer ini sudah mengajukan lamaran pada lowongan tersebut.')->withInput();
        }

        Lamaran::create([
            'id_lowongan' => $validated['id_lowongan'],
            'id_freelancer' => $idFreelancer,
            'catatan_penawaran' => $validated['catatan_penawaran'],
            'status_lamaran' => 'menunggu',
            'tanggal_lamar' => now(),
            'tanggal_selesai' => null,
        ]);

        return redirect()
            ->route('lamaran.riwayat')
            ->with('success', 'Lamaran berhasil diajukan.');
    }

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $query = Lamaran::with(['lowongan.kategori', 'lowongan.pemberiKerja', 'freelancer']);

        // Pembatasan data sesuai role
        if ($user->role === 'freelancer') {
            $query->where('id_freelancer', $user->id_user);
        } elseif ($user->role === 'pemberi_kerja') {
            $query->whereHas('lowongan', function ($q) use ($user) {
                $q->where('id_pemberi_kerja', $user->id_user);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('lowongan', fn ($l) => $l->where('judul_pekerjaan', 'like', "%{$search}%"))
                    ->orWhereHas('freelancer', fn ($u) => $u->where('nama_lengkap', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('id_kategori')) {
            $query->whereHas('lowongan', fn ($l) => $l->where('id_kategori', $request->id_kategori));
        }

        if ($request->filled('status_lamaran')) {
            $query->where('status_lamaran', $request->status_lamaran);
        }

        $lamaran = $query->orderByDesc('id_lamaran')->paginate(10)->withQueryString();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        // Hitung total upah dari lamaran yang sudah selesai
        $totalUpahSelesai = (clone $query)
            ->where('status_lamaran', 'diterima')
            ->whereNotNull('tanggal_selesai')
            ->get()
            ->sum(fn ($item) => $item->lowongan?->nominal_upah ?? 0);

        return view('lamaran.riwayat', compact('lamaran', 'kategoriList', 'totalUpahSelesai'));
    }

    public function terima($id)
    {
        $lamaran = Lamaran::with('lowongan')->findOrFail($id);
        $user = Auth::user();

        if (! in_array($user->role, ['admin', 'pemberi_kerja'], true)) {
            abort(403, 'Hanya Admin atau Pemberi Kerja yang dapat menerima lamaran.');
        }

        if ($user->role === 'pemberi_kerja' && $lamaran->lowongan->id_pemberi_kerja !== $user->id_user) {
            abort(403, 'Anda tidak berhak memproses lamaran pada lowongan ini.');
        }

        DB::transaction(function () use ($lamaran) {
            $lamaran->update(['status_lamaran' => 'diterima']);

            Lamaran::where('id_lowongan', $lamaran->id_lowongan)
                ->where('id_lamaran', '!=', $lamaran->id_lamaran)
                ->where('status_lamaran', 'menunggu')
                ->update(['status_lamaran' => 'ditolak']);

            $lamaran->lowongan->update(['status_lowongan' => 'sedang_dikerjakan']);
        });

        return back()->with('success', 'Lamaran diterima. Status lowongan otomatis diubah menjadi sedang dikerjakan.');
    }

    public function tolak($id)
    {
        $lamaran = Lamaran::with('lowongan')->findOrFail($id);
        $user = Auth::user();

        if (! in_array($user->role, ['admin', 'pemberi_kerja'], true)) {
            abort(403, 'Hanya Admin atau Pemberi Kerja yang dapat menolak lamaran.');
        }

        if ($user->role === 'pemberi_kerja' && $lamaran->lowongan->id_pemberi_kerja !== $user->id_user) {
            abort(403, 'Anda tidak berhak memproses lamaran pada lowongan ini.');
        }

        $lamaran->update(['status_lamaran' => 'ditolak']);

        return back()->with('success', 'Lamaran telah ditolak.');
    }

    public function selesai($id)
    {
        $lamaran = Lamaran::with('lowongan')->findOrFail($id);
        $user = Auth::user();

        if (! in_array($user->role, ['admin', 'pemberi_kerja'], true)) {
            abort(403, 'Hanya Admin atau Pemberi Kerja yang dapat menandai proyek selesai.');
        }

        if ($user->role === 'pemberi_kerja' && $lamaran->lowongan->id_pemberi_kerja !== $user->id_user) {
            abort(403, 'Anda tidak berhak menyelesaikan lamaran pada lowongan ini.');
        }

        DB::transaction(function () use ($lamaran) {
            $lamaran->update(['tanggal_selesai' => now()]);
            $lamaran->lowongan->update(['status_lowongan' => 'selesai']);
        });

        return back()->with('success', 'Proyek ditandai selesai dan tanggal selesai telah dicatat.');
    }
}
