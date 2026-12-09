@extends('himasti.layouts.admin')
@section('title', 'Event & Pendaftar — Panel Pengurus')
@section('page_title', 'Event & Pendaftar')

@section('content')
<div class="card" style="margin-bottom:24px">
    <h2 style="font-size:19px">Buat Event Baru</h2>
    <form method="POST" action="{{ route('admin.event.store') }}" enctype="multipart/form-data" class="stack">
        @csrf
        <div class="grid-3">
            <div class="field">
                <label>Divisi Penyelenggara</label>
                <select name="divisi_id" class="select" required>
                    @foreach($divisiList as $d)<option value="{{ $d->id }}">{{ $d->nama }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label>Judul Event</label><input name="judul" class="input" required></div>
            <div class="field"><label>Tempat</label><input name="tempat" class="input" required></div>
        </div>
        <div class="grid-4">
            <div class="field"><label>Tanggal Event</label><input name="tanggal" type="date" class="input" required></div>
            <div class="field"><label>Waktu</label><input name="waktu" class="input" placeholder="09:00 - 15:00 WIB" required></div>
            <div class="field"><label>Batas Daftar</label><input name="batas_daftar" type="date" class="input"></div>
            <div class="field"><label>Kuota Peserta</label><input name="kuota" type="number" min="1" class="input" value="100" required></div>
        </div>
        <div class="grid-4">
            <div class="field">
                <label>Sasaran Peserta</label>
                <select name="sasaran_peserta" class="select">
                    <option value="Umum">Umum</option>
                    <option value="Anggota saja">Anggota saja</option>
                </select>
            </div>
            <div class="field"><label>Biaya (Rp, 0 = Gratis)</label><input name="biaya" type="number" min="0" class="input" value="0" required></div>
            <div class="field">
                <label>Status Publikasi</label>
                <select name="status" class="select"><option value="Terbit">Terbit</option><option value="Draf">Draf</option></select>
            </div>
            <div class="field"><label>Poster (JPG/PNG ≤2MB)</label><input name="poster" type="file" class="input" accept=".jpg,.jpeg,.png"></div>
        </div>
        <div class="grid-2">
            <div class="field"><label>Deskripsi</label><textarea name="deskripsi" class="textarea" style="min-height:70px"></textarea></div>
            <div class="field"><label>Info Pembayaran (Jika Berbayar)</label><textarea name="info_pembayaran" class="textarea" style="min-height:70px" placeholder="Nomor rekening & instruksi transfer"></textarea></div>
        </div>
        <button type="submit" class="btn btn-sm" style="width:fit-content">Simpan Event</button>
    </form>
</div>

<div class="split">
    <div class="card">
        <h2 style="font-size:19px">Daftar Event</h2>
        @forelse($events as $ev)
            <div style="padding:12px;border:1px solid {{ $selectedEvent && $selectedEvent->id === $ev->id ? 'var(--accent)' : 'var(--line)' }};border-radius:14px;background:{{ $selectedEvent && $selectedEvent->id === $ev->id ? 'var(--accent-soft)' : '#fff' }}">
                <div class="row-between">
                    <a href="{{ route('admin.event', ['event_id' => $ev->id]) }}" style="font-weight:800;color:var(--ink);text-decoration:none">{{ $ev->judul }}</a>
                    <span class="badge {{ $ev->pendaftaran_dibuka ? 'badge-ok' : 'badge-warn' }}">{{ $ev->pendaftaran_dibuka ? 'Dibuka' : 'Ditutup' }}</span>
                </div>
                <div class="muted" style="font-size:12.5px;margin-top:4px">
                    {{ $ev->divisi?->nama }} · {{ $ev->tanggal->format('d M Y') }} · Kuota: {{ $ev->jumlahTerpakai() }}/{{ $ev->kuota }}
                </div>
                <div class="row" style="margin-top:8px">
                    <a href="{{ route('admin.event', ['event_id' => $ev->id]) }}" class="btn btn-outline btn-sm">Lihat Pendaftar</a>
                    <form method="POST" action="{{ route('admin.event.toggle', $ev) }}">@csrf<button class="btn btn-sm">{{ $ev->pendaftaran_dibuka ? 'Tutup Daftar' : 'Buka Daftar' }}</button></form>
                </div>
            </div>
        @empty
            <p class="muted">Belum ada event.</p>
        @endforelse
    </div>

    <div class="card">
        <div class="row-between">
            <div>
                <span class="eyebrow">Tab Pendaftar</span>
                <h2 style="font-size:19px">{{ $selectedEvent?->judul ?? 'Pilih Event' }}</h2>
            </div>
            @if($selectedEvent)
                <a href="{{ route('admin.event.export', $selectedEvent) }}" class="btn btn-primary btn-sm">Unduh Excel (.xlsx)</a>
            @endif
        </div>

        @if($selectedEvent)
            <div class="table-wrap">
                <table class="tbl">
                    <thead><tr><th>Nomor &amp; Nama</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($pendaftars as $pf)
                            <tr>
                                <td>
                                    <div class="mono" style="font-size:12px">{{ $pf->nomor }}</div>
                                    <strong>{{ $pf->nama }}</strong>
                                    <div class="muted" style="font-size:12px">{{ $pf->email }} · {{ $pf->instansi }}</div>
                                </td>
                                <td><span class="badge {{ $pf->status === 'Terdaftar' ? 'badge-ok' : ($pf->status === 'Ditolak' || $pf->status === 'Dibatalkan' ? 'badge-danger' : 'badge-warn') }}">{{ $pf->status }}</span></td>
                                <td>
                                    @if($pf->status !== 'Dibatalkan')
                                        <form method="POST" action="{{ route('admin.event.pendaftar.batal', $pf) }}">@csrf<button class="btn btn-danger btn-sm">Batalkan</button></form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="muted">Belum ada pendaftar pada event ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
