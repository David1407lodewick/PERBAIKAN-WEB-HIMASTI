@extends('himasti.layouts.admin')
@section('title', 'Kerja Sama — Panel Pengurus')
@section('page_title', 'Pengajuan Kerja Sama & Kontak')

@section('content')
<div class="card">
    <h2 style="font-size:20px">Daftar Pengajuan Kerja Sama Masuk ({{ $daftar->count() }})</h2>
    <div class="table-wrap">
        <table class="tbl">
            <thead><tr><th>Pengirim &amp; Instansi</th><th>Jenis &amp; Pesan</th><th>Tindak Lanjut BPH</th></tr></thead>
            <tbody>
                @forelse($daftar as $ks)
                    <tr>
                        <td>
                            <strong>{{ $ks->nama }}</strong>
                            <div class="muted" style="font-size:12.5px">{{ $ks->instansi }}</div>
                            <div class="muted" style="font-size:12px">{{ $ks->email }}</div>
                        </td>
                        <td style="max-width:340px">
                            <span class="badge badge-info">{{ $ks->jenis }}</span>
                            <p style="margin-top:6px;font-size:13.5px">{{ $ks->pesan }}</p>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.kerja_sama.update', $ks) }}" class="stack" style="gap:6px">
                                @csrf
                                <select name="status" class="select" style="padding:6px 10px">
                                    @foreach(['Baru', 'Dihubungi', 'Selesai'] as $st)
                                        <option value="{{ $st }}" {{ $ks->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <input name="catatan" class="input" value="{{ $ks->catatan }}" placeholder="Catatan tindak lanjut..." style="padding:6px 10px">
                                <button class="btn btn-sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted">Belum ada pengajuan kerja sama masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
