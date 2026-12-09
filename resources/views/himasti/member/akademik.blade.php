@extends('himasti.layouts.member')
@section('title', 'Akademik Anggota — Portal HIMASTI')
@section('page_title', 'Layanan Akademik Anggota')

@section('content')
<div class="tabs">
    <a href="{{ route('portal.akademik', ['tab' => 'bank-soal']) }}" class="tab-link {{ $tab === 'bank-soal' ? 'active' : '' }}">Bank Soal ({{ $bankSoals->count() }})</a>
    <a href="{{ route('portal.akademik', ['tab' => 'tutor']) }}" class="tab-link {{ $tab === 'tutor' ? 'active' : '' }}">Tutor Sebaya &amp; Pengumuman</a>
    <a href="{{ route('portal.akademik', ['tab' => 'kalender']) }}" class="tab-link {{ $tab === 'kalender' ? 'active' : '' }}">Kalender Akademik</a>
</div>

@if($tab === 'bank-soal')
    <div class="split-main split">
        <div class="stack">
            <form method="GET" action="{{ route('portal.akademik') }}" class="card">
                <input type="hidden" name="tab" value="bank-soal">
                <div class="grid-3" style="align-items:end">
                    <div class="field">
                        <label>Cari Mata Kuliah</label>
                        <input name="q" type="search" class="input" value="{{ $q }}" placeholder="Struktur Data, Basis Data...">
                    </div>
                    <div class="field">
                        <label>Semester</label>
                        <select name="semester" class="select">
                            <option value="">Semua</option>
                            @for($s = 1; $s <= 8; $s++)
                                <option value="{{ $s }}" {{ (string)$semester === (string)$s ? 'selected' : '' }}>Semester {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="row">
                        <button type="submit" class="btn btn-sm">Cari</button>
                        <a href="{{ route('portal.akademik', ['tab' => 'bank-soal']) }}" class="btn btn-outline btn-sm">Reset</a>
                    </div>
                </div>
            </form>

            <div class="table-wrap">
                <table class="tbl">
                    <thead>
                        <tr><th>Mata Kuliah</th><th>Sem / Tahun</th><th>Pengunggah</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($bankSoals as $bs)
                            <tr>
                                <td><strong style="color:var(--ink)">{{ $bs->mata_kuliah }}</strong></td>
                                <td>Semester {{ $bs->semester }} · {{ $bs->tahun }}</td>
                                <td>{{ $bs->pengunggah?->nama ?? 'Divisi Pendidikan' }}</td>
                                <td><a href="{{ route('file.bank_soal', $bs) }}" class="btn btn-sm">Unduh PDF</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="muted">Belum ada bank soal disetujui yang cocok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <span class="eyebrow">Kontribusi Bank Soal</span>
                <h2 style="font-size:20px">Unggah Bank Soal (PDF)</h2>
                <p class="muted" style="font-size:13px">Berkas PDF maks. 10 MB. Baru tampil di katalog setelah disetujui BPH / Divisi Pendidikan.</p>
                <form method="POST" action="{{ route('portal.akademik.bank_soal') }}" enctype="multipart/form-data" class="stack">
                    @csrf
                    <div class="field"><label>Mata Kuliah</label><input name="mata_kuliah" class="input" required></div>
                    <div class="grid-2">
                        <div class="field"><label>Semester (1–8)</label><input name="semester" type="number" min="1" max="8" class="input" value="3" required></div>
                        <div class="field"><label>Tahun</label><input name="tahun" type="number" min="2015" max="2030" class="input" value="{{ date('Y') }}" required></div>
                    </div>
                    <div class="field"><label>Berkas Soal (PDF · Maks 10 MB)</label><input name="file" type="file" class="input" accept=".pdf" required></div>
                    <button type="submit" class="btn">Unggah Bank Soal</button>
                </form>
            </div>

            @if($unggahanSaya->isNotEmpty())
                <div class="card">
                    <h3 style="font-size:17px">Status Unggahan Saya</h3>
                    @foreach($unggahanSaya as $us)
                        <div style="padding:8px 0;border-bottom:1px solid var(--line)" class="row-between">
                            <div>
                                <strong>{{ $us->mata_kuliah }}</strong> ({{ $us->tahun }})
                                @if($us->alasan_tolak)<div class="muted" style="font-size:12px;color:#B42318">Ditolak: {{ $us->alasan_tolak }}</div>@endif
                            </div>
                            <span class="badge {{ $us->status === 'Disetujui' ? 'badge-ok' : ($us->status === 'Ditolak' ? 'badge-danger' : 'badge-warn') }}">{{ $us->status }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@elseif($tab === 'tutor')
    <div class="split">
        <div class="card">
            <span class="eyebrow">Ajukan Sesi Belajar</span>
            <h2 style="font-size:21px">Ajukan Permintaan Tutor Sebaya</h2>
            <form method="POST" action="{{ route('portal.akademik.tutor') }}" class="stack">
                @csrf
                <div class="field"><label>Mata Kuliah</label><input name="mata_kuliah" class="input" placeholder="Mis. Algoritma & Struktur Data" required></div>
                <div class="field"><label>Topik Materi</label><input name="topik" class="input" placeholder="Mis. Graph, Dynamic Programming" required></div>
                <div class="field"><label>Waktu Luang</label><input name="waktu_luang" class="input" placeholder="Mis. Rabu & Jumat sore 16:00 WIB" required></div>
                <div class="field">
                    <label>Mode Belajar</label>
                    <select name="mode" class="select" required>
                        <option value="Luring">Luring (Tatap Muka di Kampus)</option>
                        <option value="Daring">Daring (Online / Zoom)</option>
                    </select>
                </div>
                <button type="submit" class="btn">Ajukan Tutor Sebaya</button>
            </form>
        </div>

        <div class="stack">
            <div class="card">
                <h2 style="font-size:20px">Pengumuman Tutor Sebaya Terbuka</h2>
                @forelse($pengumumanTutor as $pt)
                    <div style="background:var(--accent-soft);padding:14px;border-radius:14px">
                        <div class="row-between">
                            <strong style="color:var(--ink)">{{ $pt->mata_kuliah }}</strong>
                            <span class="badge badge-ok">{{ $pt->mode }}</span>
                        </div>
                        <p style="font-size:14px;margin-top:4px">{{ $pt->isi_pengumuman }}</p>
                        <div class="muted" style="font-size:12.5px;margin-top:6px">
                            Tutor: <strong>{{ $pt->tutor?->nama ?? '-' }}</strong> · Jadwal: {{ $pt->jadwal }} · {{ $pt->tempat_atau_tautan }}
                        </div>
                    </div>
                @empty
                    <p class="muted">Belum ada pengumuman tutor sebaya.</p>
                @endforelse
            </div>

            <div class="card">
                <h2 style="font-size:20px">Status Permintaan Saya</h2>
                @forelse($permintaanSaya as $ps)
                    <div style="padding:10px 0;border-bottom:1px solid var(--line)">
                        <div class="row-between">
                            <strong>{{ $ps->mata_kuliah }}</strong>
                            <span class="badge {{ $ps->status === 'Disetujui' || $ps->status === 'Selesai' ? 'badge-ok' : ($ps->status === 'Ditolak' ? 'badge-danger' : 'badge-warn') }}">{{ $ps->status }}</span>
                        </div>
                        <div class="muted" style="font-size:13px">Topik: {{ $ps->topik }} ({{ $ps->mode }})</div>
                        @if($ps->jadwal)
                            <div style="font-size:13px;margin-top:4px"><strong>Jadwal:</strong> {{ $ps->jadwal }} · {{ $ps->tempat_atau_tautan }} · Tutor: {{ $ps->tutor?->nama ?? '-' }}</div>
                        @endif
                        @if($ps->alasan_tolak)
                            <div style="font-size:13px;color:#B42318">Alasan ditolak: {{ $ps->alasan_tolak }}</div>
                        @endif
                    </div>
                @empty
                    <p class="muted">Belum ada permintaan tutor dari Anda.</p>
                @endforelse
            </div>
        </div>
    </div>

@else
    <div class="card">
        <div class="row-between">
            <h2 style="font-size:20px">Agenda Kalender Akademik &amp; Event</h2>
            <a href="{{ route('kalender') }}" class="btn btn-outline btn-sm">Buka Tampilan Grid Bulan / Minggu</a>
        </div>
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Tanggal</th><th>Kategori</th><th>Judul</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @foreach($agendas as $a)
                        <tr>
                            <td style="white-space:nowrap">{{ $a->tanggal_mulai->format('d M Y') }}</td>
                            <td><span class="badge badge-info">{{ $a->jenis }}</span></td>
                            <td><strong>{{ $a->judul }}</strong></td>
                            <td>{{ $a->keterangan ?: '-' }}</td>
                        </tr>
                    @endforeach
                    @foreach($events as $e)
                        <tr>
                            <td style="white-space:nowrap">{{ $e->tanggal->format('d M Y') }}</td>
                            <td><span class="badge badge-warn">Event HIMASTI</span></td>
                            <td><a href="{{ route('event.detail', $e) }}"><strong>{{ $e->judul }}</strong></a></td>
                            <td>{{ $e->tempat }} · {{ $e->waktu }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
