<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Anggota — HIMASTI IT Del')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<a href="#konten-anggota" class="skip-link">Lewati ke konten utama</a>

<div class="app-shell">
    <aside class="app-sidebar" aria-label="Menu Portal Anggota">
        <a href="{{ route('beranda') }}" class="brand-box">
            <img src="{{ asset('img/himasti-logo-light.png') }}" alt="Logo HIMASTI" style="height:34px">
            <span>Portal Anggota</span>
        </a>

        <div style="padding:10px 12px;background:rgba(255,255,255,0.08);border-radius:14px">
            <span class="badge-anggota">Anggota S1 Informatika</span>
            <div style="color:#fff;font-weight:800;margin-top:8px;font-size:14.5px">{{ $currentAnggota->nama }}</div>
            <div style="font-size:12.5px;color:#CFE0F5">{{ $currentAnggota->nim }} · Angkatan {{ $currentAnggota->angkatan }}</div>
        </div>

        <nav>
            <div class="nav-group">Menu Portal</div>
            <a href="{{ route('portal.dashboard') }}" class="{{ request()->routeIs('portal.dashboard') ? 'active' : '' }}">Dashboard Anggota</a>
            <a href="{{ route('portal.profil') }}" class="{{ request()->routeIs('portal.profil') ? 'active' : '' }}">Profil Saya (SDI)</a>
            <a href="{{ route('portal.event_saya') }}" class="{{ request()->routeIs('portal.event_saya') ? 'active' : '' }}">Event Saya</a>
            <a href="{{ route('portal.aspirasi') }}" class="{{ request()->routeIs('portal.aspirasi') ? 'active' : '' }}">Aspirasi ke MPH</a>
            <a href="{{ route('portal.oprec') }}" class="{{ request()->routeIs('portal.oprec') ? 'active' : '' }}">Open Recruitment</a>
            <a href="{{ route('portal.akademik') }}" class="{{ request()->routeIs('portal.akademik') ? 'active' : '' }}">Akademik (Soal &amp; Tutor)</a>
            <a href="{{ route('portal.prestasi') }}" class="{{ request()->routeIs('portal.prestasi') ? 'active' : '' }}">Prestasi Saya</a>

            <div class="nav-group">Website Publik</div>
            <a href="{{ route('beranda') }}">Kembali ke Beranda</a>
            <a href="{{ route('event') }}">Jelajahi Event</a>
            <a href="{{ route('store') }}">HIMASTI Store</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-hero-outline btn-sm" style="width:100%">
                Keluar (Logout)
            </button>
        </form>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <div>
                <div class="eyebrow">Portal Anggota HIMASTI</div>
                <h1 style="font-size:22px">@yield('page_title', 'Dashboard Anggota')</h1>
            </div>
            <div class="row">
                <span class="badge-anggota">Anggota</span>
                <span class="badge badge-info">{{ $currentAnggota->nim }}</span>
            </div>
        </header>

        <main id="konten-anggota" class="app-content">
            @if(session('success'))
                <div class="alert alert-ok" role="status">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-err" role="alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-err" role="alert">
                    <ul style="margin:0 0 0 18px">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
