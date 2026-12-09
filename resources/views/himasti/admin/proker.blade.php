@extends('himasti.layouts.admin')
@section('title', 'Program Kerja — Panel Pengurus')
@section('page_title', 'Program Kerja, Proposal & LPJ')

@section('content')
<div class="card" style="margin-bottom:24px">
    <h2 style="font-size:19px">Tambah Program Kerja Baru</h2>
    <form method="POST" action="{{ route('admin.proker.store') }}" class="stack">
        @csrf
        <div class="grid-3">
            <div class="field">
                <label>Divisi</label>
                <select name="divisi_id" class="select" required>
                    @foreach($divisiList as $d)
                        <option value="{{ $d->id }}">{{ $d->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Nama Program Kerja</label><input name="nama" class="input" required></div>
            <div class="field"><label>Penanggung Jawab</label><input name="penanggung_jawab" class="input" required></div>
        </div>
        <div class="grid-4">
            <div class="field"><label>Tanggal Mulai</label><input name="tanggal_mulai" type="date" class="input" required></div>
            <div class="field"><label>Tanggal Selesai</label><input name="tanggal_selesai" type="date" class="input" required></div>
            <div class="field">
                <label>Status</label>
                <select name="status" class="select">
                    @foreach(['Rencana', 'Berjalan', 'Selesai', 'Batal'] as $st)<option value="{{ $st }}">{{ $st }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label>Deskripsi Singkat</label><input name="deskripsi" class="input" placeholder="Tujuan & target program kerja"></div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm" style="width:fit-content">Simpan Program Kerja</button>
    </form>
</div>

<div class="stack">
    @forelse($prokers as $pk)
        <div class="card" id="proker-{{ $pk->id }}">
            <div class="row-between">
                <div>
                    <div class="row" style="gap:6px">
                        <span class="badge badge-info">{{ $pk->divisi?->nama }}</span>
                        <span class="badge {{ $pk->status === 'Selesai' ? 'badge-ok' : 'badge-warn' }}">{{ $pk->status }}</span>
                        <span class="badge {{ $pk->status_tinjauan === 'Disetujui' ? 'badge-ok' : ($pk->status_tinjauan === 'Perlu Revisi' ? 'badge-danger' : 'badge-outline') }}">
                            Tinjauan: {{ $pk->status_tinjauan }}
                        </span>
                        @if($pk->lpjTerlambat())
                            <span class="badge badge-danger">Perlu Tindakan: LPJ Terlambat {{ $pk->hariTerlambatLpj() }} Hari</span>
                        @endif
                    </div>
                    <h3 style="font-size:19px;margin-top:8px">{{ $pk->nama }}</h3>
                    <div class="muted" style="font-size:13px">
                        PJ: {{ $pk->penanggung_jawab }} · {{ $pk->tanggal_mulai->format('d M Y') }} s.d. {{ $pk->tanggal_selesai->format('d M Y') }}
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.proker.status', $pk) }}" class="row" style="gap:6px">
                    @csrf
                    <select name="status" class="select" style="width:auto;padding:7px 10px">
                        @foreach(['Rencana', 'Berjalan', 'Selesai', 'Batal'] as $st)
                            <option value="{{ $st }}" {{ $pk->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-outline btn-sm">Ubah Status</button>
                </form>
            </div>

            @if($pk->catatan_tinjauan)
                <div class="alert alert-info" style="margin:6px 0;padding:10px 14px;font-size:13.5px">
                    <strong>Catatan Tinjauan BPH ({{ $pk->peninjau?->nama ?? 'BPH' }}):</strong> {{ $pk->catatan_tinjauan }}
                </div>
            @endif

            <div class="grid-2" style="border-top:1px solid var(--line);padding-top:14px;margin-top:6px">
                <div class="stack" style="gap:10px">
                    <strong style="font-size:14px;color:var(--ink)">Berkas Proposal &amp; LPJ (PDF · Maks 5 MB)</strong>
                    <div class="row">
                        @if($pk->file_proposal)
                            <a href="{{ route('file.proker', [$pk, 'proposal']) }}" class="btn btn-outline btn-sm">Unduh Proposal</a>
                        @else
                            <span class="badge badge-warn">Proposal belum diunggah</span>
                        @endif
                        @if($pk->file_lpj)
                            <a href="{{ route('file.proker', [$pk, 'lpj']) }}" class="btn btn-outline btn-sm">Unduh LPJ</a>
                        @else
                            <span class="badge {{ $pk->lpjTerlambat() ? 'badge-danger' : 'badge-warn' }}">LPJ belum diunggah</span>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('admin.proker.dokumen', $pk) }}" enctype="multipart/form-data" class="row" style="gap:8px">
                        @csrf
                        <select name="jenis" class="select" style="width:auto;padding:8px 10px">
                            <option value="proposal">Proposal</option>
                            <option value="lpj" {{ $pk->lpjTerlambat() ? 'selected' : '' }}>LPJ</option>
                        </select>
                        <input type="file" name="berkas" class="input" accept=".pdf" style="max-width:240px;padding:7px" required>
                        <button type="submit" class="btn btn-primary btn-sm">Unggah PDF</button>
                    </form>
                </div>

                @if(in_array($akun->peran, ['Super Admin', 'BPH', 'Bendahara'], true))
                    <form method="POST" action="{{ route('admin.proker.tinjau', $pk) }}" class="stack" style="gap:8px">
                        @csrf
                        <strong style="font-size:14px;color:var(--ink)">Tinjauan BPH</strong>
                        <div class="row" style="gap:8px">
                            <select name="status_tinjauan" class="select" style="width:auto;padding:8px 10px">
                                <option value="Disetujui">Disetujui</option>
                                <option value="Perlu Revisi">Perlu Revisi</option>
                            </select>
                            <input name="catatan_tinjauan" class="input" placeholder="Catatan tinjauan BPH..." style="flex:1;padding:8px 10px">
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Tinjauan</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="card"><p class="muted">Belum ada program kerja dalam cakupan Anda.</p></div>
    @endforelse
</div>
@endsection
