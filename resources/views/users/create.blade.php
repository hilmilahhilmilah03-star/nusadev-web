@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="card" style="max-width:640px;">
        <h2 style="font-size:16px;font-weight:700;margin-bottom:16px;">Tambah Pengguna Baru</h2>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                @error('nama_lengkap')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                @error('email')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">Password</label>
                <input type="password" name="password" required
                        placeholder="Minimal 6 karakter"
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                @error('password')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">Role</label>
                <select name="role" required
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="pemberi_kerja" {{ old('role') === 'pemberi_kerja' ? 'selected' : '' }}>Pemberi Kerja</option>
                    <option value="freelancer" {{ old('role') === 'freelancer' ? 'selected' : '' }}>Freelancer</option>
                </select>
                @error('role')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">No. HP (Opsional)</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890"
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                @error('no_hp')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit"
                        style="background:#1D4ED8;color:#fff;border:none;padding:10px 16px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                    Simpan
                </button>
                <a href="{{ route('users.index') }}"
                    style="background:#F1F5F9;color:#334155;padding:10px 16px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection