@extends('layouts.app')

@section('title', 'Master Pengguna')

@section('content')
    @if(session('success'))
        <div style="background:#DCFCE7;color:#166534;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#FEE2E2;color:#991B1B;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:12px;flex-wrap:wrap;">
            <h2 style="font-size:16px;font-weight:700;">Daftar Pengguna</h2>
            <a href="{{ route('users.create') }}"
                style="background:#1D4ED8;color:#fff;padding:8px 14px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">
                + Tambah Pengguna
            </a>
        </div>

        <form method="GET" action="{{ route('users.index') }}" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
                    style="padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;min-width:220px;">
            <select name="role" style="padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="pemberi_kerja" {{ request('role') === 'pemberi_kerja' ? 'selected' : '' }}>Pemberi Kerja</option>
                <option value="freelancer" {{ request('role') === 'freelancer' ? 'selected' : '' }}>Freelancer</option>
            </select>
            <button type="submit"
                    style="background:#0F172A;color:#fff;border:none;padding:8px 14px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                Filter
            </button>
            @if(request('q') || request('role'))
                <a href="{{ route('users.index') }}"
                    style="background:#F1F5F9;color:#334155;padding:8px 12px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">
                    Reset
                </a>
            @endif
        </form>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>No. HP</th>
                        <th style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $item)
                        <tr>
                            <td>US-{{ str_pad($item->id_user, 3, '0', STR_PAD_LEFT) }}</td>
                            <td style="font-weight:600;">{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->email }}</td>
                            <td>
                                @if($item->role === 'admin')
                                    <span style="background:#FEE2E2;color:#991B1B;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:600;">Admin</span>
                                @elseif($item->role === 'pemberi_kerja')
                                    <span style="background:#DBEAFE;color:#1E40AF;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:600;">Pemberi Kerja</span>
                                @else
                                    <span style="background:#DCFCE7;color:#166534;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:600;">Freelancer</span>
                                @endif
                            </td>
                            <td>{{ $item->no_hp ?: '-' }}</td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    <a href="{{ route('users.edit', $item->id_user) }}"
                                        style="background:#E0E7FF;color:#1D4ED8;padding:6px 10px;border-radius:6px;text-decoration:none;font-size:13px;font-weight:600;">
                                        Edit
                                    </a>
                                    @if((int) $item->id_user !== (int) auth()->id())
                                        <form action="{{ route('users.destroy', $item->id_user) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    style="background:#FEE2E2;color:#B91C1C;border:none;padding:6px 10px;border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;color:#64748B;padding:24px;">
                                Tidak ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection