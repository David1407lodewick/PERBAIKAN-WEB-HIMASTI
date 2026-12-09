@extends('himasti.layouts.public')
@section('title', 'Tentang & Kepengurusan — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="badge-accent-pill">Profil, Struktur &amp; Arsip Kepengurusan</span>
        <h1>Tentang HIMASTI IT Del</h1>
        <p>Profil organisasi, visi, misi, struktur pengurus periode aktif, detail divisi, dan arsip kepengurusan periode terdahulu.</p>
    </div>
</section>

<section class="container" style="margin-top:28px">
    <div class="grid-3">
        <div class="card">
            <span class="eyebrow">Profil Organisasi</span>
            <h2 style="font-size:22px">Tentang HIMASTI</h2>
            <p style="font-size:14.5px">{{ $site->tentang }}</p>
        </div>
        <div class="card">
            <span class="eyebrow">Visi</span>
            <h2 style="font-size:22px">Arah &amp; Cita-Cita</h2>
            <p style="font-size:14.5px">{{ $site->visi }}</p>
        </div>
        <div class="card">
            <span class="eyebrow">Misi</span>
            <h2 style="font-size:22px">Langkah Strategis</h2>
            <div style="font-size:14.5px;white-space:pre-line">{{ $site->misi }}</div>
        </div>
    </div>

    {{-- Pemilih Periode & Arsip (BR-03) --}}
    <div class="row-between" style="margin-top:42px;margin-bottom:16px">
        <div>
            <div class="eyebrow">Kepengurusan &amp; Arsip</div>
            <h2 style="font-size:26px;margin-top:4px">
                {{ $periodeTampil?->nama ?? 'Periode Aktif' }}
                @if($periodeTampil && $periodeTampil->aktif)
                    <span class="badge badge-ok" style="vertical-align:middle">Periode Aktif</span>
                @else
                    <span class="badge badge-warn" style="vertical-align:middle">Arsip (Hanya Baca)</span>
                @endif
            </h2>
        </div>
        <div class="row">
            @foreach($semuaPeriode as $p)
                <a href="{{ route('tentang', ['periode' => $p->id]) }}"
                   class="btn btn-sm {{ $periodeTampil && $periodeTampil->id === $p->id ? 'btn-dark' : 'btn-outline' }}">
                    {{ $p->nama }} {{ $p->aktif ? '(Aktif)' : '(Arsip)' }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Daftar Divisi --}}
    <h3 id="divisi" style="font-size:20px;margin:20px 0 12px;scroll-margin-top:90px">Divisi pada {{ $periodeTampil?->nama }}</h3>
    <div class="grid-3">
        @forelse($divisiList as $div)
            <a href="{{ route('divisi.detail', $div) }}" class="card card-link">
                <div class="row-between">
                    <span class="badge badge-info">{{ $div->program_kerja_count }} Proker</span>
                    @if($div->pengelola_akademik)
                        <span class="badge badge-ok">Pengelola Akademik</span>
                    @endif
                </div>
                <h3 style="font-size:18px">{{ $div->nama }}</h3>
                <p class="muted" style="font-size:14px">{{ $div->deskripsi }}</p>
                <span style="font-weight:700;font-size:13.5px;color:var(--accent);margin-top:auto">Lihat detail divisi &rarr;</span>
            </a>
        @empty
            <div class="card"><p class="muted">Belum ada data divisi untuk periode ini.</p></div>
        @endforelse
    </div>

    {{-- Struktur Pengurus --}}
    <h3 id="pengurus" style="font-size:20px;margin:34px 0 12px;scroll-margin-top:90px">Struktur Pengurus {{ $periodeTampil?->nama }}</h3>
    <div class="grid-4">
        @forelse($pengurus as $pg)
            <div class="card" style="padding:18px">
                <span class="badge {{ $pg->divisi ? 'badge-info' : 'badge-dark' }}" style="width:fit-content">
                    {{ $pg->divisi?->nama ?? 'Inti / BPH & MPH' }}
                </span>
                <strong style="color:var(--ink);font-size:16px;margin-top:4px">{{ $pg->nama }}</strong>
                <span class="muted" style="font-size:13.5px">{{ $pg->jabatan }}</span>
            </div>
        @empty
            <div class="card"><p class="muted">Belum ada data pengurus pada periode ini.</p></div>
        @endforelse
    </div>
</section>
@endsection
