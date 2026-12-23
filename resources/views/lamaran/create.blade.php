@extends('layouts.app')

@section('title', 'Ajukan Lamaran')

@section('content')
    <div style="font-size: 13px; color: #64748B; margin-bottom: 16px;">
        Dashboard &gt; Transaksi Lamaran &gt; <strong style="color: #0F172A;">Ajukan Lamaran</strong>
    </div>

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 20px; align-items: start;">
        <div class="card">
            <h2 style="font-size: 16px; font-weight: 700; margin-bottom: 16px;">Form Pengajuan Lamaran</h2>

            <form method="POST" action="{{ route('lamaran.store') }}">
                @csrf

                <div style="margin-bottom: 14px;">
                    <label for="id_lowongan" style="display:block; font-weight:600; font-size:13px; margin-bottom:6px;">Pilih Lowongan (Terbuka)</label>
                    <select id="id_lowongan" name="id_lowongan" required
                        style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; background:#fff;">
                        <option value="">-- Pilih Lowongan --</option>
                        @foreach($lowonganList as $lw)
                            <option value="{{ $lw->id_lowongan }}"
                                data-judul="{{ $lw->judul_pekerjaan }}"
                                data-kategori="{{ $lw->kategori?->nama_kategori ?? '-' }}"
                                data-pemberi="{{ $lw->pemberiKerja?->nama_lengkap ?? '-' }}"
                                data-lokasi="{{ $lw->lokasi }}"
                                data-tenggat="{{ $lw->tenggat_waktu?->format('d M Y') ?? '-' }}"
                                data-upah="Rp {{ number_format($lw->nominal_upah, 0, ',', '.') }}"
                                {{ (old('id_lowongan', $selectedLowonganId) == $lw->id_lowongan) ? 'selected' : '' }}>
                                {{ $lw->judul_pekerjaan }} ({{ $lw->kategori?->nama_kategori }}) — Rp {{ number_format($lw->nominal_upah, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if(auth()->user()->role !== 'freelancer')
                    <div style="margin-bottom: 14px;">
                        <label for="id_freelancer" style="display:block; font-weight:600; font-size:13px; margin-bottom:6px;">Pilih Freelancer</label>
                        <select id="id_freelancer" name="id_freelancer" required
                            style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; background:#fff;">
                            <option value="">-- Pilih Freelancer --</option>
                            @foreach($freelancerList as $fl)
                                <option value="{{ $fl->id_user }}" {{ old('id_freelancer') == $fl->id_user ? 'selected' : '' }}>
                                    {{ $fl->nama_lengkap }} — {{ $fl->alamat_lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div style="margin-bottom: 14px;">
                        <label style="display:block; font-weight:600; font-size:13px; margin-bottom:6px;">Pelamar</label>
                        <input type="text" value="{{ auth()->user()->nama_lengkap }}" readonly
                            style="width:100%; padding:10px 12px; border:1px solid #E2E8F0; border-radius:8px; background:#F8FAFC; color:#475569;">
                    </div>
                @endif

                <div style="margin-bottom: 14px;">
                    <label for="catatan_penawaran" style="display:block; font-weight:600; font-size:13px; margin-bottom:6px;">Catatan Penawaran</label>
                    <textarea id="catatan_penawaran" name="catatan_penawaran" rows="4" required
                        placeholder="Tulis pengalaman relevan, estimasi selesai, atau penawaran singkat..."
                        style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-family:inherit;">{{ old('catatan_penawaran') }}</textarea>
                </div>

                <div style="margin-bottom: 18px;">
                    <label style="display:block; font-weight:600; font-size:13px; margin-bottom:6px;">Tanggal Lamar</label>
                    <input type="text" value="{{ now()->format('d M Y, H:i') }}" readonly
                        style="width:100%; padding:10px 12px; border:1px solid #E2E8F0; border-radius:8px; background:#F8FAFC; color:#475569;">
                </div>

                <div style="display:flex; gap:10px;">
                    <a href="{{ route('lamaran.riwayat') }}" class="btn btn-soft-gray" style="width:auto;">Kembali</a>
                    <button type="submit" class="btn btn-primary">Kirim Lamaran</button>
                </div>
            </form>
        </div>

        <div class="card" style="background: #EFF6FF; border-color: #BFDBFE;">
            <h3 style="font-size: 15px; font-weight: 700; color: #1E3A8A; margin-bottom: 14px;">Ringkasan Lowongan</h3>
            <div style="display:grid; gap:10px; font-size:13px;">
                <div><span style="color:#64748B;">Judul:</span> <strong id="r-judul">-</strong></div>
                <div><span style="color:#64748B;">Kategori:</span> <span class="badge badge-blue" id="r-kategori">-</span></div>
                <div><span style="color:#64748B;">Pemberi Kerja:</span> <strong id="r-pemberi">-</strong></div>
                <div><span style="color:#64748B;">Lokasi:</span> <strong id="r-lokasi">-</strong></div>
                <div><span style="color:#64748B;">Tenggat Waktu:</span> <strong id="r-tenggat">-</strong></div>
                <div style="border-top: 1px solid #BFDBFE; padding-top: 12px; margin-top: 4px;">
                    <div style="color:#64748B; font-size:12px;">Nominal Upah</div>
                    <div id="r-upah" style="font-size: 22px; font-weight: 700; color: #2563EB; margin-top: 2px;">Rp 0</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const selectLowongan = document.getElementById('id_lowongan');
        function updateRingkasan() {
            const opt = selectLowongan.options[selectLowongan.selectedIndex];
            document.getElementById('r-judul').textContent = opt?.dataset.judul || '-';
            document.getElementById('r-kategori').textContent = opt?.dataset.kategori || '-';
            document.getElementById('r-pemberi').textContent = opt?.dataset.pemberi || '-';
            document.getElementById('r-lokasi').textContent = opt?.dataset.lokasi || '-';
            document.getElementById('r-tenggat').textContent = opt?.dataset.tenggat || '-';
            document.getElementById('r-upah').textContent = opt?.dataset.upah || 'Rp 0';
        }
        selectLowongan.addEventListener('change', updateRingkasan);
        updateRingkasan();
    </script>
@endsection
