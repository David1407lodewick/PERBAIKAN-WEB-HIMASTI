@extends('himasti.layouts.public')
@section('title', 'Kerja Sama & Kontak — HIMASTI IT Del')

@section('content')
@php $cs = $contactSettings ?? \App\Models\SiteSetting::allCached(); @endphp
<section class="page-banner">
    <div class="container">
        <span class="badge-accent-pill">Kerja Sama &amp; Kontak</span>
        <h1>Kerja Sama &amp; Kontak HIMASTI</h1>
        <p>Ajukan kerja sama sponsorship, media partner, kunjungan industri, seminar bersama, atau kirim pesan resmi kepada pengurus HIMASTI IT Del.</p>
    </div>
</section>

<section class="container" style="margin-top:28px">
    <div class="split">
        <div class="card">
            <span class="eyebrow">Informasi Kontak Resmi</span>
            <h2 style="font-size:24px">Hubungi HIMASTI IT Del</h2>
            <p class="muted">Kami terbuka untuk kolaborasi dengan perusahaan teknologi, instansi pendidikan, komunitas mahasiswa, dan alumni S1 Informatika.</p>

            <div class="stack" style="margin-top:10px">
                @if(!empty($cs['alamat_sekretariat']))
                    <div style="padding:14px;background:var(--accent-soft);border-radius:14px">
                        <strong style="color:var(--ink)">Alamat Sekretariat</strong><br>
                        {{ $cs['alamat_sekretariat'] }}
                    </div>
                @endif

                @if(!empty($cs['email_resmi']))
                    <div style="padding:14px;background:var(--accent-soft);border-radius:14px">
                        <strong style="color:var(--ink)">Email Resmi</strong><br>
                        <a href="mailto:{{ $cs['email_resmi'] }}">{{ $cs['email_resmi'] }}</a>
                    </div>
                @endif

                @if(!empty($cs['telepon']))
                    <div style="padding:14px;background:var(--accent-soft);border-radius:14px">
                        <strong style="color:var(--ink)">Telepon</strong><br>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $cs['telepon']) }}">{{ $cs['telepon'] }}</a>
                    </div>
                @endif

                @php
                    $socialLinks = array_filter([
                        'Instagram' => $cs['instagram_url'] ?? null,
                        'TikTok' => $cs['tiktok_url'] ?? null,
                        'YouTube' => $cs['youtube_url'] ?? null,
                        'LinkedIn' => $cs['linkedin_url'] ?? null,
                        'Situs Prodi Informatika' => $cs['prodi_url'] ?? null,
                    ]);
                @endphp
                @if(!empty($socialLinks))
                    <div style="padding:14px;background:var(--accent-soft);border-radius:14px">
                        <strong style="color:var(--ink);display:block;margin-bottom:8px">Media Sosial &amp; Tautan Resmi</strong>
                        <div class="row" style="gap:8px">
                            @foreach($socialLinks as $label => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">{{ $label }} &#8599;</a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(empty($cs['alamat_sekretariat']) && empty($cs['email_resmi']) && empty($cs['telepon']) && empty($socialLinks))
                    <div class="alert alert-info" style="margin-bottom:0">
                        Informasi kontak langsung sedang diperbarui oleh pengurus. Anda tetap dapat menghubungi kami melalui formulir di samping.
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <span class="eyebrow">Formulir Pengajuan</span>
            <h2 style="font-size:24px">Ajukan Kerja Sama / Pesan</h2>
            <form method="POST" action="{{ route('kerja_sama.kirim') }}" class="stack">
                @csrf
                <div class="field">
                    <label for="nama">Nama Pengirim</label>
                    <input id="nama" name="nama" type="text" class="input" value="{{ old('nama') }}" required>
                </div>
                <div class="grid-2">
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" required>
                    </div>
                    <div class="field">
                        <label for="instansi">Instansi / Perusahaan</label>
                        <input id="instansi" name="instansi" type="text" class="input" value="{{ old('instansi') }}" required>
                    </div>
                </div>
                <div class="field">
                    <label for="jenis">Jenis Kerja Sama</label>
                    <select id="jenis" name="jenis" class="select" required>
                        @foreach(['Sponsorship', 'Media Partner', 'Kunjungan Industri', 'Seminar Bersama', 'Lainnya'] as $j)
                            <option value="{{ $j }}" {{ old('jenis') === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="pesan">Detail Penawaran / Pesan</label>
                    <textarea id="pesan" name="pesan" class="textarea" placeholder="Jelaskan bentuk kerja sama, waktu kegiatan, dan informasi kontak yang dapat dihubungi..." required>{{ old('pesan') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Pengajuan Kerja Sama</button>
            </form>
        </div>
    </div>
</section>
@endsection
