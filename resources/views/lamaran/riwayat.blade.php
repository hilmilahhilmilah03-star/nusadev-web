@extends('layouts.app')

@php
    $role = auth()->user()->role;
    $pageTitle = match($role) {
        'pemberi_kerja' => 'Pelamar Masuk',
        'freelancer' => 'Riwayat Lamaran Saya',
        default => 'Riwayat & Manajemen Lamaran',
    };
    $labelTotal = $role === 'pemberi_kerja'
        ? 'Total Biaya Proyek Selesai (sesuai filter):'
        : 'Total Upah Proyek Selesai (sesuai filter):';
    $searchPlaceholder = $role === 'freelancer'
        ? 'Cari judul lowongan...'
        : 'Cari lowongan atau freelancer...';
    $colSpan = $role === 'admin' ? 9 : 8;
@endphp

@section('title', $pageTitle)

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:12px;">
        <p style="font-size:13px; color:#64748B;">
            {{ $labelTotal }} <strong style="color:#047857;">Rp {{ number_format($totalUpahSelesai, 0, ',', '.') }}</strong>
        </p>
        @if($role !== 'pemberi_kerja')
            <a href="{{ route('lamaran.create') }}" class="btn btn-primary">+ Ajukan Lamaran</a>
        @endif
    </div>

    <div class="card" style="margin-bottom:16px;">
        <form method="GET" action="{{ route('lamaran.riwayat') }}" style="display:flex; gap:10px; flex-wrap:wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ $searchPlaceholder }}"
                style="flex:1; min-width:200px; padding:8px 12px; border:1px solid #CBD5E1; border-radius:8px;">
            <select name="id_kategori" style="padding:8px 12px; border:1px solid #CBD5E1; border-radius:8px; background:#fff;">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ request('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <select name="status_lamaran" style="padding:8px 12px; border:1px solid #CBD5E1; border-radius:8px; background:#fff;">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status_lamaran') === 'menunggu' ? 'selected' : '' }}>menunggu</option>
                <option value="diterima" {{ request('status_lamaran') === 'diterima' ? 'selected' : '' }}>diterima</option>
                <option value="ditolak" {{ request('status_lamaran') === 'ditolak' ? 'selected' : '' }}>ditolak</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('lamaran.riwayat') }}" class="btn btn-soft-gray" style="width:auto;">Reset</a>
        </form>
    </div>

    <div class="card" style="padding:0; overflow:hidden;">
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th style="white-space: nowrap;">ID</th>
                        <th>Lowongan & Kategori</th>
                        @if($role !== 'pemberi_kerja')
                            <th>Pemberi Kerja</th>
                        @endif
                        @if($role !== 'freelancer')
                            <th>Freelancer</th>
                        @endif
                        <th style="white-space: nowrap;">Upah</th>
                        <th style="white-space: nowrap;">Tgl Lamar</th>
                        <th style="white-space: nowrap;">Tgl Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lamaran as $item)
                        @php
                            $badgeClass = match($item->status_lamaran) {
                                'diterima' => 'badge-green',
                                'ditolak' => 'badge-red',
                                default => 'badge-amber',
                            };
                        @endphp
                        <tr>
                            <td style="white-space: nowrap;">LMR-{{ str_pad($item->id_lamaran, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div style="font-weight:600;">{{ $item->lowongan?->judul_pekerjaan ?? '-' }}</div>
                                <div style="font-size:12px; color:#64748B;">{{ $item->lowongan?->kategori?->nama_kategori ?? '-' }}</div>
                            </td>
                            @if($role !== 'pemberi_kerja')
                                <td>{{ $item->lowongan?->pemberiKerja?->nama_lengkap ?? '-' }}</td>
                            @endif
                            @if($role !== 'freelancer')
                                <td>{{ $item->freelancer?->nama_lengkap ?? '-' }}</td>
                            @endif
                            <td style="white-space: nowrap;">Rp {{ number_format($item->lowongan?->nominal_upah ?? 0, 0, ',', '.') }}</td>
                            <td style="white-space: nowrap;">{{ $item->tanggal_lamar?->format('d M Y') ?? '-' }}</td>
                            <td style="white-space: nowrap;">{{ $item->tanggal_selesai?->format('d M Y') ?? '-' }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $item->status_lamaran }}</span></td>
                            <td>
                                @if(in_array($role, ['admin', 'pemberi_kerja']))
                                    <div style="display:flex; gap:6px; flex-wrap:nowrap;">
                                        @if($item->status_lamaran === 'menunggu')
                                            <form method="POST" action="{{ route('lamaran.terima', $item->id_lamaran) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-primary" style="padding:4px 10px; font-size:12px; background:#059669;">Terima</button>
                                            </form>
                                            <form method="POST" action="{{ route('lamaran.tolak', $item->id_lamaran) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-soft-danger" style="padding:4px 10px; font-size:12px; width:auto;">Tolak</button>
                                            </form>
                                        @elseif($item->status_lamaran === 'diterima' && ! $item->tanggal_selesai)
                                            <form method="POST" action="{{ route('lamaran.selesai', $item->id_lamaran) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-primary" style="padding:4px 10px; font-size:12px; white-space:nowrap;">Tandai Selesai</button>
                                            </form>
                                        @else
                                            <span style="color:#94A3B8; font-size:12px;">—</span>
                                        @endif
                                    </div>
                                @else
                                    <span style="color:#94A3B8; font-size:12px;">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $colSpan }}" style="text-align:center; color:#64748B; padding:28px;">Belum ada data lamaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($lamaran->hasPages())
            <div style="padding:14px 16px; border-top:1px solid #E2E8F0;">
                {{ $lamaran->links() }}
            </div>
        @endif
    </div>
@endsection
