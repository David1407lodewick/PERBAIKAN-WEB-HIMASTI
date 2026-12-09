@extends('himasti.layouts.member')
@section('title', 'Open Recruitment — Portal Anggota')
@section('page_title', 'Open Recruitment Pengurus')

@section('content')
<div class="split">
    <div class="card">
        <span class="eyebrow">Formulir Pendaftaran</span>
        <h2 style="font-size:21px">{{ $periodeOprecAktif?->nama ?? 'Open Recruitment HIMASTI' }}</h2>

        @if(! $periodeOprecAktif || ! $periodeOprecAktif->sedangDibuka())
            <div class="alert alert-warn" style="margin-bottom:0">
                Saat ini belum ada periode Open Recruitment yang sedang dibuka.
            </div>
        @elseif($sudahDaftarAktif)
            <div class="alert alert-ok" style="margin-bottom:0">
                <strong>Anda sudah terdaftar pada periode ini.</strong><br>
                Divisi Pilihan: <strong>{{ $sudahDaftarAktif->divisiPilihan?->nama }}</strong><br>
                Status Saat Ini: <strong>{{ $sudahDaftarAktif->status }}</strong>
                @if($sudahDaftarAktif->catatan)
                    <br>Catatan Pengurus: {{ $sudahDaftarAktif->catatan }}
                @endif
            </div>
        @else
            <p class="muted" style="font-size:13.5px">
                Periode dibuka: <strong>{{ $periodeOprecAktif->tanggal_buka->format('d M Y') }}</strong> s.d. <strong>{{ $periodeOprecAktif->tanggal_tutup->format('d M Y') }}</strong>. Satu anggota hanya dapat mendaftar 1 kali pada setiap periode.
            </p>
            <form method="POST" action="{{ route('portal.oprec.daftar') }}" class="stack">
                @csrf
                <input type="hidden" name="periode_oprec_id" value="{{ $periodeOprecAktif->id }}">
                <div class="field">
                    <label for="divisi_pilihan_id">Divisi Pilihan</label>
                    <select id="divisi_pilihan_id" name="divisi_pilihan_id" class="select" required>
                        <option value="">-- Pilih Divisi --</option>
                        @foreach($divisiList as $div)
                            <option value="{{ $div->id }}">{{ $div->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="alasan">Alasan &amp; Motivasi Bergabung</label>
                    <textarea id="alasan" name="alasan" class="textarea" placeholder="Ceritakan pengalaman, keahlian, dan motivasi Anda memilih divisi ini..." required>{{ old('alasan') }}</textarea>
                </div>
                <button type="submit" class="btn">Kirim Pendaftaran Oprec</button>
            </form>
        @endif
    </div>

    <div class="card">
        <span class="eyebrow">Status Seleksi</span>
        <h2 style="font-size:21px">Riwayat Pendaftaran Saya</h2>
        @forelse($riwayatOprec as $ro)
            <div style="padding:14px;border:1px solid var(--line);border-radius:14px">
                <div class="row-between">
                    <strong style="color:var(--ink)">{{ $ro->periodeOprec?->nama }}</strong>
                    <span class="badge {{ $ro->status === 'Diterima' ? 'badge-ok' : ($ro->status === 'Tidak Diterima' ? 'badge-danger' : 'badge-warn') }}">{{ $ro->status }}</span>
                </div>
                <div class="muted" style="font-size:13.5px;margin-top:4px">Divisi Pilihan: <strong>{{ $ro->divisiPilihan?->nama }}</strong></div>
                <p style="font-size:13.5px;margin-top:6px">{{ $ro->alasan }}</p>
                @if($ro->catatan)
                    <div class="alert alert-info" style="margin-top:8px;margin-bottom:0;padding:10px 12px;font-size:13px">
                        <strong>Catatan BPH:</strong> {{ $ro->catatan }}
                    </div>
                @endif
            </div>
        @empty
            <p class="muted">Anda belum memiliki riwayat pendaftaran Open Recruitment.</p>
        @endforelse
    </div>
</div>
@endsection
