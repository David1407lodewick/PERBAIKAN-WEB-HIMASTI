@extends('himasti.layouts.public')
@section('title', 'Event HIMASTI — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <div class="row-between">
            <div>
                <span class="badge-accent-pill">Event dan Pendaftaran</span>
                <h1>Event &amp; Kegiatan HIMASTI</h1>
                <p>Daftar event mendatang dan selesai beserta sasaran peserta, biaya, sisa kuota, dan pendaftaran daring.</p>
            </div>
            <a href="{{ route('event.cek_status') }}" class="btn btn-primary btn-sm">Cek Status &amp; Unggah Bukti Bayar</a>
        </div>
    </div>
</section>

<section class="container" style="margin-top:26px">
    <div class="tabs">
        <a href="{{ route('event', ['tab' => 'mendatang']) }}" class="tab-link {{ $tab !== 'selesai' ? 'active' : '' }}">
            Event Mendatang ({{ $mendatang->count() }})
        </a>
        <a href="{{ route('event', ['tab' => 'selesai']) }}" class="tab-link {{ $tab === 'selesai' ? 'active' : '' }}">
            Event Selesai ({{ $selesai->count() }})
        </a>
    </div>

    @php $list = $tab === 'selesai' ? $selesai : $mendatang; @endphp
    <div class="grid-3">
        @forelse($list as $ev)
            <article class="card">
                <div class="row-between">
                    <span class="badge badge-info">{{ $ev->sasaran_peserta }}</span>
                    <span class="badge {{ $ev->biaya > 0 ? 'badge-warn' : 'badge-ok' }}">
                        {{ $ev->biaya > 0 ? 'Rp ' . number_format($ev->biaya, 0, ',', '.') : 'Gratis' }}
                    </span>
                </div>
                <h2 style="font-size:19px">{{ $ev->judul }}</h2>
                <p class="muted" style="font-size:14px">{{ \Illuminate\Support\Str::limit($ev->deskripsi, 120) }}</p>
                <div style="font-size:13.5px;border-top:1px solid var(--line);padding-top:10px;margin-top:auto">
                    <div><strong>Divisi:</strong> {{ $ev->divisi?->nama }}</div>
                    <div><strong>Jadwal:</strong> {{ $ev->tanggal->format('d M Y') }} · {{ $ev->waktu }}</div>
                    <div><strong>Tempat:</strong> {{ $ev->tempat }}</div>
                    <div><strong>Sisa Kuota:</strong> {{ $ev->sisaKuota() }} dari {{ $ev->kuota }}</div>
                </div>
                <a href="{{ route('event.detail', $ev) }}" class="btn btn-sm" style="margin-top:8px">
                    {{ $ev->pendaftaranMasihDibuka() ? 'Lihat Detail & Daftar' : 'Lihat Detail Event' }}
                </a>
            </article>
        @empty
            <div class="card"><p class="muted">Belum ada event pada kategori ini.</p></div>
        @endforelse
    </div>
</section>
@endsection
