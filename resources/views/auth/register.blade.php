<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — NusaDev</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: #F8FAFC;
            color: #0F172A;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 30px;
            width: 100%;
            max-width: 480px;
        }
        h1 { font-size: 20px; font-weight: 700; text-align: center; }
        .sub { font-size: 13px; color: #64748B; text-align: center; margin-top: 6px; margin-bottom: 20px; }
        .field { margin-bottom: 14px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #334155; }
        input, select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            background: #FFFFFF;
        }
        input:focus, select:focus { outline: none; border-color: #3B82F6; box-shadow: 0 0 0 3px #EFF6FF; }
        .btn-submit {
            width: 100%;
            padding: 11px;
            background: #2563EB;
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }
        .btn-submit:hover { background: #1D4ED8; }
        .alert-error {
            background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA;
            padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 14px;
        }
        .footer-link { text-align: center; margin-top: 16px; font-size: 13px; color: #64748B; }
        .footer-link a { color: #2563EB; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h1>Daftar Akun NusaDev</h1>
        <p class="sub">Pilih peran sebagai Pemberi Kerja atau Freelancer</p>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.process') }}">
            @csrf
            <div class="field">
                <label for="nama_lengkap">Nama Lengkap / Usaha</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="row">
                <div class="field">
                    <label for="role">Daftar Sebagai</label>
                    <select id="role" name="role" required>
                        <option value="pemberi_kerja" {{ old('role') === 'pemberi_kerja' ? 'selected' : '' }}>Pemberi Kerja</option>
                        <option value="freelancer" {{ old('role') === 'freelancer' ? 'selected' : '' }}>Freelancer</option>
                    </select>
                </div>
                <div class="field">
                    <label for="no_hp">No. HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
                </div>
            </div>
            <div class="field">
                <label for="alamat_lokasi">Alamat / Lokasi</label>
                <input type="text" id="alamat_lokasi" name="alamat_lokasi" value="{{ old('alamat_lokasi') }}" placeholder="Kecamatan, Kota" required>
            </div>
            <div class="row">
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>
            <button type="submit" class="btn-submit">Buat Akun</button>
        </form>

        <div class="footer-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</body>
</html>