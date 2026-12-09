@extends('himasti.layouts.public')
@section('title', 'Berita & Galeri — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="badge-accent-pill">Berita &amp; Dokumentasi</span>
        <h1>Berita &amp; Galeri Kegiatan HIMASTI</h1>
        <p>Kabar terbaru kegiatan himpunan, pencapaian mahasiswa, dan album foto dokumentasi.</p>
    </div>
</section>

<section class="container" style="margin-top:26px">
    <form method="GET" action="{{ route('berita') }}" class="row" style="margin-bottom:24px">
        <input name="q" type="search" class="input" value="{{ $q }}" placeholder="Cari berita kegiatan HIMASTI..." style="max-width:420px">
        <button type="submit" class="btn btn-primary btn-sm">Cari Berita</button>
        @if($q !== '')
            <a href="{{ route('berita') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
        <a href="{{ route('galeri') }}" class="btn btn-outline btn-sm" style="margin-left:auto">Lihat Semua Album Galeri</a>
    </form>

    <div class="grid-3">
        @forelse($beritas as $br)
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
                <h2 style="font-size:19px">{{ $br->judul }}</h2>
                <p class="muted" style="font-size:14px">{{ \Illuminate\Support\Str::limit(strip_tags($br->isi), 130) }}</p>
                <a href="{{ route('berita.detail', $br) }}" style="font-weight:700;margin-top:auto">Baca Selengkapnya &rarr;</a>
            </article>
        @empty
            <div class="card"><p class="muted">Tidak ada berita yang cocok dengan pencarian Anda.</p></div>
        @endforelse
    </div>

    <div class="pagination-wrap">{{ $beritas->links() }}</div>

    <div style="margin-top:46px">
        <div class="row-between" style="margin-bottom:16px">
            <h2 style="font-size:26px">Album Galeri Kegiatan</h2>
            <a href="{{ route('galeri') }}" class="btn btn-outline btn-sm">Semua Album &rarr;</a>
        </div>
        <div class="grid-3">
            @foreach($albums->take(3) as $alb)
                <a href="{{ route('galeri.detail', $alb) }}" class="card card-link">
                    <div class="row-between">
                        <span class="badge badge-info">{{ $alb->divisi?->nama }}</span>
                        <span class="badge badge-dark">{{ $alb->foto->count() }} Foto</span>
                    </div>
                    <h3 style="font-size:18px">{{ $alb->judul }}</h3>
                    <span class="muted" style="font-size:13.5px">{{ $alb->tanggal_kegiatan->format('d M Y') }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
