@extends('himasti.layouts.public')
@section('title', '403 Akses Ditolak — HIMASTI IT Del')

@section('content')
<section class="container" style="padding:72px 20px;text-align:center;max-width:620px">
    <div class="card" style="align-items:center;padding:42px 28px">
        <span class="badge badge-danger" style="font-size:13px">HTTP 403 · Akses Ditolak</span>
        <h1 style="font-size:32px;margin-top:8px">Anda Tidak Memiliki Izin</h1>
        <p class="muted">{{ $pesan ?? 'Peran Anda tidak memiliki izin untuk mengakses halaman atau modul ini.' }}</p>
        <div class="row" style="margin-top:14px">
            <a href="{{ route('beranda') }}" class="btn btn-primary">Kembali ke Beranda</a>
            @if(!empty($akun))
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Dashboard Pengurus</a>
            @endif
        </div>
    </div>
</section>
@endsection
