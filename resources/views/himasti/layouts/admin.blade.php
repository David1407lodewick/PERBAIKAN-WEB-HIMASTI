<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Pengurus — HIMASTI IT Del')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<a href="#konten-admin" class="skip-link">Lewati ke konten utama</a>

<div class="app-shell">
    <aside class="app-sidebar no-print" aria-label="Menu Panel Pengurus">
        <a href="{{ route('admin.dashboard') }}" class="brand-box">
            <img src="{{ asset('img/himasti-logo-light.png') }}" alt="Logo HIMASTI" style="height:34px">
            <span>Panel Pengurus</span>
        </a>

        <div style="padding:10px 12px;background:rgba(255,255,255,0.08);border-radius:14px">
            <span class="badge-role">{{ $currentPengurus->peran }}</span>
            <div style="color:#fff;font-weight:800;margin-top:8px;font-size:14px">{{ $currentPengurus->nama }}</div>
            @if($currentPengurus->divisi)
                <div style="font-size:12px;color:#CFE0F5;margin-top:2px">{{ $currentPengurus->divisi->nama }}</div>
            @endif
        </div>

        <nav>
            <div class="nav-group">Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard Pengurus</a>

            @if($currentPengurus->bolehAkses('profil_kepengurusan') || $currentPengurus->bolehAkses('proker') || $currentPengurus->bolehAkses('event') || $currentPengurus->bolehAkses('berita_galeri'))
                <div class="nav-group">Organisasi &amp; Kegiatan</div>
            @endif
            @if($currentPengurus->bolehAkses('profil_kepengurusan'))
                <a href="{{ route('admin.profil_kepengurusan') }}" class="{{ request()->routeIs('admin.profil_kepengurusan') ? 'active' : '' }}">Profil &amp; Kepengurusan</a>
            @endif
            @if($currentPengurus->bolehAkses('proker'))
                <a href="{{ route('admin.proker') }}" class="{{ request()->routeIs('admin.proker*') ? 'active' : '' }}">Program Kerja</a>
            @endif
            @if($currentPengurus->bolehAkses('event'))
                <a href="{{ route('admin.event') }}" class="{{ request()->routeIs('admin.event*') ? 'active' : '' }}">Event &amp; Pendaftar</a>
            @endif
            @if($currentPengurus->bolehAkses('verifikasi_bayar'))
                <a href="{{ route('admin.verifikasi_bayar') }}" class="{{ request()->routeIs('admin.verifikasi_bayar*') ? 'active' : '' }}">Verifikasi Bayar Event</a>
            @endif
            @if($currentPengurus->bolehAkses('berita_galeri'))
                <a href="{{ route('admin.berita_galeri') }}" class="{{ request()->routeIs('admin.berita_galeri*') ? 'active' : '' }}">Berita &amp; Galeri</a>
            @endif

            <div class="nav-group">Layanan &amp; Modul</div>
            @if($currentPengurus->bolehAkses('oprec'))
                <a href="{{ route('admin.oprec') }}" class="{{ request()->routeIs('admin.oprec*') ? 'active' : '' }}">Open Recruitment</a>
            @endif
            @if($currentPengurus->bolehAkses('merchandise'))
                <a href="{{ route('admin.merchandise') }}" class="{{ request()->routeIs('admin.merchandise*') ? 'active' : '' }}">Merchandise Store</a>
            @endif
            @if($currentPengurus->bolehAkses('akademik'))
                <a href="{{ route('admin.akademik') }}" class="{{ request()->routeIs('admin.akademik*') ? 'active' : '' }}">Akademik</a>
            @endif
            @if($currentPengurus->bolehAkses('prestasi'))
                <a href="{{ route('admin.prestasi') }}" class="{{ request()->routeIs('admin.prestasi*') ? 'active' : '' }}">Verifikasi Prestasi</a>
            @endif
            @if($currentPengurus->bolehAkses('kerja_sama'))
                <a href="{{ route('admin.kerja_sama') }}" class="{{ request()->routeIs('admin.kerja_sama*') ? 'active' : '' }}">Kerja Sama &amp; Kontak</a>
            @endif
            @if($currentPengurus->bolehAkses('keuangan'))
                <a href="{{ route('admin.keuangan') }}" class="{{ request()->routeIs('admin.keuangan*') ? 'active' : '' }}">Keuangan</a>
            @endif
            @if($currentPengurus->bolehAkses('pemira'))
                <a href="{{ route('admin.pemira') }}" class="{{ request()->routeIs('admin.pemira*') ? 'active' : '' }}">Pemira</a>
            @endif
            @if($currentPengurus->bolehAkses('aspirasi'))
                <a href="{{ route('admin.aspirasi') }}" class="{{ request()->routeIs('admin.aspirasi*') ? 'active' : '' }}">Aspirasi (MPH)</a>
            @endif

            @if($currentPengurus->bolehAkses('akun_pengurus') || $currentPengurus->bolehAkses('pengaturan_kontak'))
                <div class="nav-group">Sistem &amp; Audit</div>
            @endif
            @if($currentPengurus->bolehAkses('akun_pengurus'))
                <a href="{{ route('admin.akun_pengurus') }}" class="{{ request()->routeIs('admin.akun_pengurus*') ? 'active' : '' }}">Akun Pengurus</a>
            @endif
            @if($currentPengurus->bolehAkses('pengaturan_kontak'))
                <a href="{{ route('admin.pengaturan_kontak') }}" class="{{ request()->routeIs('admin.pengaturan_kontak*') ? 'active' : '' }}">Pengaturan Kontak &amp; Media Sosial</a>
            @endif
            @if($currentPengurus->bolehAkses('pengaturan_situs'))
                <a href="{{ route('admin.pengaturan_situs') }}" class="{{ request()->routeIs('admin.pengaturan_situs*') ? 'active' : '' }}">Pengaturan Situs</a>
            @endif
            @if($currentPengurus->bolehAkses('log_aktivitas'))
                <a href="{{ route('admin.log_aktivitas') }}" class="{{ request()->routeIs('admin.log_aktivitas*') ? 'active' : '' }}">Log Aktivitas</a>
            @endif

            <div class="nav-group">Publik</div>
            <a href="{{ route('beranda') }}">Lihat Website Publik</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-hero-outline btn-sm" style="width:100%">
                Keluar (Logout)
            </button>
        </form>
    </aside>

    <div class="app-main">
        <header class="app-topbar no-print">
            <div>
                <div class="eyebrow">Panel Pengurus · {{ $currentPengurus->peran }}</div>
                <h1 style="font-size:22px">@yield('page_title', 'Dashboard Pengurus')</h1>
            </div>
            <div class="row">
                <span class="badge-role">{{ $currentPengurus->peran }}</span>
                <span class="badge badge-info">{{ '@' . $currentPengurus->username }}</span>
            </div>
        </header>

        <main id="konten-admin" class="app-content">
            @if(session('success'))
                <div class="alert alert-ok no-print" role="status">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-err no-print" role="alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-err no-print" role="alert">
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
