@extends('layouts.app')

@section('title', 'Daftar Lowongan')

@push('styles')
<style>
    .filter-bar {
        display: grid;
        grid-template-columns: 2fr 1.5fr 1.5fr auto;
        gap: 12px;
        align-items: end;
    }
    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
        margin-bottom: 6px;
    }
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        background: #FFFFFF;
        color: var(--text);
    }
    .form-control:focus { outline: none; border-color: var(--primary); }
    .header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .nowrap { white-space: nowrap; }
    .action-group {
        display: flex;
        gap: 6px;
        flex-wrap: nowrap;
        white-space: nowrap;
        align-items: center;
    }
    @media (max-width: 820px) {
        .filter-bar { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
@php
    $role = Auth::user()->role ?? null;
    $isFiltered = request()->filled('cari') || request()->filled('id_kategori') || request()->filled('lokasi');
@endphp

<div class="header-row">
    <div>
        @if($role === 'pemberi_kerja')
            <div style="font-size: 16px; font-weight: 700;">Lowongan Saya</div>
            <div style="font-size: 12px; color: var(--muted); margin-top: 2px;">Kelola semua lowongan pekerjaan yang Anda buat</div>
        @else
            <div style="font-size: 16px; font-weight: 700;">Katalog MicroJob & Freelance</div>
            <div style="font-size: 12px; color: var(--muted); margin-top: 2px;">Temukan atau kelola pekerjaan lokal yang tersedia</div>
        @endif
    </div>
    @if(in_array($role, ['admin', 'pemberi_kerja']))
        <a href="{{ route('lowongan.create') }}" class="btn btn-primary">+ Tambah Lowongan</a>
    @endif
</div>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="{{ route('lowongan.index') }}" class="filter-bar">
        <div class="form-group">
            <label for="cari">Cari Judul Pekerjaan</label>
            <input type="text" id="cari" name="cari" class="form-control" value="{{ request('cari') }}" placeholder="Contoh: Desain logo UMKM...">
        </div>
        <div class="form-group">
            <label for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ request('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="lokasi">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" class="form-control" value="{{ request('lokasi') }}" placeholder="Contoh: Jakarta Timur...">
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('lowongan.index') }}" class="btn btn-soft-gray" style="width: auto;">Reset</a>
        </div>
    </form>
</div>

<div class="card" style="padding: 0; overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Judul Pekerjaan</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th class="nowrap">Tenggat</th>
                <th class="nowrap">Upah</th>
                <th>Status</th>
                <th class="nowrap">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lowongan as $item)
                <tr>
                    <td>
                        <div style="font-weight: 600; color: var(--text);">{{ $item->judul_pekerjaan }}</div>
                        <div style="font-size: 12px; color: var(--muted);">Oleh: {{ $item->pemberiKerja->nama_lengkap ?? '-' }}</div>
                    </td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td class="nowrap">{{ $item->tenggat_waktu ? $item->tenggat_waktu->format('d M Y') : '-' }}</td>
                    <td class="nowrap" style="font-weight: 600;">Rp {{ number_format($item->nominal_upah, 0, ',', '.') }}</td>
                    <td>
                        @php
                            $badgeClass = match($item->status_lowongan) {
                                'terbuka' => 'badge-blue',
                                'dikerjakan' => 'badge-amber',
                                'selesai' => 'badge-green',
                                default => 'badge-red',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($item->status_lowongan) }}</span>
                    </td>
                    <td class="nowrap">
                        <div class="action-group">
                            <a href="{{ route('lowongan.show', $item->id_lowongan) }}" class="btn btn-soft-gray" style="width: auto; padding: 6px 10px;">Detail</a>

                            @if($role === 'freelancer' && $item->status_lowongan === 'terbuka')
                                <a href="{{ route('lamaran.create', ['id_lowongan' => $item->id_lowongan]) }}" class="btn btn-primary" style="padding: 6px 10px;">Lamar</a>
                            @endif

                            @if(in_array($role, ['admin', 'pemberi_kerja']))
                                <a href="{{ route('lowongan.edit', $item->id_lowongan) }}" class="btn btn-primary" style="padding: 6px 10px;">Edit</a>
                                <form method="POST" action="{{ route('lowongan.destroy', $item->id_lowongan) }}" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-soft-danger" style="width: auto; padding: 6px 10px;">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--muted); padding: 28px;">
                        @if($role === 'pemberi_kerja' && !$isFiltered)
                            Anda belum membuat lowongan.
                        @else
                            Belum ada lowongan yang sesuai filter.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection