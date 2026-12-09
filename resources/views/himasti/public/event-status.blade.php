@extends('himasti.layouts.public')
@section('title', 'Cek Status & Bukti Bayar Event — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="badge-accent-pill">Cek Status &amp; Bukti Pembayaran</span>
        <h1>Cek Status Pendaftaran Event</h1>
        <p>Masukkan nomor pendaftaran dan email Anda untuk memeriksa status verifikasi atau mengunggah bukti pembayaran.</p>
    </div>
</section>

<section class="container" style="margin-top:28px;max-width:780px">
    <form method="GET" action="{{ route('event.cek_status') }}" class="card" style="margin-bottom:24px">
        <div class="grid-2">
            <div class="field">
                <label for="nomor">Nomor Pendaftaran</label>
                <input id="nomor" name="nomor" type="text" class="input mono" value="{{ $nomor }}" placeholder="Contoh: EVT-2026-0001" required>
            </div>
            <div class="field">
                <label for="email">Email Pendaftar</label>
                <input id="email" name="email" type="email" class="input" value="{{ $email }}" placeholder="Email yang digunakan saat daftar" required>
            </div>
        </div>
        <button type="submit" class="btn" style="width:fit-content">Periksa Status Pendaftaran</button>
    </form>

    @if($tidakDitemukan)
        <div class="alert alert-err">
            Data pendaftaran dengan nomor <strong>{{ $nomor }}</strong> dan email <strong>{{ $email }}</strong> tidak ditemukan.
        </div>
    @endif

    @if($hasil)
        <div class="card">
            <div class="row-between">
                <div>
                    <span class="eyebrow">Detail Pendaftaran</span>
                    <h2 style="font-size:22px">{{ $hasil->event?->judul }}</h2>
                </div>
                <span class="badge {{ $hasil->status === 'Terdaftar' ? 'badge-ok' : ($hasil->status === 'Ditolak' || $hasil->status === 'Dibatalkan' ? 'badge-danger' : 'badge-warn') }}">
                    {{ $hasil->status }}
                </span>
            </div>

            <div class="grid-2" style="background:var(--accent-soft);padding:16px;border-radius:14px;font-size:14px">
                <div><strong>Nomor Pendaftaran:</strong><br><span class="mono">{{ $hasil->nomor }}</span></div>
                <div><strong>Nama Peserta:</strong><br>{{ $hasil->nama }}</div>
                <div><strong>Email:</strong><br>{{ $hasil->email }}</div>
                <div><strong>Biaya Event:</strong><br>{{ ($hasil->event?->biaya ?? 0) > 0 ? 'Rp ' . number_format($hasil->event->biaya, 0, ',', '.') : 'Gratis' }}</div>
            </div>

            @if($hasil->alasan_tolak)
                <div class="alert alert-err" style="margin-bottom:0">
                    <strong>Alasan Penolakan Bendahara:</strong> {{ $hasil->alasan_tolak }}<br>
                    <small>Anda dapat mengunggah ulang bukti pembayaran yang benar di bawah ini.</small>
                </div>
            @endif

            @if(in_array($hasil->status, ['Menunggu Pembayaran', 'Ditolak'], true))
                <form method="POST" action="{{ route('event.bukti_bayar', $hasil) }}" enctype="multipart/form-data" class="stack" style="border-top:1px solid var(--line);padding-top:16px;margin-top:8px">
                    @csrf
                    <input type="hidden" name="email_verifikasi" value="{{ $hasil->email }}">
                    <h3 style="font-size:18px">Unggah Bukti Pembayaran</h3>
                    @if($hasil->event?->info_pembayaran)
                        <p class="muted" style="font-size:13.5px">{{ $hasil->event->info_pembayaran }}</p>
                    @endif
                    <div class="field">
                        <label for="bukti_bayar">Berkas Bukti Bayar (JPG, PNG, atau PDF · Maks. 2 MB)</label>
                        <input id="bukti_bayar" name="bukti_bayar" type="file" class="input" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <button type="submit" class="btn">Unggah Bukti Pembayaran</button>
                </form>
            @endif
        </div>
    @endif
</section>
@endsection
