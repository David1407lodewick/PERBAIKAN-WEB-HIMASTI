@extends('himasti.layouts.public')
@section('title', 'Program Kerja — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="badge-accent-pill">Transparansi Program Kerja</span>
        <h1>Program Kerja HIMASTI</h1>
        <p>Daftar program kerja seluruh divisi dengan filter divisi, tahun, dan status pelaksanaan.</p>
    </div>
</section>

<section class="container" style="margin-top:26px">
    <form method="GET" action="{{ route('proker') }}" class="card" style="margin-bottom:22px">
        <div class="grid-4" style="align-items:end">
            <div class="field">
                <label for="divisi_id">Divisi</label>
                <select id="divisi_id" name="divisi_id" class="select">
                    <option value="">Semua Divisi</option>
                    @foreach($divisiList as $d)
                        <option value="{{ $d->id }}" {{ request('divisi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" class="select">
                    <option value="">Semua Status</option>
                    @foreach(['Rencana', 'Berjalan', 'Selesai', 'Batal'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="tahun">Tahun</label>
                <select id="tahun" name="tahun" class="select">
                    <option value="">Semua Tahun</option>
                    @foreach([2026, 2025, 2024] as $th)
                        <option value="{{ $th }}" {{ request('tahun') == $th ? 'selected' : '' }}>{{ $th }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <button type="submit" class="btn btn-sm">Terapkan Filter</button>
                <a href="{{ route('proker') }}" class="btn btn-outline btn-sm">Reset</a>
            </div>
        </div>
    </form>

    <div class="grid-2">
        @forelse($prokers as $pk)
            <article class="card">
                <div class="row-between">
                    <span class="badge badge-info">{{ $pk->divisi?->nama }}</span>
                    <span class="badge {{ $pk->status === 'Selesai' ? 'badge-ok' : ($pk->status === 'Berjalan' ? 'badge-warn' : 'badge-outline') }}">{{ $pk->status }}</span>
                </div>
                <h2 style="font-size:20px">{{ $pk->nama }}</h2>
                <p class="muted" style="font-size:14px">{{ \Illuminate\Support\Str::limit($pk->deskripsi, 140) }}</p>
                <div style="font-size:13.5px;border-top:1px solid var(--line);padding-top:10px">
                    <div><strong>Penanggung Jawab:</strong> {{ $pk->penanggung_jawab }}</div>
                    <div><strong>Jadwal:</strong> {{ $pk->tanggal_mulai->format('d M Y') }} – {{ $pk->tanggal_selesai->format('d M Y') }}</div>
                </div>
                <a href="{{ route('proker.detail', $pk) }}" class="btn btn-outline btn-sm" style="width:fit-content;margin-top:6px">Detail Program Kerja</a>
            </article>
        @empty
            <div class="card"><p class="muted">Tidak ada program kerja sesuai filter yang dipilih.</p></div>
        @endforelse
    </div>
</section>
@endsection
