@extends('himasti.layouts.admin')
@section('title', 'Verifikasi Pembayaran Event — Panel Bendahara')
@section('page_title', 'Verifikasi Pembayaran Event')

@section('content')
<div class="alert alert-info">
    <strong>Ketentuan: </strong> Pendaftaran event berbayar baru sah berstatus <strong>Terdaftar</strong> setelah bukti pembayaran diperiksa dan disetujui oleh Bendahara HIMASTI (atau Super Admin).
</div>

<div class="card" style="margin-bottom:24px">
    <h2 style="font-size:20px">Menunggu Verifikasi ({{ $pending->count() }})</h2>
    @forelse($pending as $p)
        <div style="padding:16px;border:1px solid var(--line);border-radius:16px" class="stack">
            <div class="row-between">
                <div>
                    <span class="mono muted" style="font-size:12.5px">{{ $p->nomor }}</span>
                    <h3 style="font-size:18px">{{ $p->nama }} — {{ $p->event?->judul }}</h3>
                    <div class="muted" style="font-size:13px">{{ $p->email }} · Biaya Event: Rp {{ number_format($p->event?->biaya ?? 0, 0, ',', '.') }}</div>
                </div>
                @if($p->bukti_bayar)
                    <a href="{{ route('file.bukti_bayar', $p) }}" class="btn btn-outline btn-sm">Unduh / Lihat Bukti Bayar</a>
                @endif
            </div>

            <div class="row" style="gap:10px;border-top:1px solid var(--line);padding-top:12px">
                <form method="POST" action="{{ route('admin.verifikasi_bayar.aksi', $p) }}">
                    @csrf
                    <input type="hidden" name="keputusan" value="setujui">
                    <button class="btn btn-sm">Setujui (Sah Terdaftar)</button>
                </form>

                <form method="POST" action="{{ route('admin.verifikasi_bayar.aksi', $p) }}" class="row" style="flex:1;gap:8px">
                    @csrf
                    <input type="hidden" name="keputusan" value="tolak">
                    <input name="alasan_tolak" class="input" placeholder="Alasan penolakan (wajib jika ditolak)..." style="flex:1;padding:8px 12px" required>
                    <button class="btn btn-danger btn-sm">Tolak Bukti</button>
                </form>
            </div>
        </div>
    @empty
        <p class="muted">Tidak ada bukti pembayaran yang menunggu verifikasi saat ini.</p>
    @endforelse
</div>

<div class="card">
    <h2 style="font-size:20px">Riwayat Verifikasi Terakhir</h2>
    <div class="table-wrap">
        <table class="tbl">
            <thead><tr><th>Nomor</th><th>Peserta &amp; Event</th><th>Status</th><th>Verifikator</th></tr></thead>
            <tbody>
                @foreach($riwayat as $r)
                    <tr>
                        <td class="mono">{{ $r->nomor }}</td>
                        <td><strong>{{ $r->nama }}</strong><div class="muted" style="font-size:12px">{{ $r->event?->judul }}</div></td>
                        <td><span class="badge {{ $r->status === 'Terdaftar' ? 'badge-ok' : 'badge-danger' }}">{{ $r->status }}</span></td>
                        <td>{{ $r->verifikator?->nama ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
