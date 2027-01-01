@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
    {{-- 4 Kartu KPI Dinamis per Role --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:20px;">
        @foreach($kpiCards as $card)
            <div class="card" style="padding:18px;">
                <div style="font-size:13px;color:#64748B;font-weight:600;margin-bottom:8px;">{{ $card['label'] }}</div>
                <div style="font-size:{{ is_string($card['value']) ? '22px' : '28px' }};font-weight:700;color:#0F172A;">
                    {{ $card['value'] }}
                </div>
                <div style="font-size:12px;color:{{ $card['color'] }};margin-top:4px;">{{ $card['subtext'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- Tabel Lamaran Terbaru per Role --}}
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:8px;">
            <h2 style="font-size:16px;font-weight:700;">{{ $judulTabel }}</h2>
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
                        <th>{{ $kolomPihak }}</th>
                        <th>Lowongan</th>
                        <th>Status</th>
                        <th>Tanggal Lamar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lamaranTerbaru as $item)
                        @php
                            $tglLamar = $item->tanggal_lamar ?? $item->created_at;
                        @endphp
                        <tr>
                            <td style="white-space:nowrap;">LMR-{{ str_pad($item->id_lamaran, 3, '0', STR_PAD_LEFT) }}</td>
                            <td style="font-weight:600;">
                                {{ $kolomPihak === 'Pemberi Kerja'
                                    ? ($item->lowongan?->pemberiKerja?->nama_lengkap ?? '-')
                                    : ($item->freelancer?->nama_lengkap ?? '-') }}
                            </td>
                            <td>{{ $item->lowongan?->judul_pekerjaan ?? '-' }}</td>
                            <td style="white-space:nowrap;">
                                @if($item->status_lamaran === 'diterima')
                                    <span style="background:#DCFCE7;color:#166534;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:600;">Diterima</span>
                                    @if($item->lowongan?->status_lowongan === 'selesai')
                                        <span style="display:block;font-size:11px;color:#64748B;margin-top:2px;">Proyek selesai</span>
                                    @endif
                                @elseif($item->status_lamaran === 'ditolak')
                                    <span style="background:#FEE2E2;color:#991B1B;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:600;">Ditolak</span>
                                @else
                                    <span style="background:#FEF3C7;color:#92400E;padding:3px 8px;border-radius:999px;font-size:12px;font-weight:600;">Menunggu</span>
                                @endif
                            </td>
                            <td style="white-space:nowrap;">
                                {{ $tglLamar ? \Carbon\Carbon::parse($tglLamar)->format('d/m/Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:#64748B;padding:24px;">
                                {{ $pesanKosong }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection