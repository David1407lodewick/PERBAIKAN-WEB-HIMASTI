@extends('himasti.layouts.member')
@section('title', 'Profil Saya — Portal Anggota')
@section('page_title', 'Profil Saya')

@section('content')
<div class="split">
    <div class="card">
        <span class="eyebrow">Data Akademik SDI (Terkunci)</span>
        <h2 style="font-size:21px">Identitas Resmi Akun SDI</h2>
        <p class="muted" style="font-size:13.5px">Data di bawah ini disinkronkan dari Akun SDI IT Del dan tidak dapat diubah manual demi keakuratan keanggotaan S1 Informatika.</p>

        <div class="stack" style="margin-top:8px">
            <div class="field"><label>NIM</label><input class="input mono" value="{{ $anggota->nim }}" readonly></div>
            <div class="field"><label>Nama Lengkap</label><input class="input" value="{{ $anggota->nama }}" readonly></div>
            <div class="grid-2">
                <div class="field"><label>Program Studi</label><input class="input" value="{{ $anggota->program_studi }}" readonly></div>
                <div class="field"><label>Angkatan</label><input class="input" value="{{ $anggota->angkatan }}" readonly></div>
            </div>
            <div class="field"><label>Email SDI</label><input class="input" value="{{ $anggota->email }}" readonly></div>
        </div>
    </div>

    <div class="card">
        <span class="eyebrow">Data Tambahan Anggota</span>
        <h2 style="font-size:21px">Ubah Informasi Tambahan</h2>
        <form method="POST" action="{{ route('portal.profil.update') }}" enctype="multipart/form-data" class="stack">
            @csrf
            @if($anggota->foto)
                <img src="{{ asset($anggota->foto) }}" alt="Foto Profil {{ $anggota->nama }}" style="width:92px;height:92px;border-radius:50%;object-fit:cover;border:3px solid var(--accent)">
            @endif
            <div class="field">
                <label for="no_hp">Nomor HP / WhatsApp</label>
                <input id="no_hp" name="no_hp" type="text" class="input" value="{{ old('no_hp', $anggota->no_hp) }}" placeholder="08xxxxxxxxxx">
            </div>
            <div class="field">
                <label for="bio">Bio Singkat</label>
                <textarea id="bio" name="bio" class="textarea" placeholder="Ceritakan minat Anda di bidang Informatika...">{{ old('bio', $anggota->bio) }}</textarea>
            </div>
            <div class="field">
                <label for="foto">Foto Profil (JPG/PNG · Maks. 2 MB)</label>
                <input id="foto" name="foto" type="file" class="input" accept=".jpg,.jpeg,.png">
            </div>
            <button type="submit" class="btn">Simpan Perubahan Profil</button>
        </form>
    </div>
</div>
@endsection
