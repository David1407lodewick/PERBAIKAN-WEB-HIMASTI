@extends('himasti.layouts.public')
@section('title', 'Open Recruitment — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="badge-accent-pill">Open Recruitment Pengurus</span>
        <h1>Open Recruitment HIMASTI IT Del</h1>
        <p>Kesempatan bagi mahasiswa S1 Informatika Institut Teknologi Del untuk berkontribusi langsung dalam kepengurusan HIMASTI.</p>
    </div>
</section>

<section class="container" style="margin-top:28px">
    <div class="card" style="margin-bottom:26px">
        @if($periodeOprecAktif && $periodeOprecAktif->sedangDibuka())
            <div class="row-between">
                <div>
                    <span class="badge badge-ok">Pendaftaran Dibuka</span>
                    <h2 style="font-size:24px;margin-top:8px">{{ $periodeOprecAktif->nama }}</h2>
                    <p class="muted" style="margin-top:4px">
                        Jadwal pendaftaran: <strong>{{ $periodeOprecAktif->tanggal_buka->format('d M Y') }}</strong> s.d. <strong>{{ $periodeOprecAktif->tanggal_tutup->format('d M Y') }}</strong>
                    </p>
                </div>
                <a href="{{ route('portal.oprec') }}" class="btn btn-primary">Daftar Sekarang (Portal Anggota)</a>
            </div>
        @else
            <div>
                <span class="badge badge-warn">Belum Dibuka</span>
                <h2 style="font-size:22px;margin-top:8px">Periode Open Recruitment Belum Dibuka</h2>
                <p class="muted" style="margin-top:4px">Pantau pengumuman resmi HIMASTI untuk jadwal pembukaan pendaftaran pengurus berikutnya.</p>
            </div>
        @endif
    </div>

    <h2 style="font-size:22px;margin-bottom:14px">Pilihan Divisi HIMASTI ({{ $periodeAktif?->nama }})</h2>
    <div class="grid-3">
        @forelse($divisiList as $div)
            <div class="card">
                <h3 style="font-size:18px">{{ $div->nama }}</h3>
                <p class="muted" style="font-size:14px">{{ $div->deskripsi }}</p>
            </div>
        @empty
            <div class="card"><p class="muted">Daftar divisi belum tersedia.</p></div>
        @endforelse
    </div>
</section>
@endsection
