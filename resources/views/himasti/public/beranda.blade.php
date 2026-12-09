@extends('himasti.layouts.public')
@section('title', 'Beranda — ' . ($site->nama_situs ?? 'HIMASTI IT Del'))

@section('content')
<section class="himasti-hero">
    <div class="container">
        <div class="split" style="align-items:center">
            <div class="stack" style="gap:18px">
                <span class="badge-accent-pill" style="width:fit-content">{{ $periodeAktif?->nama ?? 'Periode Aktif' }} · S1 Informatika IT Del</span>
                <h1 style="font-size:clamp(30px,4.2vw,46px)">Himpunan Mahasiswa Sarjana Informatika Institut Teknologi Del</h1>
                <p style="font-size:16px;max-width:600px">
                    Portal resmi informasi organisasi, program kerja, pendaftaran event, HIMASTI Store, prestasi mahasiswa, serta layanan Portal Anggota (Bank Soal, Tutor Sebaya, Aspirasi &amp; Open Recruitment).
                </p>
                <div class="row" style="margin-top:4px">
                    <a href="{{ route('event') }}" class="btn btn-primary">Jelajahi Event</a>
                    <a href="{{ route('login', ['tab' => 'anggota']) }}" class="btn btn-hero-outline">Masuk Portal Anggota</a>
                </div>
            </div>

            <div class="stack" style="gap:12px">
                @forelse($banners as $b)
                    <a href="{{ $b->tautan ?: route('event') }}" class="card card-link" style="background:rgba(255,255,255,0.11);border-color:rgba(207,224,245,0.28);color:#fff;padding:18px 20px">
                        <div class="row-between">
                            <span class="badge-accent-pill">Pengumuman</span>
                            <span style="font-size:12px;color:#CFE0F5">s.d. {{ $b->tampil_sampai->format('d M Y') }}</span>
                        </div>
                        <strong style="font-size:16px;color:#fff">{{ $b->judul }}</strong>
                    </a>
                @empty
                    <div class="card" style="background:rgba(255,255,255,0.1);border-color:rgba(207,224,245,0.2);color:#fff">
                        <strong style="color:#FFD23F">HIMASTI IT Del</strong>
                        <p>Bersinergi membangun inovasi Informatika yang berkarakter MarTuhan, Marroha, Marbisuk.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
<svg class="himasti-wave" viewBox="0 0 1440 54" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0,24 C320,64 1080,-10 1440,34 L1440,54 L0,54 Z" fill="#F5F7FA"></path>
</svg>

