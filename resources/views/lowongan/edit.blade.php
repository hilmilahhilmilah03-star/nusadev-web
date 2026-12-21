@extends('layouts.app')

@section('title', 'Edit Lowongan')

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
    <a href="{{ route('lowongan.show', $lowongan->id_lowongan) }}" class="btn btn-soft-gray" style="width: auto;">← Kembali ke Detail</a>
</div>

<div class="card" style="max-width: 820px;">
    <div style="font-size: 16px; font-weight: 700; margin-bottom: 18px;">Edit Lowongan</div>

    <form method="POST" action="{{ route('lowongan.update', $lowongan->id_lowongan) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="judul_pekerjaan">Judul Pekerjaan</label>
            <input type="text" id="judul_pekerjaan" name="judul_pekerjaan" class="form-control" value="{{ old('judul_pekerjaan', $lowongan->judul_pekerjaan) }}" required>
            @error('judul_pekerjaan') <div class="err-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="id_kategori">Kategori Jasa</label>
                <select id="id_kategori" name="id_kategori" class="form-control" required>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ old('id_kategori', $lowongan->id_kategori) == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori') <div class="err-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" class="form-control" value="{{ old('lokasi', $lowongan->lokasi) }}" required>
                @error('lokasi') <div class="err-msg">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="tenggat_waktu">Tenggat Waktu</label>
                <input type="date" id="tenggat_waktu" name="tenggat_waktu" class="form-control" value="{{ old('tenggat_waktu', $lowongan->tenggat_waktu ? $lowongan->tenggat_waktu->format('Y-m-d') : '') }}" required>
                @error('tenggat_waktu') <div class="err-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="nominal_upah">Nominal Upah (Rp)</label>
                <input type="number" id="nominal_upah" name="nominal_upah" class="form-control" value="{{ old('nominal_upah', $lowongan->nominal_upah) }}" min="0" required>
                @error('nominal_upah') <div class="err-msg">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="status_lowongan">Status Lowongan</label>
            <select id="status_lowongan" name="status_lowongan" class="form-control">
                @foreach(['terbuka', 'dikerjakan', 'selesai', 'ditutup'] as $st)
                    <option value="{{ $st }}" {{ old('status_lowongan', $lowongan->status_lowongan) == $st ? 'selected' : '' }}>
                        {{ ucfirst($st) }}
                    </option>
                @endforeach
            </select>
            @error('status_lowongan') <div class="err-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi_tugas">Deskripsi Tugas</label>
            <textarea id="deskripsi_tugas" name="deskripsi_tugas" rows="5" class="form-control" required>{{ old('deskripsi_tugas', $lowongan->deskripsi_tugas) }}</textarea>
            @error('deskripsi_tugas') <div class="err-msg">{{ $message }}</div> @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('lowongan.show', $lowongan->id_lowongan) }}" class="btn btn-soft-gray" style="width: auto;">Batal</a>
        </div>
    </form>
</div>
@endsection