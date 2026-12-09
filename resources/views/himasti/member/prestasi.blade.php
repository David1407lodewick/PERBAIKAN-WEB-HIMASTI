@extends('himasti.layouts.member')
@section('title', 'Prestasi Saya — Portal Anggota')
@section('page_title', 'Prestasi Saya')

@section('content')
<div class="split">
    <div class="card">
        <span class="eyebrow">Formulir Tambah Prestasi</span>
        <h2 style="font-size:21px">Ajukan Prestasi Baru</h2>
        <p class="muted" style="font-size:13.5px">Prestasi Anda akan tampil di halaman publik setelah diverifikasi dan disetujui oleh BPH HIMASTI.</p>

        <form method="POST" action="{{ route('portal.prestasi.tambah') }}" enctype="multipart/form-data" class="stack">
            @csrf
            <div class="field"><label>Nama Lomba / Kompetisi</label><input name="nama_lomba" class="input" value="{{ old('nama_lomba') }}" required></div>
            <div class="grid-2">
                <div class="field"><label>Capaian / Juara</label><input name="capaian" class="input" value="{{ old('capaian') }}" placeholder="Mis. Juara 1 / Finalis" required></div>
                <div class="field">
                    <label>Tingkat</label>
                    <select name="tingkat" class="select" required>
                        @foreach(['Lokal/Institusi', 'Regional/Provinsi', 'Nasional', 'Internasional'] as $t)
                            <option value="{{ $t }}">{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid-2">
                <div class="field"><label>Penyelenggara</label><input name="penyelenggara" class="input" value="{{ old('penyelenggara') }}"></div>
                <div class="field"><label>Tanggal Prestasi</label><input name="tanggal" type="date" class="input" value="{{ old('tanggal', date('Y-m-d')) }}" required></div>
            </div>
            <div class="field"><label>Bukti Sertifikat / SK (JPG, PNG, PDF · Maks 2 MB)</label><input name="bukti" type="file" class="input" accept=".jpg,.jpeg,.png,.pdf" required></div>
            <button type="submit" class="btn">Ajukan Verifikasi Prestasi</button>
        </form>
    </div>

    <div class="card">
        <span class="eyebrow">Status Verifikasi BPH</span>
        <h2 style="font-size:21px">Riwayat Prestasi Saya</h2>
        @forelse($prestasis as $pr)
            <div style="padding:14px;border:1px solid var(--line);border-radius:14px">
                <div class="row-between">
                    <strong style="color:var(--ink)">{{ $pr->nama_lomba }}</strong>
                    <span class="badge {{ $pr->status === 'Disetujui' ? 'badge-ok' : ($pr->status === 'Ditolak' ? 'badge-danger' : 'badge-warn') }}">{{ $pr->status }}</span>
                </div>
                <div class="muted" style="font-size:13px;margin-top:4px">{{ $pr->capaian }} · {{ $pr->tingkat }} · {{ optional($pr->tanggal)->format('d M Y') }}</div>
                @if($pr->alasan_tolak)
                    <div style="font-size:13px;color:#B42318;margin-top:6px"><strong>Alasan Ditolak:</strong> {{ $pr->alasan_tolak }}</div>
                @endif
                @if($pr->bukti)
                    <div style="margin-top:8px"><a href="{{ route('file.bukti_prestasi', $pr) }}" class="btn btn-outline btn-sm">Unduh Bukti</a></div>
                @endif
            </div>
        @empty
            <p class="muted">Anda belum mengajukan prestasi.</p>
        @endforelse
    </div>
</div>
@endsection
