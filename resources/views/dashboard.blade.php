@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
    {{-- 4 Kartu KPI --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:20px;">
        <div class="card" style="padding:18px;">
            <div style="font-size:13px;color:#64748B;font-weight:600;margin-bottom:8px;">Lowongan Terbuka</div>
            <div style="font-size:28px;font-weight:700;color:#0F172A;">{{ $totalLowonganTerbuka }}</div>
            <div style="font-size:12px;color:#1D4ED8;margin-top:4px;">Siap dilamar freelancer</div>
        </div>

        <div class="card" style="padding:18px;">
            <div style="font-size:13px;color:#64748B;font-weight:600;margin-bottom:8px;">Total Pengguna</div>
            <div style="font-size:28px;font-weight:700;color:#0F172A;">{{ $totalPengguna }}</div>
            <div style="font-size:12px;color:#059669;margin-top:4px;">Admin, UMKM & Freelancer</div>
        </div>

        <div class="card" style="padding:18px;">
            <div style="font-size:13px;color:#64748B;font-weight:600;margin-bottom:8px;">Sedang Dikerjakan</div>
            <div style="font-size:28px;font-weight:700;color:#0F172A;">{{ $totalSedangDikerjakan }}</div>
            <div style="font-size:12px;color:#D97706;margin-top:4px;">Proyek aktif berjalan</div>
        </div>

        <div class="card" style="padding:18px;">
            <div style="font-size:13px;color:#64748B;font-weight:600;margin-bottom:8px;">Total Upah Selesai</div>
            <div style="font-size:24px;font-weight:700;color:#0F172A;">Rp {{ number_format($totalUpahSelesai, 0, ',', '.') }}</div>
            <div style="font-size:12px;color:#475569;margin-top:4px;">Total proyek selesai</div>
        </div>
    </div>

    {{-- Tabel Lamaran Terbaru --}}
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:8px;">
            <h2 style="font-size:16px;font-weight:700;">Lamaran Terbaru</h2>
            <a href="{{ route('lamaran.riwayat') }}"
                style="font-size:13px;color:#1D4ED8;text-decoration:none;font-weight:600;">
                Lihat Semua →
            </a>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Freelancer</th>
                        <th>Lowongan</th>
                        <th>Status</th>
                        <th>Tanggal Lamar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lamaranTerbaru as $item)
                        <tr>
                            <td>LM-{{ str_pad($item->id_lamaran, 3, '0', STR_PAD_LEFT) }}</td>
                            <td style="font-weight:600;">{{ $item->freelancer->nama_lengkap ?? '-' }}</td>
                            <td>{{ $item->lowongan->judul ?? '-' }}</td>
                            <td>
                                @if($item->status === 'diterima')
                                    <span style="background:#DCFCE7;color:#166534;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:600;">Diterima</span>
                                @elseif($item->status === 'ditolak')
                                    <span style="background:#FEE2E2;color:#991B1B;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:600;">Ditolak</span>
                                @else
                                    <span style="background:#FEF3C7;color:#92400E;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:600;">Menunggu</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:#64748B;padding:24px;">
                                Belum ada data lamaran terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection