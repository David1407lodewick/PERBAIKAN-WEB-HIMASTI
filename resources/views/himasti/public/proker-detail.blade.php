@extends('himasti.layouts.public')
@section('title', $proker->nama . ' — Program Kerja HIMASTI')

@section('content')
<section class="page-banner">
    <div class="container">
        <a href="{{ route('proker') }}" style="color:#FFD23F;text-decoration:none;font-weight:700">&larr; Kembali ke Program Kerja</a>
        <h1>{{ $proker->nama }}</h1>
        <p>{{ $proker->divisi?->nama }} · {{ $proker->divisi?->periode?->nama }}</p>
    </div>
</section>

<section class="container" style="margin-top:28px;max-width:860px">
    <div class="card">
        <div class="row-between">
            <span class="badge badge-info">{{ $proker->divisi?->nama }}</span>
            <span class="badge badge-ok">Status: {{ $proker->status }}</span>
        </div>
        <div class="grid-2" style="margin-top:10px">
            <div><strong style="color:var(--ink)">Penanggung Jawab:</strong><br>{{ $proker->penanggung_jawab }}</div>
            <div><strong style="color:var(--ink)">Jadwal Pelaksanaan:</strong><br>{{ $proker->tanggal_mulai->format('d M Y') }} s.d. {{ $proker->tanggal_selesai->format('d M Y') }}</div>
        </div>
        <div style="margin-top:12px">
            <strong style="color:var(--ink)">Deskripsi Program Kerja</strong>
            <p style="margin-top:6px;white-space:pre-line">{{ $proker->deskripsi }}</p>
        </div>
        <div class="alert alert-info" style="margin-top:12px;margin-bottom:0">
            Catatan: Dokumen internal Proposal dan LPJ program kerja hanya dapat diakses oleh pengurus melalui Panel Pengurus (ketentuan akses internal).
        </div>
    </div>
</section>
@endsection
