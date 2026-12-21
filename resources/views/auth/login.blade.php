<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — NusaDev</title>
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
            padding: 32px;
            width: 100%;
            max-width: 420px;
        }
        h1 { font-size: 21px; font-weight: 700; color: #0F172A; text-align: center; }
        .sub { font-size: 13px; color: #64748B; text-align: center; margin-top: 6px; margin-bottom: 24px; }
        .field { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155; }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
        }
        input:focus { outline: none; border-color: #3B82F6; box-shadow: 0 0 0 3px #EFF6FF; }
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
            margin-top: 4px;
        }
        .btn-submit:hover { background: #1D4ED8; }
        .alert-success {
            background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;
            padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 16px;
        }
        .alert-error {
            background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA;
            padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 16px;
        }
        .footer-link { text-align: center; margin-top: 18px; font-size: 13px; color: #64748B; }
        .footer-link a { color: #2563EB; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h1>NusaDev — Micro-Job Lokal</h1>
        <p class="sub">Portal Freelance Desain, Media Sosial & Bantuan Harian</p>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@nusadev.test" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-submit">Masuk</button>
        </form>

        <div class="footer-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
    </div>
</body>
</html>