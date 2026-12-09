@extends('himasti.layouts.admin')
@section('title', 'Akun Pengurus — Panel Pengurus')
@section('page_title', 'Kelola Akun Pengurus')

@section('content')
<div class="alert alert-info">
    <strong>Ketentuan: </strong> Akun dengan peran <strong>Super Admin</strong> hanya dapat dibuat, diubah, atau dinonaktifkan oleh Super Admin.
</div>

<div class="split">
    <div class="card">
        <h2 style="font-size:19px">Buat Akun Pengurus Baru</h2>
        <form method="POST" action="{{ route('admin.akun_pengurus.store') }}" class="stack">
            @csrf
            <div class="field"><label>Nama Lengkap</label><input name="nama" class="input" required></div>
            <div class="grid-2">
                <div class="field"><label>Username</label><input name="username" class="input mono" required></div>
                <div class="field"><label>Kata Sandi (Min. 8 karakter)</label><input name="password" type="password" class="input" minlength="8" required></div>
            </div>
            <div class="field">
                <label>Peran Pengurus</label>
                <select name="peran" class="select" required>
                    @if($akun->peran === 'Super Admin')
                        <option value="Super Admin">Super Admin</option>
                    @endif
                    <option value="BPH">BPH</option>
                    <option value="Ketua Divisi">Ketua Divisi</option>
                    <option value="Bendahara">Bendahara</option>
                    <option value="Panitia Pemira">Panitia Pemira</option>
                    <option value="MPH">MPH</option>
                </select>
            </div>
            <div class="field">
                <label>Divisi (Wajib untuk Ketua Divisi)</label>
                <select name="divisi_id" class="select">
                    <option value="">-- Bukan Ketua Divisi --</option>
                    @foreach($divisiList as $d)
                        <option value="{{ $d->id }}">{{ $d->nama }} {{ $d->pengelola_akademik ? '(Akademik)' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Simpan Akun Pengurus</button>
        </form>
    </div>

    <div class="card">
        <h2 style="font-size:19px">Daftar Akun Pengurus ({{ $akuns->count() }})</h2>
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Nama &amp; Username</th><th>Peran / Divisi</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($akuns as $a)
                        <tr>
                            <td><strong>{{ $a->nama }}</strong><div class="muted mono" style="font-size:12px">{{ '@' . $a->username }}</div></td>
                            <td>
                                <span class="badge badge-dark">{{ $a->peran }}</span>
                                @if($a->divisi)<div class="muted" style="font-size:12px">{{ $a->divisi->nama }}</div>@endif
                            </td>
                            <td><span class="badge {{ $a->status === 'Aktif' ? 'badge-ok' : 'badge-danger' }}">{{ $a->status }}</span></td>
                            <td>
                                @if($a->id === $akun->id)
                                    <span class="muted" style="font-size:12px">Akun Anda</span>
                                @elseif($a->peran === 'Super Admin' && $akun->peran !== 'Super Admin')
                                    <span class="badge badge-warn">Terkunci</span>
                                @else
                                    <form method="POST" action="{{ route('admin.akun_pengurus.toggle', $a) }}">
                                        @csrf
                                        <button class="btn btn-outline btn-sm">{{ $a->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
