<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($site->nama_situs ?? 'HIMASTI IT Del'))</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

@php
    $cs = $contactSettings ?? \App\Models\SiteSetting::allCached();
    $isTentang = request()->routeIs('tentang', 'divisi.detail');
    $isKegiatan = request()->routeIs('proker*', 'event*', 'kalender', 'oprec.public');
    $isKabar = request()->routeIs('berita*', 'galeri*', 'prestasi');
@endphp

<header class="himasti-header">
    <div class="container">
        <div class="himasti-nav-inner">
            <a href="{{ route('beranda') }}" class="himasti-brand">
                <img src="{{ asset($site->logo ?? 'img/himasti-logo.png') }}" alt="Logo HIMASTI IT Del">
                <span>{{ $site->nama_situs ?? 'HIMASTI IT Del' }}</span>
            </a>

            <button type="button" class="nav-toggle" id="mobileNavBtn" aria-expanded="false" aria-controls="pubNav" aria-label="Buka menu navigasi">
                ☰ Menu
            </button>

            <div id="pubNav" class="himasti-menu-wrap">
                <nav aria-label="Navigasi Utama" style="flex:1;display:flex;justify-content:center">
                    <ul class="himasti-menu">
                        <li><a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a></li>

                        <li class="has-dropdown">
                            <button type="button" class="nav-drop-btn {{ $isTentang ? 'active' : '' }}" aria-expanded="false" aria-haspopup="true">
                                Tentang <span aria-hidden="true">▾</span>
                            </button>
                            <div class="nav-dropdown" role="menu">
                                <a href="{{ route('tentang') }}" role="menuitem">Profil, Visi &amp; Misi</a>
                                <a href="{{ route('tentang') }}#pengurus" role="menuitem">Kabinet &amp; Arsip</a>
                                <a href="{{ route('tentang') }}#divisi" role="menuitem">Divisi HIMASTI</a>
                            </div>
                        </li>

                        <li class="has-dropdown">
                            <button type="button" class="nav-drop-btn {{ $isKegiatan ? 'active' : '' }}" aria-expanded="false" aria-haspopup="true">
                                Kegiatan <span aria-hidden="true">▾</span>
                            </button>
                            <div class="nav-dropdown" role="menu">
                                <a href="{{ route('proker') }}" role="menuitem">Program Kerja</a>
                                <a href="{{ route('event') }}" role="menuitem">Event HIMASTI</a>
                                <a href="{{ route('event.cek_status') }}" role="menuitem">Cek Status Event</a>
                                <a href="{{ route('kalender') }}" role="menuitem">Kalender Akademik</a>
                                <a href="{{ route('oprec.public') }}" role="menuitem">Open Recruitment</a>
                            </div>
                        </li>

                        <li class="has-dropdown">
                            <button type="button" class="nav-drop-btn {{ $isKabar ? 'active' : '' }}" aria-expanded="false" aria-haspopup="true">
                                Kabar <span aria-hidden="true">▾</span>
                            </button>
                            <div class="nav-dropdown" role="menu">
                                <a href="{{ route('berita') }}" role="menuitem">Berita Kegiatan</a>
                                <a href="{{ route('galeri') }}" role="menuitem">Galeri Foto</a>
                                <a href="{{ route('prestasi') }}" role="menuitem">Prestasi Mahasiswa</a>
                            </div>
                        </li>

                        <li><a href="{{ route('pemira') }}" class="{{ request()->routeIs('pemira') ? 'active' : '' }}">Pemira</a></li>
                        <li><a href="{{ route('store') }}" class="{{ request()->routeIs('store*') ? 'active' : '' }}">Store</a></li>
                        <li><a href="{{ route('kerja_sama') }}" class="{{ request()->routeIs('kerja_sama*') ? 'active' : '' }}">Kontak</a></li>
                    </ul>
                </nav>

                {{-- Login / Menu Akun di Kanan Navbar Atas --}}
                <div class="himasti-nav-right">
                    @if(!empty($currentAnggota))
                        <div class="has-dropdown" style="position:relative">
                            <button type="button" class="nav-account-btn" aria-expanded="false" aria-haspopup="true">
                                <span>{{ explode(' ', $currentAnggota->nama)[0] }} (Anggota)</span>
                                <span aria-hidden="true">▾</span>
                            </button>
                            <div class="nav-dropdown nav-dropdown-right" role="menu">
                                <div style="padding:8px 12px;border-bottom:1px solid var(--line);margin-bottom:4px">
                                    <strong style="color:var(--ink);font-size:13.5px">{{ $currentAnggota->nama }}</strong>
                                    <div class="muted" style="font-size:12px">{{ $currentAnggota->nim }} · Anggota</div>
                                </div>
                                <a href="{{ route('portal.dashboard') }}" role="menuitem">Portal Anggota</a>
                                <a href="{{ route('portal.profil') }}" role="menuitem">Profil Saya</a>
                                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                                    @csrf
                                    <button type="submit" role="menuitem" style="color:#B42318;font-weight:700">Keluar (Logout)</button>
                                </form>
                            </div>
                        </div>
                    @elseif(!empty($currentPengurus))
                        <div class="has-dropdown" style="position:relative">
                            <button type="button" class="nav-account-btn" aria-expanded="false" aria-haspopup="true">
                                <span>{{ explode(' ', $currentPengurus->nama)[0] }} ({{ $currentPengurus->peran }})</span>
                                <span aria-hidden="true">▾</span>
                            </button>
                            <div class="nav-dropdown nav-dropdown-right" role="menu">
                                <div style="padding:8px 12px;border-bottom:1px solid var(--line);margin-bottom:4px">
                                    <strong style="color:var(--ink);font-size:13.5px">{{ $currentPengurus->nama }}</strong>
                                    <div class="muted" style="font-size:12px">{{ $currentPengurus->peran }}</div>
                                </div>
                                <a href="{{ route('admin.dashboard') }}" role="menuitem">Panel Pengurus</a>
                                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                                    @csrf
                                    <button type="submit" role="menuitem" style="color:#B42318;font-weight:700">Keluar (Logout)</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>

