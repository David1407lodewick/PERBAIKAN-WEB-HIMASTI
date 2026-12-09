@extends('himasti.layouts.admin')
@section('title', 'Pemira — Panel Panitia Pemira')
@section('page_title', 'Pengelolaan Pemira')

@section('content')
<div class="alert alert-info">
    <strong>Ketentuan: </strong> Website hanya mengelola jadwal, kandidat, input perolehan suara manual, dan publikasi hasil. Tombol <strong>Umumkan Hasil</strong> hanya aktif setelah <em>tanggal selesai Pemira</em> berlalu.
</div>

<div class="card" style="margin-bottom:24px">
    <h2 style="font-size:19px">Buat Jadwal Pemira Baru</h2>
    <form method="POST" action="{{ route('admin.pemira.store') }}" class="grid-4" style="align-items:end">
        @csrf
        <div class="field" style="grid-column:span 2"><label>Nama Pemira</label><input name="nama" class="input" placeholder="PEMIRA Ketua HIMASTI 2027/2028" required></div>
        <div class="field"><label>Tanggal Mulai</label><input name="tanggal_mulai" type="date" class="input" required></div>
        <div class="field"><label>Tanggal Selesai</label><input name="tanggal_selesai" type="date" class="input" required></div>
        <button class="btn btn-sm">Buat Jadwal Pemira</button>
    </form>
</div>

<div class="stack">
    @foreach($pemiraList as $pm)
        <div class="card">
            <div class="row-between">
                <div>
                    <h2 style="font-size:21px">{{ $pm->nama }}</h2>
                    <div class="muted" style="font-size:13.5px">
                        Jadwal: {{ $pm->tanggal_mulai->format('d M Y') }} s.d. {{ $pm->tanggal_selesai->format('d M Y') }}
                    </div>
                </div>
                <div class="row">
                    @if($pm->hasil_diumumkan)
                        <span class="badge badge-ok">Hasil Sudah Diumumkan</span>
                    @elseif($pm->bolehUmumkanHasil())
                        <form method="POST" action="{{ route('admin.pemira.umumkan', $pm) }}">
                            @csrf
                            <button class="btn btn-primary btn-sm">Umumkan Hasil Resmi</button>
                        </form>
                    @else
                        <button type="button" class="btn btn-sm" style="opacity:.5;cursor:not-allowed" disabled>
                            Umumkan Hasil (Terkunci s.d. {{ $pm->tanggal_selesai->format('d M Y') }})
                        </button>
                    @endif
                </div>
            </div>

            {{-- Daftar Kandidat & Input Perolehan Suara --}}
            <div class="table-wrap" style="margin-top:8px">
                <table class="tbl">
                    <thead><tr><th>No</th><th>Nama Kandidat</th><th>Visi &amp; Misi</th><th>Perolehan Suara Manual</th></tr></thead>
                    <tbody>
                        @foreach($pm->kandidat as $k)
                            <tr>
                                <td><strong>#{{ $k->nomor_urut }}</strong></td>
                                <td><strong>{{ $k->nama }}</strong></td>
                                <td style="font-size:13px"><strong>Visi:</strong> {{ $k->visi }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.pemira.kandidat.suara', $k) }}" class="row" style="gap:6px">
                                        @csrf
                                        <input name="perolehan_suara" type="number" min="0" class="input" value="{{ $k->perolehan_suara }}" style="width:100px;padding:6px 10px">
                                        <button class="btn btn-outline btn-sm">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tambah Kandidat --}}
            <form method="POST" action="{{ route('admin.pemira.kandidat.store', $pm) }}" enctype="multipart/form-data" class="stack" style="border-top:1px solid var(--line);padding-top:14px;margin-top:8px">
                @csrf
                <strong style="font-size:14px;color:var(--ink)">Tambah Kandidat Baru</strong>
                <div class="grid-3">
                    <div class="field"><label>Nomor Urut</label><input name="nomor_urut" type="number" min="1" class="input" value="{{ $pm->kandidat->count() + 1 }}" required></div>
                    <div class="field"><label>Nama Pasangan / Kandidat</label><input name="nama" class="input" required></div>
                    <div class="field"><label>Foto (JPG/PNG ≤2MB)</label><input name="foto" type="file" class="input" accept=".jpg,.jpeg,.png"></div>
                </div>
                <div class="grid-2">
                    <div class="field"><label>Visi</label><textarea name="visi" class="textarea" style="min-height:70px" required></textarea></div>
                    <div class="field"><label>Misi</label><textarea name="misi" class="textarea" style="min-height:70px" required></textarea></div>
                </div>
                <button class="btn btn-sm" style="width:fit-content">Tambah Kandidat</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
