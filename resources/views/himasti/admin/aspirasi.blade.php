@extends('himasti.layouts.admin')
@section('title', 'Aspirasi Anggota — Panel MPH')
@section('page_title', 'Tindak Lanjut Aspirasi MPH')

@section('content')
<div class="alert alert-info">
    <strong>Proteksi Privasi Anonim:</strong> Nama dan NIM pengirim aspirasi yang memilih opsi <strong>Anonim</strong> disembunyikan secara ketat oleh sistem dari siapa pun, termasuk MPH dan Super Admin.
</div>

<form method="GET" action="{{ route('admin.aspirasi') }}" class="card" style="margin-bottom:20px">
    <div class="grid-3" style="align-items:end">
        <div class="field">
            <label for="filter_kategori">Kategori</label>
            <select id="filter_kategori" name="kategori" class="select">
                <option value="">Semua Kategori</option>
                @foreach(['Akademik', 'Fasilitas', 'Kegiatan', 'Kepengurusan', 'Lainnya'] as $k)
                    <option value="{{ $k }}" {{ $kategori === $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="filter_status">Status</label>
            <select id="filter_status" name="status" class="select">
                <option value="">Semua Status</option>
                @foreach(['Baru', 'Diproses', 'Selesai'] as $s)
                    <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="{{ route('admin.aspirasi') }}" class="btn btn-outline btn-sm">Reset</a>
        </div>
    </div>
</form>

<div class="stack">
    @forelse($aspirasis as $asp)
        <div class="card">
            <div class="row-between" style="align-items:flex-start">
                <div class="stack" style="gap:6px">
                    <div class="row" style="gap:8px">
                        <span class="badge {{ $asp->kategoriBadgeClass() }}">{{ $asp->kategori }}</span>
                        <span class="muted" style="font-size:12.5px">{{ optional($asp->dibuat_pada)->format('d M Y, H:i') }}</span>
                    </div>
                    <h2 style="font-size:19px">{{ $asp->judul }}</h2>
                    <div class="muted" style="font-size:13px">
                        Pengirim: <strong>{{ $asp->namaPengirimAman() }}</strong>
                    </div>
                </div>
                <span class="badge {{ $asp->statusBadgeClass() }}">{{ $asp->status }}</span>
            </div>

            <p style="white-space:pre-line;font-size:14.5px;margin-top:4px">{{ $asp->isi }}</p>

            @if($asp->tanggapan->isNotEmpty())
                <div class="stack" style="gap:8px;border-top:1px solid var(--line);padding-top:12px">
                    <strong style="font-size:13px;color:var(--ink)">Riwayat Tanggapan MPH:</strong>
                    @foreach($asp->tanggapan as $t)
                        <div style="background:var(--accent-soft);padding:10px 14px;border-radius:12px;font-size:13.5px">
                            {{ $t->isi }}
                            <div class="muted" style="font-size:12px;margin-top:4px">{{ $t->akun?->nama ?? 'MPH' }} · {{ optional($t->dibuat_pada)->format('d M Y H:i') }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.aspirasi.tanggapi', $asp) }}" class="stack" style="border-top:1px solid var(--line);padding-top:12px;gap:8px">
                @csrf
                <textarea name="isi" class="textarea" style="min-height:70px" placeholder="Tulis tanggapan resmi MPH atas aspirasi ini..." required></textarea>
                <div class="row">
                    <select name="status" class="select" style="width:auto">
                        @foreach(['Baru', 'Diproses', 'Selesai'] as $st)
                            <option value="{{ $st }}" {{ $asp->status === $st ? 'selected' : '' }}>Status: {{ $st }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Kirim Tanggapan &amp; Simpan Status</button>
                </div>
            </form>
        </div>
    @empty
        <div class="card"><p class="muted">Tidak ada aspirasi yang sesuai filter.</p></div>
    @endforelse
</div>
@endsection