<section class="container" style="margin-top:8px">
    <div class="grid-4">
        <div class="kpi-card"><div class="kpi-label">Divisi Aktif</div><div class="kpi-val">{{ $stats['divisi'] }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Program Kerja</div><div class="kpi-val">{{ $stats['proker'] }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Event Terbit</div><div class="kpi-val">{{ $stats['event'] }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Prestasi Terverifikasi</div><div class="kpi-val">{{ $stats['prestasi'] }}</div></div>
    </div>
</section>

<section class="container" style="margin-top:44px">
    <div class="row-between" style="margin-bottom:20px">
        <div>
            <div class="eyebrow">Agenda Kegiatan</div>
            <h2 style="font-size:28px;margin-top:4px">3 Event Terdekat</h2>
        </div>
        <div class="row">
            <a href="{{ route('event.cek_status') }}" class="btn btn-outline btn-sm">Cek Status Pendaftaran</a>
            <a href="{{ route('event') }}" class="btn btn-primary btn-sm">Semua Event &rarr;</a>
        </div>
    </div>

    <div class="grid-3">
        @forelse($eventsTerdekat as $ev)
            <article class="card">
                <div class="row-between">
                    <span class="badge badge-info">{{ $ev->sasaran_peserta }}</span>
                    <span class="badge {{ $ev->biaya > 0 ? 'badge-warn' : 'badge-ok' }}">
                        {{ $ev->biaya > 0 ? 'Rp ' . number_format($ev->biaya, 0, ',', '.') : 'Gratis' }}
                    </span>
                </div>
                <h3 style="font-size:19px">{{ $ev->judul }}</h3>
                <p class="muted" style="font-size:14px">{{ \Illuminate\Support\Str::limit($ev->deskripsi, 110) }}</p>
                <div style="font-size:13.5px;margin-top:auto;padding-top:10px;border-top:1px solid var(--line)">
                    <div><strong>Tanggal:</strong> {{ $ev->tanggal->format('d M Y') }} · {{ $ev->waktu }}</div>
                    <div><strong>Tempat:</strong> {{ $ev->tempat }}</div>
                    <div><strong>Sisa Kuota:</strong> {{ $ev->sisaKuota() }} / {{ $ev->kuota }}</div>
                </div>
                <a href="{{ route('event.detail', $ev) }}" class="btn btn-primary btn-sm" style="margin-top:6px">Detail &amp; Daftar</a>
            </article>
        @empty
            <div class="card"><p class="muted">Belum ada event mendatang saat ini.</p></div>
        @endforelse
    </div>
</section>

<section class="container" style="margin-top:48px">
    <div class="row-between" style="margin-bottom:20px">
        <div>
            <div class="eyebrow">Kabar HIMASTI</div>
            <h2 style="font-size:28px;margin-top:4px">3 Berita Terbaru</h2>
        </div>
        <a href="{{ route('berita') }}" class="btn btn-outline btn-sm">Berita &amp; Galeri &rarr;</a>
    </div>

    <div class="grid-3">
        @forelse($beritaTerbaru as $br)
            @php $imgUrl = $br->gambarUrl(); @endphp
            <article class="card">
                <div class="news-cover news-cover-card">
                    @if($imgUrl)
                        <img src="{{ $imgUrl }}" alt="{{ $br->judul }}">
                    @else
                        <div class="news-placeholder">
                            <img src="{{ asset('img/himasti-logo-light.png') }}" alt="HIMASTI IT Del">
                            <span>Kabar HIMASTI</span>
                        </div>
                    @endif
                </div>
                <div class="row-between" style="margin-top:4px">
                    <span class="badge badge-info">{{ $br->divisi?->nama ?? 'HIMASTI' }}</span>
                    <span class="muted" style="font-size:12.5px">{{ optional($br->tanggal_terbit)->format('d M Y') }}</span>
                </div>
                <h3 style="font-size:18px">{{ $br->judul }}</h3>
                <p class="muted" style="font-size:14px">{{ \Illuminate\Support\Str::limit(strip_tags($br->isi), 120) }}</p>
                <a href="{{ route('berita.detail', $br) }}" style="font-weight:700;margin-top:auto">Baca Selengkapnya &rarr;</a>
            </article>
        @empty
            <div class="card"><p class="muted">Belum ada berita yang diterbitkan.</p></div>
        @endforelse
    </div>
</section>

<section class="container" style="margin-top:48px">
    <div class="card" style="background:linear-gradient(135deg,#EAF1FB 0%,#FFFFFF 100%);padding:30px">
        <div class="row-between" style="margin-bottom:18px">
            <div>
                <div class="eyebrow">Rekam Jejak Mahasiswa S1 Informatika</div>
                <h2 style="font-size:26px;margin-top:4px">{{ $stats['prestasi'] }} Prestasi Terverifikasi</h2>
            </div>
            <a href="{{ route('prestasi') }}" class="btn btn-primary btn-sm">Lihat Semua Prestasi</a>
        </div>
        <div class="grid-2">
            @foreach($prestasiTerbaru as $pr)
                <div style="background:#fff;border:1px solid var(--line);border-radius:16px;padding:16px">
                    <div class="row-between">
                        <span class="badge badge-ok">{{ $pr->tingkat }}</span>
                        <span class="muted" style="font-size:12.5px">{{ optional($pr->tanggal)->format('d M Y') }}</span>
                    </div>
                    <strong style="display:block;color:var(--ink);margin-top:6px">{{ $pr->nama_lomba }}</strong>
                    <div class="muted" style="font-size:13.5px">{{ $pr->namaPeraih() }} · {{ $pr->capaian }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
