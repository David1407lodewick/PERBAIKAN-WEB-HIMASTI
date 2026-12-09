@extends('himasti.layouts.public')
@section('title', $divisi->nama . ' — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <a href="{{ route('tentang', ['periode' => $divisi->periode_id]) }}" style="color:#FFD23F;text-decoration:none;font-weight:700">&larr; Kembali ke Tentang &amp; Kepengurusan</a>
        <h1>{{ $divisi->nama }}</h1>
        <p>{{ $divisi->deskripsi }}</p>
    </div>
</section>

<section class="container" style="margin-top:28px">
    <div class="split">
        <div class="card">
            <h2 style="font-size:22px">Pengurus Divisi ({{ $divisi->periode?->nama }})</h2>
            @forelse($divisi->pengurus as $pg)
                <div style="padding:12px 0;border-bottom:1px solid var(--line)">
                    <strong style="color:var(--ink)">{{ $pg->nama }}</strong>
                    <div class="muted" style="font-size:13.5px">{{ $pg->jabatan }}</div>
                </div>
            @empty
                <p class="muted">Belum ada anggota pengurus tercatat pada divisi ini.</p>
            @endforelse
        </div>

        <div class="card">
            <h2 style="font-size:22px">Program Kerja Divisi</h2>
            @forelse($divisi->programKerja as $pk)
                <a href="{{ route('proker.detail', $pk) }}" style="display:block;padding:12px 0;border-bottom:1px solid var(--line);text-decoration:none">
                    <div class="row-between">
                        <strong style="color:var(--ink)">{{ $pk->nama }}</strong>
                        <span class="badge badge-info">{{ $pk->status }}</span>
                    </div>
                    <div class="muted" style="font-size:13px">PJ: {{ $pk->penanggung_jawab }} · {{ $pk->tanggal_mulai->format('d M Y') }}</div>
                </a>
            @empty
                <p class="muted">Belum ada program kerja pada divisi ini.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
