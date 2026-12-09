@extends('himasti.layouts.admin')
@section('title', 'Akademik Pengurus — Panel HIMASTI')
@section('page_title', 'Manajemen Akademik')

@section('content')
<div class="tabs">
    <a href="{{ route('admin.akademik', ['tab' => 'bank-soal']) }}" class="tab-link {{ $tab === 'bank-soal' ? 'active' : '' }}">Moderasi Bank Soal ({{ $bankSoals->count() }})</a>
    <a href="{{ route('admin.akademik', ['tab' => 'tutor']) }}" class="tab-link {{ $tab === 'tutor' ? 'active' : '' }}">Tutor Sebaya &amp; Pengumuman ({{ $tutors->count() }})</a>
    <a href="{{ route('admin.akademik', ['tab' => 'kalender']) }}" class="tab-link {{ $tab === 'kalender' ? 'active' : '' }}">Kalender Akademik ({{ $agendas->count() }})</a>
</div>

@if($tab === 'bank-soal')
    <div class="card">
        <h2 style="font-size:20px">Moderasi Bank Soal</h2>
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Mata Kuliah</th><th>Pengunggah</th><th>Status</th><th>Berkas &amp; Moderasi</th></tr></thead>
                <tbody>
                    @foreach($bankSoals as $bs)
                        <tr>
                            <td><strong>{{ $bs->mata_kuliah }}</strong><div class="muted" style="font-size:12px">Sem {{ $bs->semester }} · {{ $bs->tahun }}</div></td>
                            <td>{{ $bs->pengunggah?->nama ?? 'Pengurus' }}</td>
                            <td>
                                <span class="badge {{ $bs->status === 'Disetujui' ? 'badge-ok' : ($bs->status === 'Ditolak' ? 'badge-danger' : 'badge-warn') }}">{{ $bs->status }}</span>
                                @if($bs->alasan_tolak)<div class="muted" style="font-size:12px">{{ $bs->alasan_tolak }}</div>@endif
                            </td>
                            <td>
                                <div class="stack" style="gap:6px">
                                    <a href="{{ route('file.bank_soal', $bs) }}" class="btn btn-outline btn-sm" style="width:fit-content">Unduh PDF</a>
                                    <form method="POST" action="{{ route('admin.akademik.bank_soal.moderasi', $bs) }}" class="row" style="gap:6px">
                                        @csrf
                                        <select name="keputusan" class="select" style="width:auto;padding:6px 10px">
                                            <option value="Disetujui">Setujui</option>
                                            <option value="Ditolak">Tolak</option>
                                        </select>
                                        <input name="alasan_tolak" class="input" placeholder="Alasan jika ditolak..." style="flex:1;padding:6px 10px">
                                        <button class="btn btn-sm">Simpan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@elseif($tab === 'tutor')
    <div class="stack">
        @foreach($tutors as $pt)
            <div class="card">
                <div class="row-between">
                    <div>
                        <span class="badge {{ $pt->status === 'Disetujui' || $pt->status === 'Selesai' ? 'badge-ok' : ($pt->status === 'Ditolak' ? 'badge-danger' : 'badge-warn') }}">{{ $pt->status }}</span>
                        <span class="badge badge-info">{{ $pt->mode }}</span>
                        <h3 style="font-size:19px;margin-top:6px">{{ $pt->mata_kuliah }} — {{ $pt->topik }}</h3>
                        <div class="muted" style="font-size:13px">Pemohon: <strong>{{ $pt->pemohon?->nama }}</strong> ({{ $pt->pemohon?->nim }}) · Waktu Luang: {{ $pt->waktu_luang }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.akademik.tutor.proses', $pt) }}" class="grid-4" style="border-top:1px solid var(--line);padding-top:12px;align-items:end">
                    @csrf
                    <div class="field">
                        <label>Status</label>
                        <select name="status" class="select">
                            @foreach(['Menunggu', 'Mencari Tutor', 'Disetujui', 'Selesai', 'Ditolak'] as $st)
                                <option value="{{ $st }}" {{ $pt->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label>Pilih Tutor (Anggota)</label>
                        <select name="tutor_id" class="select">
                            <option value="">-- Belum Ditentukan --</option>
                            @foreach($anggotas as $ang)
                                <option value="{{ $ang->id }}" {{ $pt->tutor_id == $ang->id ? 'selected' : '' }}>{{ $ang->nama }} ({{ $ang->nim }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label>Jadwal Sesi</label><input name="jadwal" class="input" value="{{ $pt->jadwal }}" placeholder="Kamis, 16:30 WIB"></div>
                    <div class="field"><label>Tempat / Tautan</label><input name="tempat_atau_tautan" class="input" value="{{ $pt->tempat_atau_tautan }}" placeholder="GD 714 / Zoom"></div>
                    <div class="field" style="grid-column:span 3"><label>Alasan Tolak (Opsional)</label><input name="alasan_tolak" class="input" value="{{ $pt->alasan_tolak }}"></div>
                    <button class="btn btn-sm">Perbarui Status</button>
                </form>

                {{-- UC-43 & BR-10: Pengumuman Tutor Sebaya HANYA untuk status Disetujui --}}
                <div style="border-top:1px solid var(--line);padding-top:12px">
                    @if($pt->bolehBuatPengumuman())
                        <form method="POST" action="{{ route('admin.akademik.tutor.pengumuman', $pt) }}" class="row" style="gap:10px">
                            @csrf
                            <input name="isi_pengumuman" class="input" value="{{ $pt->isi_pengumuman }}" placeholder="Tulis pengumuman jadwal tutor sebaya untuk seluruh anggota..." style="flex:1" required>
                            <button class="btn btn-primary btn-sm">Terbitkan Pengumuman</button>
                        </form>
                    @else
                        <span class="muted" style="font-size:13px">Ubah status menjadi <strong>Disetujui</strong> terlebih dahulu untuk membuat pengumuman tutor sebaya.</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

@else
    <div class="split">
        <div class="card">
            <h2 style="font-size:19px">Tambah Agenda Kalender Akademik</h2>
            <form method="POST" action="{{ route('admin.akademik.kalender.store') }}" class="stack">
                @csrf
                <div class="field"><label>Judul Agenda</label><input name="judul" class="input" required></div>
                <div class="field">
                    <label>Jenis Agenda</label>
                    <select name="jenis" class="select">
                        @foreach(['Akademik', 'Ujian', 'Libur', 'Organisasi', 'Deadline'] as $j)<option value="{{ $j }}">{{ $j }}</option>@endforeach
                    </select>
                </div>
                <div class="grid-2">
                    <div class="field"><label>Tanggal Mulai</label><input name="tanggal_mulai" type="date" class="input" required></div>
                    <div class="field"><label>Tanggal Selesai</label><input name="tanggal_selesai" type="date" class="input" required></div>
                </div>
                <div class="field"><label>Keterangan</label><textarea name="keterangan" class="textarea" style="min-height:80px"></textarea></div>
                <button type="submit" class="btn">Simpan Agenda</button>
            </form>
        </div>

        <div class="card">
            <h2 style="font-size:19px">Daftar Agenda Kalender</h2>
            <div class="table-wrap">
                <table class="tbl">
                    <thead><tr><th>Tanggal</th><th>Agenda</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($agendas as $ag)
                            <tr>
                                <td style="white-space:nowrap">{{ $ag->tanggal_mulai->format('d M Y') }}</td>
                                <td><span class="badge badge-info">{{ $ag->jenis }}</span> <strong>{{ $ag->judul }}</strong></td>
                                <td><form method="POST" action="{{ route('admin.akademik.kalender.delete', $ag) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
