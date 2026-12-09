@extends('himasti.layouts.admin')
@section('title', 'Merchandise — Panel Pengurus')
@section('page_title', 'HIMASTI Store Merchandise')

@section('content')
<div class="split" style="margin-bottom:24px">
    <div class="card">
        <h2 style="font-size:19px">Tambah Produk Merchandise</h2>
        <form method="POST" action="{{ route('admin.merchandise.store') }}" enctype="multipart/form-data" class="stack">
            @csrf
            <div class="field"><label>Nama Produk</label><input name="nama" class="input" required></div>
            <div class="grid-2">
                <div class="field"><label>Harga (Rp)</label><input name="harga" type="number" min="0" class="input" required></div>
                <div class="field"><label>Status</label><select name="status" class="select"><option value="Tersedia">Tersedia</option><option value="Habis">Habis</option></select></div>
            </div>
            <div class="field"><label>Varian (Ukuran / Warna)</label><input name="varian" class="input" placeholder="S, M, L, XL (Navy)"></div>
            <div class="field"><label>Deskripsi</label><textarea name="deskripsi" class="textarea" style="min-height:80px"></textarea></div>
            <div class="field"><label>Foto Produk (JPG/PNG ≤2MB)</label><input name="foto" type="file" class="input" accept=".jpg,.jpeg,.png"></div>
            <button type="submit" class="btn">Simpan Produk</button>
        </form>
    </div>

    <div class="stack">
        <div class="card">
            <h2 style="font-size:19px">Nomor WhatsApp Penjual</h2>
            <p class="muted" style="font-size:13.5px">Digunakan untuk tombol <strong>Hubungi Penjual (WhatsApp)</strong> di halaman HIMASTI Store.</p>
            <form method="POST" action="{{ route('admin.merchandise.whatsapp') }}" class="row" style="gap:10px">
                @csrf
                <input name="no_whatsapp_store" class="input mono" value="{{ $site->no_whatsapp_store ?? '6281264009911' }}" style="flex:1" required>
                <button class="btn btn-sm">Simpan Nomor WA</button>
            </form>
        </div>

        <div class="card">
            <h2 style="font-size:19px">Daftar Produk ({{ $produks->count() }})</h2>
            <div class="table-wrap">
                <table class="tbl">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($produks as $pr)
                            <tr>
                                <td><strong>{{ $pr->nama }}</strong><div class="muted" style="font-size:12px">{{ $pr->varian }}</div></td>
                                <td style="white-space:nowrap">Rp {{ number_format($pr->harga, 0, ',', '.') }}</td>
                                <td><span class="badge {{ $pr->status === 'Tersedia' ? 'badge-ok' : 'badge-danger' }}">{{ $pr->status }}</span></td>
                                <td>
                                    <div class="row" style="gap:6px">
                                        <form method="POST" action="{{ route('admin.merchandise.toggle', $pr) }}">@csrf<button class="btn btn-outline btn-sm">Ubah Stok</button></form>
                                        <form method="POST" action="{{ route('admin.merchandise.delete', $pr) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
