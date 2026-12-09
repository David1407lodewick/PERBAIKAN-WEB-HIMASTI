@extends('himasti.layouts.public')
@section('title', $berita->judul . ' — Berita HIMASTI')

@section('content')
@php $imgUrl = $berita->gambarUrl(); @endphp

<section class="page-banner">
    <div class="container">
        <a href="{{ route('berita') }}" style="color:#CFE0F5;text-decoration:none;font-weight:700">&larr; Kembali ke Berita &amp; Galeri</a>
        <h1 style="margin-top:10px">{{ $berita->judul }}</h1>
        <div class="row" style="margin-top:10px;gap:12px;font-size:14px;color:#CFE0F5">
            <span class="badge" style="background:rgba(255,255,255,0.16);color:#FFFFFF">{{ $berita->divisi?->nama ?? 'HIMASTI' }}</span>
            <span>Diterbitkan {{ optional($berita->tanggal_terbit)->format('d M Y') }}</span>
            <span>&middot;</span>
            <span>Penulis: {{ $berita->penulis?->nama ?? 'Pengurus HIMASTI' }}</span>
        </div>
    </div>
</section>

<section class="container" style="margin-top:28px">
    <div class="split-main split">
        <article class="card" style="padding:28px">
            <div class="news-cover news-cover-detail" style="margin-bottom:18px">
                @if($imgUrl)
                    <img src="{{ $imgUrl }}" alt="{{ $berita->judul }}">
                @else
                    <div class="news-placeholder" style="min-height:280px">
                        <img src="{{ asset('img/himasti-logo-light.png') }}" alt="HIMASTI IT Del" style="width:76px">
                        <span>Dokumentasi Berita HIMASTI IT Del</span>
                    </div>
                @endif
            </div>

            <div class="stack" style="gap:14px;font-size:16px;line-height:1.85;color:var(--text)">
                @foreach(preg_split('/\R{2,}/', trim((string) $berita->isi)) as $paragraf)
                    @if(trim($paragraf) !== '')
                        <p style="white-space:pre-line">{{ trim($paragraf) }}</p>
                    @endif
                @endforeach
            </div>

            <div style="border-top:1px solid var(--line);margin-top:24px;padding-top:16px" class="row-between">
                <a href="{{ route('berita') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Daftar Berita</a>
                <span class="muted" style="font-size:13px">{{ $berita->divisi?->nama ?? 'HIMASTI IT Del' }}</span>
            </div>
        </article>

        <aside class="card">
            <span class="eyebrow">Baca Juga</span>
            <h2 style="font-size:20px">Berita Lainnya</h2>
            <div class="stack" style="gap:12px;margin-top:6px">
                @forelse($lainnya as $item)
                    @php $thumb = $item->gambarUrl(); @endphp
                    <a href="{{ route('berita.detail', $item) }}" style="display:flex;gap:12px;align-items:flex-start;padding-bottom:12px;border-bottom:1px solid var(--line);text-decoration:none">
                        <div style="width:76px;height:58px;border-radius:10px;overflow:hidden;flex-shrink:0;background:var(--accent-soft)">
                            @if($thumb)
                                <img src="{{ $thumb }}" alt="{{ $item->judul }}" style="width:100%;height:100%;object-fit:cover">
                            @else
                                <div style="width:100%;height:100%;background:linear-gradient(135deg,#0F1B4C,#2F5B96);display:flex;align-items:center;justify-content:center">
                                    <img src="{{ asset('img/himasti-logo-light.png') }}" alt="HIMASTI" style="width:32px;opacity:.9">
                                </div>
                            @endif
                        </div>
                        <div>
                            <strong style="color:var(--ink);font-size:14px;line-height:1.35;display:block">{{ $item->judul }}</strong>
                            <div class="muted" style="font-size:12px;margin-top:4px">{{ optional($item->tanggal_terbit)->format('d M Y') }}</div>
                        </div>
                    </a>
                @empty
                    <p class="muted" style="font-size:14px">Belum ada berita lainnya.</p>
                @endforelse
            </div>
        </aside>
    </div>
</section>
@endsection
