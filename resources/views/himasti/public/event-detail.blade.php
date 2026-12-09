@extends('himasti.layouts.public')
@section('title', $event->judul . ' — Event HIMASTI')

@section('content')
<section class="page-banner">
    <div class="container">
        <a href="{{ route('event') }}" style="color:#FFD23F;text-decoration:none;font-weight:700">&larr; Kembali ke Daftar Event</a>
        <h1>{{ $event->judul }}</h1>
        <p>{{ $event->divisi?->nama }} · {{ $event->tanggal->format('d M Y') }} · {{ $event->waktu }}</p>
    </div>
</section>

<section class="container" style="margin-top:28px">
    <div class="split-main split">
        <div class="card">
            @if($event->poster)
                <img src="{{ asset($event->poster) }}" alt="Poster {{ $event->judul }}" style="border-radius:14px;max-height:360px;object-fit:cover;width:100%">
            @endif
            <div class="row">
                <span class="badge badge-info">Sasaran: {{ $event->sasaran_peserta }}</span>
                <span class="badge {{ $event->biaya > 0 ? 'badge-warn' : 'badge-ok' }}">
                    Biaya: {{ $event->biaya > 0 ? 'Rp ' . number_format($event->biaya, 0, ',', '.') : 'Gratis' }}
                </span>
                <span class="badge badge-dark">Sisa Kuota: {{ $event->sisaKuota() }} / {{ $event->kuota }}</span>
            </div>

            <div class="grid-2" style="background:var(--accent-soft);padding:16px;border-radius:14px;margin-top:8px;font-size:14px">
                <div><strong>Tanggal &amp; Waktu:</strong><br>{{ $event->tanggal->format('d M Y') }}, {{ $event->waktu }}</div>
                <div><strong>Tempat:</strong><br>{{ $event->tempat }}</div>
                <div><strong>Batas Pendaftaran:</strong><br>{{ $event->batas_daftar ? $event->batas_daftar->format('d M Y') : '-' }}</div>
                <div><strong>Status Pendaftaran:</strong><br>{{ $event->pendaftaranMasihDibuka() ? 'Dibuka' : 'Ditutup / Penuh' }}</div>
            </div>

            <h2 style="font-size:20px;margin-top:10px">Deskripsi Kegiatan</h2>
            <p style="white-space:pre-line">{{ $event->deskripsi }}</p>

            @if($event->biaya > 0 && $event->info_pembayaran)
                <div class="alert alert-warn" style="margin-top:10px;margin-bottom:0">
                    <strong>Informasi Pembayaran:</strong><br>
                    {{ $event->info_pembayaran }}<br>
                    <small>Setelah mendaftar, unggah bukti bayar agar diverifikasi oleh Bendahara HIMASTI.</small>
                </div>
            @endif
        </div>

        {{-- Formulir Pendaftaran Event (Layar 5 / UC-15) --}}
        <div class="card">
            <span class="eyebrow">Pendaftaran Event</span>
            <h2 style="font-size:22px">Formulir Pendaftaran</h2>

            @if(! $event->pendaftaranMasihDibuka())
                <div class="alert alert-warn" style="margin-bottom:0">
                    Pendaftaran untuk event ini telah ditutup, melewati batas waktu, atau kuota telah penuh.
                </div>
            @elseif($event->sasaran_peserta === 'Anggota saja' && empty($currentAnggota))
                <div class="alert alert-info">
                    Event ini khusus untuk <strong>Anggota HIMASTI (Mahasiswa S1 Informatika)</strong>. Silakan masuk dengan Akun SDI untuk mendaftar.
                </div>
                <a href="{{ route('login', ['tab' => 'anggota']) }}" class="btn">Masuk dengan Akun SDI</a>
            @else
                <form method="POST" action="{{ route('event.daftar', $event) }}" class="stack">
                    @csrf
                    <div class="field">
                        <label for="nama">Nama Lengkap</label>
                        <input id="nama" name="nama" type="text" class="input"
                               value="{{ old('nama', $currentAnggota->nama ?? '') }}"
                               {{ !empty($currentAnggota) ? 'readonly' : '' }} required>
                    </div>
                    <div class="field">
                        <label for="email">Email Aktif</label>
                        <input id="email" name="email" type="email" class="input"
                               value="{{ old('email', $currentAnggota->email ?? '') }}"
                               {{ !empty($currentAnggota) ? 'readonly' : '' }} required>
                        <span class="help">Satu NIM atau satu email hanya dapat mendaftar 1 kali per event.</span>
                    </div>
                    <div class="field">
                        <label for="no_hp">Nomor HP / WhatsApp</label>
                        <input id="no_hp" name="no_hp" type="text" class="input"
                               value="{{ old('no_hp', $currentAnggota->no_hp ?? '') }}" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="field">
                        <label for="instansi">Instansi / Prodi</label>
                        <input id="instansi" name="instansi" type="text" class="input"
                               value="{{ old('instansi', !empty($currentAnggota) ? 'Institut Teknologi Del (' . $currentAnggota->nim . ')' : '') }}"
                               placeholder="Contoh: Institut Teknologi Del / Umum">
                    </div>
                    <button type="submit" class="btn" style="width:100%">Daftar Event Sekarang</button>
                </form>
            @endif

            <div style="border-top:1px solid var(--line);padding-top:14px;margin-top:8px">
                <a href="{{ route('event.cek_status') }}" style="font-weight:700;font-size:13.5px">Sudah mendaftar? Cek status &amp; unggah bukti bayar &rarr;</a>
            </div>
        </div>
    </div>
</section>
@endsection
