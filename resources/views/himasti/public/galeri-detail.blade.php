@extends('himasti.layouts.public')
@section('title', $album->judul . ' — Galeri HIMASTI')

@section('content')
<section class="page-banner">
    <div class="container">
        <a href="{{ route('galeri') }}" style="color:#FFD23F;text-decoration:none;font-weight:700">&larr; Kembali ke Semua Album</a>
        <h1>{{ $album->judul }}</h1>
        <p>{{ $album->divisi?->nama }} · {{ $album->tanggal_kegiatan->format('d M Y') }}</p>
    </div>
</section>

<section class="container" style="margin-top:26px">
    <div class="grid-3">
        @forelse($album->foto as $f)
            <figure class="card" style="margin:0;padding:14px">
                <img src="{{ asset($f->file) }}" alt="{{ $f->keterangan ?: $album->judul }}" style="border-radius:12px;height:210px;object-fit:contain;background:var(--accent-soft);width:100%">
                <figcaption class="muted" style="font-size:13.5px;margin-top:6px">{{ $f->keterangan ?: 'Dokumentasi kegiatan HIMASTI IT Del' }}</figcaption>
            </figure>
        @empty
            <div class="card"><p class="muted">Belum ada foto pada album ini.</p></div>
        @endforelse
    </div>
</section>
@endsection
