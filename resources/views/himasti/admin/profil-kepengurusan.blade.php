@extends('himasti.layouts.admin')
@section('title', 'Profil & Kepengurusan — Panel Pengurus')
@section('page_title', 'Profil dan Kepengurusan')

@section('content')
<div class="tabs">
    @foreach(['profil' => 'Profil & Visi Misi', 'periode' => 'Periode & Arsip', 'divisi' => 'Divisi', 'pengurus' => 'Struktur Pengurus', 'banner' => 'Banner Beranda'] as $key => $label)
        <a href="{{ route('admin.profil_kepengurusan', ['tab' => $key]) }}" class="tab-link {{ $tab === $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</div>

@if($tab === 'profil')
    <div class="card" style="max-width:860px">
        <h2 style="font-size:20px">Ubah Profil, Visi, dan Misi HIMASTI</h2>
        <form method="POST" action="{{ route('admin.profil_organisasi.update') }}" class="stack">
            @csrf
            <div class="field"><label>Tentang HIMASTI</label><textarea name="tentang" class="textarea" required>{{ old('tentang', $site->tentang) }}</textarea></div>
            <div class="field"><label>Visi</label><textarea name="visi" class="textarea" required>{{ old('visi', $site->visi) }}</textarea></div>
            <div class="field"><label>Misi</label><textarea name="misi" class="textarea" required>{{ old('misi', $site->misi) }}</textarea></div>
            <button type="submit" class="btn btn-primary" style="width:fit-content">Simpan Profil Organisasi</button>
        </form>
    </div>

