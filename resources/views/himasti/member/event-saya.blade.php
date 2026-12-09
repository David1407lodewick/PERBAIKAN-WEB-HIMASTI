@extends('himasti.layouts.member')
@section('title', 'Event Saya — Portal Anggota')
@section('page_title', 'Event Saya')

@section('content')
<div class="row-between" style="margin-bottom:18px">
    <p class="muted">Daftar seluruh pendaftaran event Anda beserta status verifikasi pembayaran oleh Bendahara.</p>
    <a href="{{ route('event') }}" class="btn btn-sm">Jelajahi Event Lainnya</a>
</div>

<div class="stack">
    @forelse($pendaftarans as $pe)
        <div class="card">
            <div class="row-between">
                <div>
                    <span class="mono muted" style="font-size:12.5px">Nomor: {{ $pe->nomor }}</span>
                    <h2 style="font-size:20px">{{ $pe->event?->judul }}</h2>
                    <div class="muted" style="font-size:13.5px">
                        Jadwal: {{ optional($pe->event?->tanggal)->format('d M Y') }} · {{ $pe->event?->waktu }} · {{ $pe->event?->tempat }}
                    </div>
                </div>
                <span class="badge {{ $pe->status === 'Terdaftar' ? 'badge-ok' : ($pe->status === 'Ditolak' || $pe->status === 'Dibatalkan' ? 'badge-danger' : 'badge-warn') }}">
                    {{ $pe->status }}
                </span>
            </div>

            @if($pe->alasan_tolak)
                <div class="alert alert-err" style="margin-bottom:0">
                    <strong>Alasan Penolakan Bendahara:</strong> {{ $pe->alasan_tolak }}
                </div>
            @endif

            @if($pe->bukti_bayar)
                <div>
                    <a href="{{ route('file.bukti_bayar', $pe) }}" class="btn btn-outline btn-sm">Unduh Bukti Bayar Terunggah</a>
                </div>
            @endif

            @if(in_array($pe->status, ['Menunggu Pembayaran', 'Ditolak'], true))
                <form method="POST" action="{{ route('event.bukti_bayar', $pe) }}" enctype="multipart/form-data" class="row" style="border-top:1px solid var(--line);padding-top:12px">
                    @csrf
                    <input type="hidden" name="email_verifikasi" value="{{ $pe->email }}">
                    <input type="file" name="bukti_bayar" class="input" accept=".jpg,.jpeg,.png,.pdf" style="max-width:340px" required>
                    <button type="submit" class="btn btn-sm">Unggah Bukti Pembayaran (Maks 2 MB)</button>
                </form>
            @endif
        </div>
    @empty
        <div class="card"><p class="muted">Anda belum terdaftar pada event mana pun.</p></div>
    @endforelse
</div>
@endsection
