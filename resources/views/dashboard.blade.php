@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
    <div class="kpi-grid">
        <div class="card">
            <div class="kpi-label">Total Lowongan Terbuka</div>
            <div class="kpi-val">{{ $totalLowonganTerbuka }}</div>
        </div>
        <div class="card">
            <div class="kpi-label">Total Pengguna Terdaftar</div>
            <div class="kpi-val">{{ $totalPengguna }}</div>
        </div>
        <div class="card">
            <div class="kpi-label">Proyek Sedang Dikerjakan</div>
            <div class="kpi-val">{{ $totalSedangDikerjakan }}</div>
        </div>
        <div class="card">
            <div class="kpi-label">Total Upah Proyek Selesai</div>
            <div class="kpi-val" style="font-size: 20px;">Rp {{ number_format($totalUpahSelesai, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size: 16px; font-weight: 700; margin-bottom: 14px;">Lamaran Terbaru</h2>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Lowongan</th>
                        <th>Kategori</th>
                        <th>Freelancer</th>
                        <th>Nominal Upah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lamaranTerbaru as $item)
                        @php
                            $badgeClass = match($item->status_lamaran) {
                                'diterima' => 'badge-green',
                                'ditolak' => 'badge-red',
                                default => 'badge-amber',
                            };
                        @endphp
                        <tr>
                            <td>LMR-{{ str_pad($item->id_lamaran, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $item->lowongan?->judul_pekerjaan ?? '-' }}</td>
                            <td>{{ $item->lowongan?->kategori?->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->freelancer?->nama_lengkap ?? '-' }}</td>
                            <td>Rp {{ number_format($item->lowongan?->nominal_upah ?? 0, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $item->status_lamaran }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #64748B; padding: 24px;">
                                Belum ada data lamaran di database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection