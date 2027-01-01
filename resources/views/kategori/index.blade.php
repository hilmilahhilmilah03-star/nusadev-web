@extends('layouts.app')

@section('title', 'Master Kategori')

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
            <h2 style="font-size:16px;font-weight:700;">Daftar Kategori Pekerjaan</h2>
            <a href="{{ route('kategori.create') }}"
                style="background:#1D4ED8;color:#fff;padding:8px 14px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">
                + Tambah Kategori
            </a>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $item)
                        <tr>
                            <td>KT-{{ str_pad($item->id_kategori, 3, '0', STR_PAD_LEFT) }}</td>
                            <td style="font-weight:600;">{{ $item->nama_kategori }}</td>
                            <td>{{ $item->deskripsi_kategori ?: '-' }}</td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    <a href="{{ route('kategori.edit', $item->id_kategori) }}"
                                        style="background:#E0E7FF;color:#1D4ED8;padding:6px 10px;border-radius:6px;text-decoration:none;font-size:13px;font-weight:600;">
                                        Edit
                                    </a>
                                    <form action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                style="background:#FEE2E2;color:#B91C1C;border:none;padding:6px 10px;border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;color:#64748B;padding:24px;">
                                Belum ada data kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection