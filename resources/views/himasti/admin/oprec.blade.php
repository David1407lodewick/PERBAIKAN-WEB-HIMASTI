@extends('himasti.layouts.admin')
@section('title', 'Open Recruitment — Panel Pengurus')
@section('page_title', 'Pengelolaan Open Recruitment')

@section('content')
<div class="alert alert-info">
    <strong>Pengelola &amp; Pewawancara Open Recruitment:</strong> Modul ini dikelola oleh <strong>Panitia Pemira</strong> (sebagai Pewawancara Open Recruitment) dan <strong>Super Admin</strong> untuk mengatur periode buka/tutup pendaftaran, menjadwalkan wawancara, serta mengumumkan hasil seleksi.
</div>

<div class="split" style="margin-bottom:24px">
    <div class="card">
        <h2 style="font-size:19px">Buka / Atur Periode Open Recruitment</h2>
        <form method="POST" action="{{ route('admin.oprec.periode.store') }}" class="stack">
            @csrf
            <div class="field"><label>Nama Periode Oprec</label><input name="nama" class="input" placeholder="Open Recruitment Pengurus HIMASTI" required></div>
            <div class="grid-2">
                <div class="field"><label>Tanggal Buka</label><input name="tanggal_buka" type="date" class="input" value="{{ date('Y-m-d') }}" required></div>
                <div class="field"><label>Tanggal Tutup</label><input name="tanggal_tutup" type="date" class="input" value="{{ date('Y-m-d', strtotime('+21 days')) }}" required></div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm" style="width:fit-content">Simpan Periode Oprec</button>
        </form>
    </div>

    <div class="card">
        <h2 style="font-size:19px">Daftar Periode Open Recruitment</h2>
        @foreach($periodes as $po)
            <div style="padding:10px 0;border-bottom:1px solid var(--line)" class="row-between">
                <div>
                    <strong>{{ $po->nama }}</strong>
                    <div class="muted" style="font-size:12.5px">{{ $po->tanggal_buka->format('d M Y') }} – {{ $po->tanggal_tutup->format('d M Y') }}</div>
                </div>
                <div class="row" style="gap:6px">
                    <span class="badge badge-info">{{ $po->pendaftar_count }} pendaftar</span>
                    <span class="badge {{ $po->sedangDibuka() ? 'badge-ok' : 'badge-warn' }}">{{ $po->sedangDibuka() ? 'Dibuka' : 'Tutup' }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="card">
    <h2 style="font-size:19px">Daftar Pendaftar, Jadwal Wawancara &amp; Hasil Seleksi</h2>
    <div class="table-wrap">
        <table class="tbl">
            <thead><tr><th>Anggota</th><th>Periode &amp; Divisi Pilihan</th><th>Alasan</th><th>Status, Jadwal Wawancara &amp; Hasil</th></tr></thead>
            <tbody>
                @forelse($pendaftars as $pf)
                    <tr>
                        <td><strong>{{ $pf->anggota?->nama }}</strong><div class="muted mono" style="font-size:12px">{{ $pf->anggota?->nim }}</div></td>
                        <td><strong>{{ $pf->divisiPilihan?->nama }}</strong><div class="muted" style="font-size:12px">{{ $pf->periodeOprec?->nama }}</div></td>
                        <td style="max-width:260px">{{ $pf->alasan }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.oprec.pendaftar.update', $pf) }}" class="stack" style="gap:6px">
                                @csrf
                                <select name="status" class="select" style="padding:6px 10px">
                                    @foreach(['Diproses', 'Wawancara', 'Diterima', 'Tidak Diterima'] as $st)
                                        <option value="{{ $st }}" {{ $pf->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <input name="catatan" class="input" value="{{ $pf->catatan }}" placeholder="Jadwal wawancara / catatan pewawancara / hasil..." style="padding:6px 10px">
                                <button type="submit" class="btn btn-primary btn-sm">Simpan Keputusan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">Belum ada pendaftar Open Recruitment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