<main id="konten-utama">
    @if(session('success'))
        <div class="container" style="padding-top:18px">
            <div class="alert alert-ok" role="status">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="container" style="padding-top:18px">
            <div class="alert alert-err" role="alert">{{ session('error') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="container" style="padding-top:18px">
            <div class="alert alert-err" role="alert">
                <strong>Periksa kembali isian formulir Anda:</strong>
                <ul style="margin:6px 0 0 18px">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @yield('content')
</main>

{{-- Footer Baru sesuai Desain Figma --}}
<div class="figma-footer-wrap">
    <svg class="figma-footer-wave" viewBox="0 0 1440 72" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,36 C320,8 680,58 1060,26 C1260,10 1380,18 1440,22 L1440,72 L0,72 Z" fill="#4F77B3" opacity="0.45"></path>
        <path d="M0,44 C360,12 760,64 1140,30 C1300,16 1400,26 1440,30 L1440,72 L0,72 Z" fill="#0F1B4C"></path>
    </svg>
    <footer class="figma-footer">
        <div class="container">
            <div class="figma-footer-grid">
                {{-- Kolom Kiri: Identitas, Sekretariat, Ikon Medsos & Telepon (100% dari Pengaturan Kontak & Media Sosial) --}}
                <div class="stack" style="gap:10px">
                    <div class="figma-footer-logo-box">
                        <img src="{{ asset($site->logo ?? 'img/himasti-logo.png') }}" alt="Logo HIMASTI IT Del">
                    </div>
                    <div style="font-size:15px;font-weight:700;color:#FFFFFF;margin-top:4px">Institut Teknologi Del</div>

                    @if(!empty($cs['alamat_sekretariat']))
                        <p style="font-size:13.5px;color:#CFE0F5;line-height:1.55">
                            Sekretariat: {{ $cs['alamat_sekretariat'] }}
                        </p>
                    @endif

                    @php
                        $hasSocials = !empty($cs['instagram_url']) || !empty($cs['tiktok_url']) || !empty($cs['youtube_url']) || !empty($cs['linkedin_url']) || !empty($cs['email_resmi']);
                    @endphp
                    @if($hasSocials)
                        <div class="figma-social-row" aria-label="Media Sosial dan Email HIMASTI">
                            @if(!empty($cs['instagram_url']))
                                <a href="{{ $cs['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="figma-social-btn" aria-label="Instagram HIMASTI" title="Instagram">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="#E1306C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                                </a>
                            @endif
                            @if(!empty($cs['tiktok_url']))
                                <a href="{{ $cs['tiktok_url'] }}" target="_blank" rel="noopener noreferrer" class="figma-social-btn" aria-label="TikTok HIMASTI" title="TikTok">
                                    <svg viewBox="0 0 24 24" fill="#111111"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                                </a>
                            @endif
                            @if(!empty($cs['youtube_url']))
                                <a href="{{ $cs['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="figma-social-btn" aria-label="YouTube HIMASTI" title="YouTube">
                                    <svg viewBox="0 0 24 24" fill="#FF0000"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                                </a>
                            @endif
                            @if(!empty($cs['linkedin_url']))
                                <a href="{{ $cs['linkedin_url'] }}" target="_blank" rel="noopener noreferrer" class="figma-social-btn" aria-label="LinkedIn HIMASTI" title="LinkedIn">
                                    <svg viewBox="0 0 24 24" fill="#0A66C2"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                                </a>
                            @endif
                            @if(!empty($cs['email_resmi']))
                                <a href="mailto:{{ $cs['email_resmi'] }}" class="figma-social-btn" aria-label="Email Resmi HIMASTI" title="{{ $cs['email_resmi'] }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="#EA4335" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                                </a>
                            @endif
                        </div>
                    @endif

                    @if(!empty($cs['telepon']))
                        <div style="font-size:13.5px;color:#CFE0F5;margin-top:4px">
                            Telepon: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $cs['telepon']) }}" style="color:#FFFFFF;text-decoration:none;font-weight:600">{{ $cs['telepon'] }}</a>
                        </div>
                    @endif
                </div>

                {{-- Kolom 2: Himpunan --}}
                <div>
                    <h3>Himpunan</h3>
                    <ul class="figma-footer-links">
                        <li><a href="{{ route('tentang') }}">Tentang</a></li>
                        <li><a href="{{ route('tentang') }}#pengurus">Kabinet &amp; Pengurus</a></li>
                        <li><a href="{{ route('proker') }}">Program Kerja</a></li>
                        <li><a href="{{ route('prestasi') }}">Prestasi</a></li>
                        <li><a href="{{ route('galeri') }}">Galeri</a></li>
                    </ul>
                </div>

                {{-- Kolom 3: Layanan Anggota --}}
                <div>
                    <h3>Layanan Anggota</h3>
                    <ul class="figma-footer-links">
                        <li><a href="{{ route('portal.akademik') }}">Bank Soal &amp; Materi</a></li>
                        <li><a href="{{ route('portal.aspirasi') }}">Aspirasi</a></li>
                        <li><a href="{{ route('pemira') }}">Pemira</a></li>
                        <li><a href="{{ route('store') }}">HIMASTI Store</a></li>
                    </ul>
                </div>

                {{-- Kolom 4: Kerja Sama --}}
                <div>
                    <h3>Kerja Sama</h3>
                    <ul class="figma-footer-links">
                        <li><a href="{{ route('kerja_sama') }}">Partnership &amp; Sponsor</a></li>
                        <li><a href="{{ route('kerja_sama') }}">Media Partner</a></li>
                        <li><a href="{{ route('kerja_sama') }}">Kontak</a></li>
                        @if(!empty($cs['prodi_url']))
                            <li>
                                <a href="{{ $cs['prodi_url'] }}" target="_blank" rel="noopener noreferrer">
                                    Situs Prodi Informatika &#8599;
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="figma-footer-bottom">
                &copy; {{ date('Y') }} HIMASTI Institut Teknologi Del &middot; Dikelola Divisi Kominfo &middot; Situs resmi organisasi mahasiswa, bukan situs resmi program studi.
            </div>
        </div>
    </footer>
</div>

<script>
(function () {
    var navBtn = document.getElementById('mobileNavBtn');
    var navWrap = document.getElementById('pubNav');
    if (navBtn && navWrap) {
        navBtn.addEventListener('click', function () {
            var isOpen = navWrap.classList.toggle('open');
            navBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    var dropdowns = document.querySelectorAll('.has-dropdown');
    dropdowns.forEach(function (dd) {
        var trigger = dd.querySelector('button');
        if (!trigger) return;
        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            var willOpen = !dd.classList.contains('open');
            dropdowns.forEach(function (other) {
                other.classList.remove('open');
                var btn = other.querySelector('button');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
            if (willOpen) {
                dd.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    document.addEventListener('click', function () {
        dropdowns.forEach(function (dd) {
            dd.classList.remove('open');
            var btn = dd.querySelector('button');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            dropdowns.forEach(function (dd) {
                dd.classList.remove('open');
                var btn = dd.querySelector('button');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
        }
    });
})();
</script>
</body>
</html>
