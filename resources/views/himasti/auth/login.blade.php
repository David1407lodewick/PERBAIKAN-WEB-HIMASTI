<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — HIMASTI IT Del</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<div class="auth-split">
    {{-- Panel Kiri Navy sesuai Figma --}}
    <section class="auth-brand-panel">
        <a href="{{ route('beranda') }}" class="row" style="text-decoration:none">
            <img src="{{ asset('img/himasti-logo-light.png') }}" alt="Logo HIMASTI IT Del" style="height:44px">
            <strong style="font-family:var(--display);font-size:20px;color:#fff">HIMASTI IT Del</strong>
        </a>

        <div class="stack" style="gap:18px;max-width:460px;margin:32px 0">
            <span class="badge-accent-pill" style="width:fit-content">Portal Resmi S1 Informatika</span>
            <h1>Masuk ke HIMASTI untuk mengakses layanan.</h1>
            <p style="color:#CFE0F5;font-size:15.5px">
                Anggota mahasiswa S1 Informatika masuk menggunakan <strong>Akun SDI</strong>. Pengurus himpunan masuk menggunakan <strong>Akun Pengurus</strong> sesuai peran masing-masing.
            </p>
        </div>

        <div class="row" style="justify-content:space-between;font-size:13.5px;color:#CFE0F5">
            <a href="{{ route('beranda') }}" style="color:#FFFFFF;font-weight:700;text-decoration:none">&larr; Kembali ke Beranda Publik</a>
        </div>
    </section>

    {{-- Panel Kanan Formulir Login --}}
    <section class="auth-form-panel">
        <div class="auth-card">
            <div class="tabs" style="margin-bottom:22px">
                <a href="{{ route('login', ['tab' => 'anggota']) }}" class="tab-link {{ $activeTab === 'anggota' ? 'active' : '' }}" style="flex:1;justify-content:center">
                    Anggota (Akun SDI)
                </a>
                <a href="{{ route('login', ['tab' => 'pengurus']) }}" class="tab-link {{ $activeTab === 'pengurus' ? 'active' : '' }}" style="flex:1;justify-content:center">
                    Pengurus HIMASTI
                </a>
            </div>

            @if(($state ?? 'normal') === 'gagal')
                <div class="alert alert-err" role="alert">
                    <strong>Login Gagal!</strong><br>
                    {{ $errorMsg ?? 'Username atau kata sandi salah.' }}
                </div>
            @elseif(($state ?? 'normal') === 'dikunci')
                <div class="alert alert-err" role="alert" style="border-width:2px">
                    <strong>Akun Terkunci Sementara ({{ $sisaMenit ?? 15 }} Menit)</strong><br>
                    {{ $errorMsg ?? 'Terlalu banyak percobaan login gagal berturut-turut.' }}
                </div>
            @elseif(($state ?? 'normal') === 'expired')
                <div class="alert alert-warn" role="alert">
                    <strong>Sesi Login Berakhir</strong><br>
                    {{ $errorMsg ?? 'Sesi login Anda telah habis. Silakan masuk kembali.' }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-err" role="alert">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-ok" role="status">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-err" role="alert">{{ $errors->first() }}</div>
            @endif

            @if($activeTab === 'anggota')
                <div class="stack" style="gap:14px">
                    <div>
                        <h2 style="font-size:22px">Masuk sebagai Anggota</h2>
                        <p class="muted" style="font-size:14px;margin-top:4px">Khusus mahasiswa Program Studi S1 Informatika IT Del melalui Akun SDI.</p>
                    </div>
                    <form method="POST" action="{{ route('login.anggota') }}" class="stack">
                        @csrf
                        <div class="field">
                            <label for="sdi_identifier">NIM atau Email SDI</label>
                            <input id="sdi_identifier" name="sdi_identifier" type="text" class="input" value="{{ old('sdi_identifier') }}" placeholder="Masukkan NIM atau email SDI Anda" required autofocus>
                        </div>
                        <div class="field">
                            <label for="sdi_password">Kata Sandi SDI</label>
                            <input id="sdi_password" name="password" type="password" class="input" placeholder="Masukkan kata sandi SDI" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%">Masuk dengan Akun SDI</button>
                    </form>
                </div>
            @else
                <div class="stack" style="gap:14px">
                    <div>
                        <h2 style="font-size:22px">Masuk sebagai Pengurus</h2>
                        <p class="muted" style="font-size:14px;margin-top:4px">Masuk menggunakan akun pengurus HIMASTI untuk mengakses Panel Pengurus.</p>
                    </div>
                    <form method="POST" action="{{ route('login.pengurus') }}" class="stack">
                        @csrf
                        <div class="field">
                            <label for="username">Username Pengurus</label>
                            <input id="username" name="username" type="text" class="input" value="{{ $oldUsername ?? old('username') }}" placeholder="Masukkan username pengurus" required {{ ($state ?? '') === 'dikunci' ? 'disabled' : '' }}>
                        </div>
                        <div class="field">
                            <label for="password">Kata Sandi</label>
                            <input id="password" name="password" type="password" class="input" placeholder="Masukkan kata sandi pengurus" required {{ ($state ?? '') === 'dikunci' ? 'disabled' : '' }}>
                        </div>
                        @if(($state ?? '') === 'dikunci')
                            <button type="button" class="btn btn-primary" style="width:100%;opacity:.55;cursor:not-allowed" disabled>
                                Masuk Dikunci ({{ $sisaMenit ?? 15 }} Menit)
                            </button>
                        @else
                            <button type="submit" class="btn btn-primary" style="width:100%">Masuk ke Panel Pengurus</button>
                        @endif
                    </form>
                </div>
            @endif
        </div>
    </section>
</div>
</body>
</html>
