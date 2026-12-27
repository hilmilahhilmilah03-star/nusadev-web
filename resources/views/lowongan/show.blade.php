@extends('layouts.app')

@section('title', 'Detail Lowongan')

@section('content')
@php $role = Auth::user()->role ?? null; @endphp

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
    <a href="{{ route('lowongan.index') }}" class="btn btn-soft-gray" style="width: auto;">← Kembali ke Daftar Lowongan</a>
    <div style="display: flex; gap: 8px;">
        @if($role === 'freelancer' && $lowongan->status_lowongan === 'terbuka')
            <a href="{{ route('lamaran.create', ['id_lowongan' => $lowongan->id_lowongan]) }}" class="btn btn-primary">Lamar Sekarang</a>
        @endif

        @if($role === 'admin' || ($role === 'pemberi_kerja' && $lowongan->id_pemberi_kerja === Auth::user()->id_user))
            <a href="{{ route('lowongan.edit', $lowongan->id_lowongan) }}" class="btn btn-primary">Edit Lowongan</a>
            <form method="POST" action="{{ route('lowongan.destroy', $lowongan->id_lowongan) }}" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-soft-danger" style="width: auto;">Hapus</button>
            </form>
        @endif
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; border-bottom: 1px solid var(--border); padding-bottom: 16px; margin-bottom: 16px;">
        <div>
            <div style="font-size: 20px; font-weight: 700;">{{ $lowongan->judul_pekerjaan }}</div>
            <div style="font-size: 13px; color: var(--muted); margin-top: 6px;">
                Kategori: <strong>{{ $lowongan->kategori->nama_kategori ?? '-' }}</strong> ·
                Diposting oleh: <strong>{{ $lowongan->pemberiKerja->nama_lengkap ?? '-' }}</strong>
            </div>
        </div>
        @php
            $badgeClass = match($lowongan->status_lowongan) {
                'terbuka' => 'badge-blue',
                'dikerjakan' => 'badge-amber',
                'selesai' => 'badge-green',
                default => 'badge-red',
            };
        @endphp
        <span class="badge {{ $badgeClass }}">{{ ucfirst($lowongan->status_lowongan) }}</span>
    </div>

    <div class="kpi-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
        <div>
            <div class="kpi-label">Nominal Upah</div>
            <div class="kpi-val" style="font-size: 20px; color: var(--primary);">Rp {{ number_format($lowongan->nominal_upah, 0, ',', '.') }}</div>
        </div>
        <div>
            <div class="kpi-label">Lokasi</div>
            <div class="kpi-val" style="font-size: 16px;">{{ $lowongan->lokasi }}</div>
        </div>
        <div>
            <div class="kpi-label">Tenggat Waktu</div>
            <div class="kpi-val" style="font-size: 16px;">{{ $lowongan->tenggat_waktu ? $lowongan->tenggat_waktu->format('d M Y') : '-' }}</div>
        </div>
    </div>

    <div>
        <div style="font-size: 13px; font-weight: 600; color: var(--muted); margin-bottom: 6px;">Deskripsi Tugas</div>
        <div style="line-height: 1.6; white-space: pre-line;">{{ $lowongan->deskripsi_tugas }}</div>
    </div>

    <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border);">
        <div style="font-size: 13px; color: var(--muted);">
            Total pelamar saat ini: <strong>{{ $lowongan->lamaran->count() }} orang</strong>
        </div>
    </div>
</div>
@endsection