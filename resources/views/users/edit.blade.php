@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="card" style="max-width:640px;">
        <h2 style="font-size:16px;font-weight:700;margin-bottom:16px;">Edit Data Pengguna</h2>

        <form action="{{ route('users.update', $user->id_user) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                @error('nama_lengkap')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                @error('email')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">Password Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter"
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                @error('password')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">Role</label>
                <select name="role" required
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="pemberi_kerja" {{ old('role', $user->role) === 'pemberi_kerja' ? 'selected' : '' }}>Pemberi Kerja</option>
                    <option value="freelancer" {{ old('role', $user->role) === 'freelancer' ? 'selected' : '' }}>Freelancer</option>
                </select>
                @error('role')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:14px;font-weight:600;margin-bottom:6px;">No. HP (Opsional)</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                        style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                @error('no_hp')
                    <div style="color:#DC2626;font-size:13px;margin-top:4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit"
                        style="background:#1D4ED8;color:#fff;border:none;padding:10px 16px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                    Perbarui
                </button>
                <a href="{{ route('users.index') }}"
                    style="background:#F1F5F9;color:#334155;padding:10px 16px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection