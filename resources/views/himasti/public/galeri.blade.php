@extends('himasti.layouts.public')
@section('title', 'Galeri Kegiatan — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <a href="{{ route('berita') }}" style="color:#FFD23F;text-decoration:none;font-weight:700">&larr; Kembali ke Berita &amp; Galeri</a>
        <h1>Album Galeri Foto Kegiatan</h1>
        <p>Dokumentasi resmi kegiatan seluruh divisi HIMASTI Institut Teknologi Del.</p>
    </div>
</section>

<section class="container" style="margin-top:26px">
    <div class="grid-3">
        @forelse($albums as $alb)
            <a href="{{ route('galeri.detail', $alb) }}" class="card card-link">
                <div class="row-between">
                    <span class="badge badge-info">{{ $alb->divisi?->nama }}</span>
                    <span class="badge badge-dark">{{ $alb->foto->count() }} Foto</span>
                </div>
                <h2 style="font-size:19px">{{ $alb->judul }}</h2>
                <span class="muted" style="font-size:13.5px">Tanggal Kegiatan: {{ $alb->tanggal_kegiatan->format('d M Y') }}</span>
            </a>
        @empty
            <div class="card"><p class="muted">Belum ada album galeri.</p></div>
        @endforelse
    </div>
</section>
@endsection
