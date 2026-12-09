@extends('himasti.layouts.admin')
@section('title', 'Pengaturan Situs — Panel Pengurus')
@section('page_title', 'Pengaturan Situs')

@section('content')
<div class="card" style="max-width:760px">
    <h2 style="font-size:20px">Identitas, Kontak &amp; Media Sosial Situs</h2>
    <form method="POST" action="{{ route('admin.pengaturan_situs.update') }}" enctype="multipart/form-data" class="stack">
        @csrf
        <div class="field"><label>Nama Situs</label><input name="nama_situs" class="input" value="{{ old('nama_situs', $site->nama_situs) }}" required></div>
        <div class="grid-2">
            <div class="field"><label>Email Resmi</label><input name="email" type="email" class="input" value="{{ old('email', $site->email) }}"></div>
            <div class="field"><label>Instagram</label><input name="instagram" class="input" value="{{ old('instagram', $site->instagram) }}"></div>
        </div>
        <div class="grid-2">
            <div class="field"><label>Nomor WhatsApp Humas</label><input name="no_whatsapp" class="input mono" value="{{ old('no_whatsapp', $site->no_whatsapp) }}"></div>
            <div class="field"><label>Nomor WhatsApp HIMASTI Store</label><input name="no_whatsapp_store" class="input mono" value="{{ old('no_whatsapp_store', $site->no_whatsapp_store) }}"></div>
        </div>
        <div class="field"><label>Logo Situs (JPG/PNG ≤2MB)</label><input name="logo" type="file" class="input" accept=".jpg,.jpeg,.png"></div>
        <button type="submit" class="btn" style="width:fit-content">Simpan Pengaturan Situs</button>
    </form>
</div>
@endsection
