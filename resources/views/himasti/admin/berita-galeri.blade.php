@extends('himasti.layouts.admin')
@section('title', 'Berita & Galeri — Panel Pengurus')
@section('page_title', 'Berita dan Galeri')

@section('content')
<div class="tabs">
    <a href="{{ route('admin.berita_galeri', ['tab' => 'berita']) }}" class="tab-link {{ $tab !== 'galeri' ? 'active' : '' }}">Berita ({{ $beritas->count() }})</a>
    <a href="{{ route('admin.berita_galeri', ['tab' => 'galeri']) }}" class="tab-link {{ $tab === 'galeri' ? 'active' : '' }}">Album Galeri ({{ $albums->count() }})</a>
</div>

@if($tab !== 'galeri')
    <div class="split">
        <div class="card">
            <h2 style="font-size:19px">Tulis Berita Baru</h2>
            <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data" class="stack">
                @csrf
                <div class="field">
                    <label>Divisi</label>
                    <select name="divisi_id" class="select" required>
                        @foreach($divisiList as $d)<option value="{{ $d->id }}">{{ $d->nama }}</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>Judul Berita</label><input name="judul" class="input" required></div>
                <div class="field"><label>Isi Berita</label><textarea name="isi" class="textarea" required></textarea></div>
                <div class="grid-2">
                    <div class="field">
                        <label>Status</label>
                        <select name="status" class="select"><option value="Terbit">Terbit</option><option value="Draf">Draf</option></select>
                    </div>
                    <div class="field"><label>Tanggal Terbit</label><input name="tanggal_terbit" type="date" class="input" value="{{ date('Y-m-d') }}"></div>
                </div>
                <div class="field"><label>Gambar Sampul (JPG/PNG ≤2MB)</label><input name="gambar" type="file" class="input" accept=".jpg,.jpeg,.png"></div>
                <button type="submit" class="btn">Simpan Berita</button>
            </form>
        </div>

        <div class="card">
            <h2 style="font-size:19px">Daftar Berita</h2>
            <div class="table-wrap">
                <table class="tbl">
                    <thead><tr><th>Judul &amp; Divisi</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($beritas as $b)
                            <tr>
                                <td><strong>{{ $b->judul }}</strong><div class="muted" style="font-size:12px">{{ $b->divisi?->nama }} · {{ optional($b->tanggal_terbit)->format('d M Y') }}</div></td>
                                <td><span class="badge {{ $b->status === 'Terbit' ? 'badge-ok' : 'badge-warn' }}">{{ $b->status }}</span></td>
                                <td><form method="POST" action="{{ route('admin.berita.delete', $b) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="split">
        <div class="card">
            <h2 style="font-size:19px">Buat Album Galeri Baru</h2>
            <form method="POST" action="{{ route('admin.album.store') }}" class="stack">
                @csrf
                <div class="field">
                    <label>Divisi</label>
                    <select name="divisi_id" class="select" required>
                        @foreach($divisiList as $d)<option value="{{ $d->id }}">{{ $d->nama }}</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>Judul Album</label><input name="judul" class="input" required></div>
                <div class="field"><label>Tanggal Kegiatan</label><input name="tanggal_kegiatan" type="date" class="input" value="{{ date('Y-m-d') }}" required></div>
                <button type="submit" class="btn">Buat Album</button>
            </form>
        </div>

        <div class="stack">
            @foreach($albums as $alb)
                <div class="card">
                    <div class="row-between">
                        <div>
                            <h3 style="font-size:18px">{{ $alb->judul }}</h3>
                            <div class="muted" style="font-size:12.5px">{{ $alb->divisi?->nama }} · {{ $alb->tanggal_kegiatan->format('d M Y') }} · {{ $alb->foto->count() }} foto</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.album.foto', $alb) }}" enctype="multipart/form-data" class="row" style="gap:8px">
                        @csrf
                        <input type="file" name="file" class="input" accept=".jpg,.jpeg,.png" style="max-width:220px;padding:7px" required>
                        <input name="keterangan" class="input" placeholder="Keterangan foto..." style="flex:1;padding:8px 10px">
                        <button class="btn btn-sm">Unggah Foto</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