@elseif($tab === 'periode')
    <div class="split">
        <div class="card">
            <h2 style="font-size:20px">Tambah Periode Kepengurusan</h2>
            <p class="muted" style="font-size:13.5px">Hanya ada satu periode aktif dalam satu waktu. Periode sebelumnya otomatis menjadi arsip baca-saja.</p>
            <form method="POST" action="{{ route('admin.periode.store') }}" class="stack">
                @csrf
                <div class="field"><label>Nama Periode</label><input name="nama" class="input" placeholder="Periode 2026/2027" required></div>
                <div class="grid-2">
                    <div class="field"><label>Tahun Mulai</label><input name="tahun_mulai" type="number" class="input" value="2026" required></div>
                    <div class="field"><label>Tahun Selesai</label><input name="tahun_selesai" type="number" class="input" value="2027" required></div>
                </div>
                <label style="display:flex;align-items:center;gap:8px;font-weight:700"><input type="checkbox" name="aktif" value="1"> Langsung jadikan periode aktif</label>
                <button type="submit" class="btn btn-primary">Simpan Periode</button>
            </form>
        </div>

        <div class="card">
            <h2 style="font-size:20px">Daftar Periode &amp; Arsip</h2>
            <div class="table-wrap">
                <table class="tbl">
                    <thead><tr><th>Periode</th><th>Status</th><th>Data</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($periodes as $p)
                            <tr>
                                <td><strong>{{ $p->nama }}</strong><div class="muted" style="font-size:12px">{{ $p->tahun_mulai }}–{{ $p->tahun_selesai }}</div></td>
                                <td><span class="badge {{ $p->aktif ? 'badge-ok' : 'badge-warn' }}">{{ $p->aktif ? 'Aktif' : 'Arsip (Hanya Baca)' }}</span></td>
                                <td>{{ $p->divisi_count }} divisi · {{ $p->pengurus_count }} pengurus</td>
                                <td>
                                    @if(! $p->aktif)
                                        <form method="POST" action="{{ route('admin.periode.aktifkan', $p) }}">@csrf<button class="btn btn-outline btn-sm">Aktifkan</button></form>
                                    @else
                                        <span class="muted" style="font-size:12.5px">Sedang Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@elseif($tab === 'divisi')
    <div class="split">
        <div class="card">
            <h2 style="font-size:20px">Tambah Divisi (Periode Aktif)</h2>
            <form method="POST" action="{{ route('admin.divisi.store') }}" class="stack">
                @csrf
                <input type="hidden" name="periode_id" value="{{ $periodeAktif?->id }}">
                <div class="field"><label>Nama Divisi</label><input name="nama" class="input" required></div>
                <div class="field"><label>Deskripsi Divisi</label><textarea name="deskripsi" class="textarea"></textarea></div>
                <div class="field">
                    <label style="display:flex;align-items:center;gap:8px;font-weight:700;cursor:pointer">
                        <input type="checkbox" name="pengelola_akademik" value="1"> Divisi Pengelola Akademik
                    </label>
                    <span class="help">Centang jika ketua divisi ini berwenang mengelola Bank Soal, Tutor Sebaya, dan Kalender Akademik.</span>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Divisi</button>
            </form>
        </div>
        <div class="card">
            <h2 style="font-size:20px">Daftar Divisi</h2>
            <div class="table-wrap">
                <table class="tbl">
                    <thead><tr><th>Divisi</th><th>Periode</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($divisis as $d)
                            <tr>
                                <td>
                                    <strong>{{ $d->nama }}</strong>
                                    @if($d->pengelola_akademik)<span class="badge badge-ok" style="margin-left:6px">Akademik</span>@endif
                                </td>
                                <td>{{ $d->periode?->nama }}</td>
                                <td>
                                    @if($d->periode && $d->periode->aktif)
                                        <form method="POST" action="{{ route('admin.divisi.delete', $d) }}" onsubmit="return confirm('Hapus divisi ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                                    @else
                                        <span class="badge badge-warn">Arsip</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@elseif($tab === 'pengurus')
    <div class="split">
        <div class="card">
            <h2 style="font-size:20px">Tambah Pengurus (Periode Aktif)</h2>
            <form method="POST" action="{{ route('admin.pengurus.store') }}" enctype="multipart/form-data" class="stack">
                @csrf
                <input type="hidden" name="periode_id" value="{{ $periodeAktif?->id }}">
                <div class="field"><label>Nama Lengkap</label><input name="nama" class="input" required></div>
                <div class="field"><label>Jabatan</label><input name="jabatan" class="input" required></div>
                <div class="field">
                    <label>Divisi (Kosongkan untuk BPH / MPH)</label>
                    <select name="divisi_id" class="select">
                        <option value="">-- Inti / BPH / MPH --</option>
                        @foreach($divisis->where('periode_id', $periodeAktif?->id) as $d)
                            <option value="{{ $d->id }}">{{ $d->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid-2">
                    <div class="field"><label>Urutan Tampil</label><input name="urutan" type="number" class="input" value="10"></div>
                    <div class="field"><label>Foto (JPG/PNG ≤2MB)</label><input name="foto" type="file" class="input" accept=".jpg,.jpeg,.png"></div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Pengurus</button>
            </form>
        </div>

        <div class="card">
            <h2 style="font-size:20px">Daftar Pengurus</h2>
            <div class="table-wrap">
                <table class="tbl">
                    <thead><tr><th>Nama &amp; Jabatan</th><th>Periode / Divisi</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($pengurusList as $pg)
                            <tr>
                                <td><strong>{{ $pg->nama }}</strong><div class="muted" style="font-size:12.5px">{{ $pg->jabatan }}</div></td>
                                <td>{{ $pg->periode?->nama }}<div class="muted" style="font-size:12px">{{ $pg->divisi?->nama ?? 'Inti' }}</div></td>
                                <td>
                                    @if($pg->periode && $pg->periode->aktif)
                                        <form method="POST" action="{{ route('admin.pengurus.delete', $pg) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                                    @else
                                        <span class="badge badge-warn">Arsip</span>
                                    @endif
                                </td>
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
            <h2 style="font-size:20px">Tambah Banner Beranda Terjadwal</h2>
            <form method="POST" action="{{ route('admin.banner.store') }}" enctype="multipart/form-data" class="stack">
                @csrf
                <div class="field"><label>Judul Banner</label><input name="judul" class="input" required></div>
                <div class="field"><label>Tautan Tujuan</label><input name="tautan" class="input" placeholder="/event atau https://..."></div>
                <div class="grid-2">
                    <div class="field"><label>Tampil Mulai</label><input name="tampil_mulai" type="date" class="input" value="{{ date('Y-m-d') }}" required></div>
                    <div class="field"><label>Tampil Sampai</label><input name="tampil_sampai" type="date" class="input" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required></div>
                </div>
                <div class="grid-2">
                    <div class="field"><label>Urutan</label><input name="urutan" type="number" class="input" value="1"></div>
                    <div class="field"><label>Gambar (JPG/PNG ≤2MB)</label><input name="gambar" type="file" class="input" accept=".jpg,.jpeg,.png"></div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Banner</button>
            </form>
        </div>

        <div class="card">
            <h2 style="font-size:20px">Daftar Banner Terjadwal</h2>
            <div class="table-wrap">
                <table class="tbl">
                    <thead><tr><th>Judul</th><th>Jadwal Tampil</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($banners as $b)
                            <tr>
                                <td><strong>{{ $b->judul }}</strong><div class="muted" style="font-size:12px">{{ $b->tautan ?: '-' }}</div></td>
                                <td style="white-space:nowrap">{{ $b->tampil_mulai->format('d M Y') }} – {{ $b->tampil_sampai->format('d M Y') }}</td>
                                <td><form method="POST" action="{{ route('admin.banner.delete', $b) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
