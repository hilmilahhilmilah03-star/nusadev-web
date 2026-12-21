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
        $query = Lowongan::with(['kategori', 'pemberiKerja'])->latest();

        // Filter berdasarkan kategori jika dipilih
        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }

        // Filter berdasarkan lokasi jika diisi
        if ($request->filled('lokasi')) {
            $query->where('lokasi', 'like', '%' . $request->lokasi . '%');
        }

        // Pencarian judul pekerjaan jika diisi
        if ($request->filled('cari')) {
            $query->where('judul_pekerjaan', 'like', '%' . $request->cari . '%');
        }

        $lowongan = $query->get();
        $kategori = Kategori::all();

        return view('lowongan.index', compact('lowongan', 'kategori'));
    }

    /**
     * Menampilkan form tambah lowongan baru.
     */
    public function create()
    {
        $kategori = Kategori::all();

        return view('lowongan.create', compact('kategori'));
    }

    /**
     * Menyimpan lowongan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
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
        $lowongan = Lowongan::findOrFail($id);
        $kategori = Kategori::all();

        return view('lowongan.edit', compact('lowongan', 'kategori'));
    }

    /**
     * Memperbarui data lowongan di database.
     */
    public function update(Request $request, $id)
    {
        $lowongan = Lowongan::findOrFail($id);

        $validated = $request->validate([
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
        $lowongan = Lowongan::findOrFail($id);
        $lowongan->delete();

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus!');
    }
}