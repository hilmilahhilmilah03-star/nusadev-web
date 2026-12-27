<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LowonganController extends Controller
{
    /**
     * Menampilkan katalog lowongan + filter kategori, lokasi, dan kata kunci.
     */
    public function index(Request $request)
    {
        $user = Auth::user();$query = Lowongan::with(['kategori', 'pemberiKerja'])->latest();

        // Jika login sebagai pemberi kerja, hanya tampilkan lowongan miliknya sendiri
        if ($user &&$user->role === 'pemberi_kerja') {
            $query->where('id_pemberi_kerja',$user->id_user);
        }

        // Filter berdasarkan kategori jika dipilih
        if ($request->filled('id_kategori')) {
            $query->where('id_kategori',$request->id_kategori);
        }

        // Filter berdasarkan lokasi jika diisi
        if ($request->filled('lokasi')) {
            $query->where('lokasi', 'like', '\%' .$request->lokasi . '%');
        }

        // Pencarian judul pekerjaan jika diisi
        if ($request->filled('cari')) {
            $query->where('judul_pekerjaan', 'like', '\%' .$request->cari . '%');
        }

        $lowongan = $query->get();$kategori = Kategori::all();

        return view('lowongan.index', compact('lowongan', 'kategori'));
    }

    /**
     * Menampilkan form tambah lowongan baru.
     */
    public function create()
    {
        if (!in_array(Auth::user()->role, ['admin', 'pemberi_kerja'])) {
            abort(403, 'Akses ditolak. Hanya admin atau pemberi kerja yang dapat menambah lowongan.');
        }

        $kategori = Kategori::all();

        return view('lowongan.create', compact('kategori'));
    }

    /**
     * Menyimpan lowongan baru ke database.
     */
    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'pemberi_kerja'])) {
            abort(403, 'Akses ditolak. Hanya admin atau pemberi kerja yang dapat menyimpan lowongan.');
        }

        $validated =$request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul_pekerjaan' => 'required|string|max:255',
            'deskripsi_tugas' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'tenggat_waktu' => 'required|date',
            'nominal_upah' => 'required|numeric|min:0',
        ]);

        $validated['id_pemberi_kerja'] = Auth::user()->id_user;
        $validated['status_lowongan'] = 'terbuka';

        Lowongan::create($validated);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu lowongan beserta daftar pelamarnya.
     */
    public function show($id)
    {
        $lowongan = Lowongan::with(['kategori', 'pemberiKerja', 'lamaran'])
            ->findOrFail($id);

        return view('lowongan.show', compact('lowongan'));
    }

    /**
     * Menampilkan form edit lowongan.
     */
    public function edit($id)
    {
        $user = Auth::user();
        $lowongan = Lowongan::findOrFail($id);

        if (!in_array($user->role, ['admin', 'pemberi_kerja'])) {
            abort(403, 'Akses ditolak. Freelancer tidak dapat mengedit lowongan.');
        }

        if ($user->role === 'pemberi_kerja' && $lowongan->id_pemberi_kerja !==$user->id_user) {
            abort(403, 'Akses ditolak. Anda hanya dapat mengedit lowongan milik Anda sendiri.');
        }

        $kategori = Kategori::all();

        return view('lowongan.edit', compact('lowongan', 'kategori'));
    }

    /**
     * Memperbarui data lowongan di database.
     */
    public function update(Request $request,$id)
    {
        $user = Auth::user();
        $lowongan = Lowongan::findOrFail($id);

        if (!in_array($user->role, ['admin', 'pemberi_kerja'])) {
            abort(403, 'Akses ditolak. Freelancer tidak dapat memperbarui lowongan.');
        }

        if ($user->role === 'pemberi_kerja' && $lowongan->id_pemberi_kerja !==$user->id_user) {
            abort(403, 'Akses ditolak. Anda hanya dapat memperbarui lowongan milik Anda sendiri.');
        }

        $validated =$request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul_pekerjaan' => 'required|string|max:255',
            'deskripsi_tugas' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'tenggat_waktu' => 'required|date',
            'nominal_upah' => 'required|numeric|min:0',
            'status_lowongan' => 'nullable|in:terbuka,dikerjakan,selesai,ditutup',
        ]);

        $lowongan->update($validated);

        return redirect()->route('lowongan.show', $lowongan->id_lowongan)
            ->with('success', 'Lowongan berhasil diperbarui!');
    }

    /**
     * Menghapus lowongan dari database.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $lowongan = Lowongan::findOrFail($id);

        if (!in_array($user->role, ['admin', 'pemberi_kerja'])) {
            abort(403, 'Akses ditolak. Freelancer tidak dapat menghapus lowongan.');
        }

        if ($user->role === 'pemberi_kerja' && $lowongan->id_pemberi_kerja !==$user->id_user) {
            abort(403, 'Akses ditolak. Anda hanya dapat menghapus lowongan milik Anda sendiri.');
        }

        $lowongan->delete();

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus!');
    }
}