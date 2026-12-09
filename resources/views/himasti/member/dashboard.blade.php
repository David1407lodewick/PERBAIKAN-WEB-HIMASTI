@extends('himasti.layouts.member')
@section('title', 'Dashboard Anggota — Portal HIMASTI')
@section('page_title', 'Dashboard Anggota')

@section('content')
<div class="grid-4" style="margin-bottom:24px">
    <div class="kpi-card"><div class="kpi-label">Event Diikuti</div><div class="kpi-val">{{ $eventSaya->count() }}</div></div>
    <div class="kpi-card"><div class="kpi-label">Aspirasi Dikirim</div><div class="kpi-val">{{ $aspirasiSaya->count() }}</div></div>
    <div class="kpi-card"><div class="kpi-label">Permintaan Tutor</div><div class="kpi-val">{{ $tutorSaya->count() }}</div></div>
    <div class="kpi-card"><div class="kpi-label">Prestasi Diajukan</div><div class="kpi-val">{{ $prestasiSayaCount }}</div></div>
</div>

@if($oprecAktif && $oprecAktif->sedangDibuka())
    <div class="alert alert-info" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
        <div>
            <strong>{{ $oprecAktif->nama }} Sedang Dibuka!</strong><br>
            Pendaftaran berlangsung sampai {{ $oprecAktif->tanggal_tutup->format('d M Y') }}.
        </div>
        <a href="{{ route('portal.oprec') }}" class="btn btn-sm">Daftar Open Recruitment</a>
    </div>
@endif

<div class="split">
    <div class="stack">
        <div class="card">
            <div class="row-between">
                <h2 style="font-size:19px">Pendaftaran Event Saya</h2>
                <a href="{{ route('portal.event_saya') }}" style="font-size:13.5px;font-weight:700">Lihat Semua &rarr;</a>
            </div>
            @forelse($eventSaya as $pe)
                <div style="padding:10px 0;border-bottom:1px solid var(--line)" class="row-between">
                    <div>
                        <strong style="color:var(--ink)">{{ $pe->event?->judul }}</strong>
                        <div class="muted mono" style="font-size:12.5px">{{ $pe->nomor }}</div>
                    </div>
                    <span class="badge {{ $pe->status === 'Terdaftar' ? 'badge-ok' : ($pe->status === 'Ditolak' ? 'badge-danger' : 'badge-warn') }}">{{ $pe->status }}</span>
                </div>
            @empty
                <p class="muted" style="font-size:14px">Belum ada pendaftaran event. <a href="{{ route('event') }}">Jelajahi Event</a>.</p>
            @endforelse
        </div>

        <div class="card">
            <div class="row-between">
                <h2 style="font-size:19px">Aspirasi Terbaru</h2>
                <a href="{{ route('portal.aspirasi') }}" style="font-size:13.5px;font-weight:700">Kirim / Lihat &rarr;</a>
            </div>
            @forelse($aspirasiSaya as $asp)
                <div style="padding:10px 0;border-bottom:1px solid var(--line)" class="row-between">
                    <div>
                        <strong style="color:var(--ink)">{{ $asp->judul }}</strong>
                        <div class="muted" style="font-size:12.5px">{{ $asp->nomor }} · {{ $asp->kategori }} · {{ $asp->tanggapan->count() }} tanggapan MPH</div>
                    </div>
                    <span class="badge {{ $asp->status === 'Selesai' ? 'badge-ok' : 'badge-info' }}">{{ $asp->status }}</span>
                </div>
            @empty
                <p class="muted" style="font-size:14px">Belum ada aspirasi yang Anda kirim.</p>
            @endforelse
        </div>
    </div>

    <div class="stack">
        <div class="card">
            <div class="row-between">
                <h2 style="font-size:19px">Pengumuman Tutor Sebaya</h2>
                <a href="{{ route('portal.akademik', ['tab' => 'tutor']) }}" style="font-size:13.5px;font-weight:700">Buka Akademik &rarr;</a>
            </div>
            @forelse($pengumumanTutor as $pt)
                <div style="padding:12px;background:var(--accent-soft);border-radius:14px">
                    <div class="row-between">
                        <strong style="color:var(--ink)">{{ $pt->mata_kuliah }}</strong>
                        <span class="badge badge-ok">{{ $pt->mode }}</span>
                    </div>
                    <p style="font-size:13.5px;margin-top:4px">{{ $pt->isi_pengumuman }}</p>
                    <div class="muted" style="font-size:12.5px;margin-top:6px">
                        Tutor: <strong>{{ $pt->tutor?->nama ?? '-' }}</strong> · Jadwal: {{ $pt->jadwal }} · {{ $pt->tempat_atau_tautan }}
                    </div>
                </div>
            @empty
                <p class="muted" style="font-size:14px">Belum ada pengumuman jadwal tutor sebaya.</p>
            @endforelse
        </div>

        <div class="card">
            <div class="row-between">
                <h2 style="font-size:19px">Status Permintaan Tutor Saya</h2>
                <a href="{{ route('portal.akademik', ['tab' => 'tutor']) }}" style="font-size:13.5px;font-weight:700">Ajukan Baru &rarr;</a>
            </div>
            @forelse($tutorSaya as $ts)
                <div style="padding:10px 0;border-bottom:1px solid var(--line)" class="row-between">
                    <div>
                        <strong style="color:var(--ink)">{{ $ts->mata_kuliah }}</strong>
                        <div class="muted" style="font-size:12.5px">{{ $ts->topik }}</div>
                    </div>
                    <span class="badge {{ $ts->status === 'Disetujui' || $ts->status === 'Selesai' ? 'badge-ok' : ($ts->status === 'Ditolak' ? 'badge-danger' : 'badge-warn') }}">{{ $ts->status }}</span>
                </div>
            @empty
                <p class="muted" style="font-size:14px">Anda belum mengajukan permintaan tutor sebaya.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
