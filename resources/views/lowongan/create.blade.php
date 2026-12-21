@extends('layouts.app')

@section('title', 'Tambah Lowongan')

@push('styles')
<style>
    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        background: #FFFFFF;
    }
    .form-control:focus { outline: none; border-color: var(--primary); }
    .err-msg { color: var(--danger-text); font-size: 12px; margin-top: 4px; }
    @media (max-width: 760px) { .form-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div style="margin-bottom: 16px;">
    <a href="{{ route('lowongan.index') }}" class="btn btn-soft-gray" style="width: auto;">← Kembali ke Daftar Lowongan</a>
</div>

<div class="card" style="max-width: 820px;">
    <div style="font-size: 16px; font-weight: 700; margin-bottom: 18px;">Buat Lowongan Micro-Job Baru</div>

    <form method="POST" action="{{ route('lowongan.store') }}">
        @csrf

        <div class="form-group">
            <label for="judul_pekerjaan">Judul Pekerjaan</label>
            <input type="text" id="judul_pekerjaan" name="judul_pekerjaan" class="form-control" value="{{ old('judul_pekerjaan') }}" placeholder="Contoh: Bikin Konten Reels Produk Makanan" required>
            @error('judul_pekerjaan') <div class="err-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="id_kategori">Kategori Jasa</label>
                <select id="id_kategori" name="id_kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori') <div class="err-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" class="form-control" value="{{ old('lokasi') }}" placeholder="Contoh: Cempaka Putih, Jakarta Pusat" required>
                @error('lokasi') <div class="err-msg">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="tenggat_waktu">Tenggat Waktu</label>
                <input type="date" id="tenggat_waktu" name="tenggat_waktu" class="form-control" value="{{ old('tenggat_waktu') }}" required>
                @error('tenggat_waktu') <div class="err-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="nominal_upah">Nominal Upah (Rp)</label>
                <input type="number" id="nominal_upah" name="nominal_upah" class="form-control" value="{{ old('nominal_upah') }}" min="0" placeholder="Contoh: 150000" required>
                @error('nominal_upah') <div class="err-msg">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="deskripsi_tugas">Deskripsi Tugas</label>
            <textarea id="deskripsi_tugas" name="deskripsi_tugas" rows="5" class="form-control" placeholder="Jelaskan detail pekerjaan, hasil yang diharapkan, dll..." required>{{ old('deskripsi_tugas') }}</textarea>
            @error('deskripsi_tugas') <div class="err-msg">{{ $message }}</div> @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan Lowongan</button>
            <a href="{{ route('lowongan.index') }}" class="btn btn-soft-gray" style="width: auto;">Batal</a>
        </div>
    </form>
</div>
@endsection