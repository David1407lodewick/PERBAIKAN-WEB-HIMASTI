@extends('himasti.layouts.member')
@section('title', 'Aspirasi — Portal Anggota')
@section('page_title', 'Aspirasi Anggota ke MPH')

@section('content')
<div class="split">
    <div class="card">
        <span class="eyebrow">Formulir Aspirasi</span>
        <h2 style="font-size:21px">Kirim Aspirasi Baru</h2>
        <p class="muted" style="font-size:13.5px">Aspirasi Anda akan ditindaklanjuti oleh Majelis Permusyawaratan Himpunan (MPH). Jika memilih <strong>Anonim</strong>, identitas Anda disembunyikan dari siapa pun termasuk MPH dan Super Admin.</p>

        <form method="POST" action="{{ route('portal.aspirasi.kirim') }}" class="stack">
            @csrf
            <div class="field">
                <label for="kategori">Kategori Aspirasi</label>
                <select id="kategori" name="kategori" class="select" required>
                    @foreach(['Akademik', 'Fasilitas', 'Kegiatan', 'Kepengurusan', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}">{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="judul">Judul Aspirasi</label>
                <input id="judul" name="judul" type="text" class="input" value="{{ old('judul') }}" placeholder="Ringkasan aspirasi Anda" required>
            </div>
            <div class="field">
                <label for="isi">Isi Aspirasi</label>
                <textarea id="isi" name="isi" class="textarea" placeholder="Jelaskan masukan, keluhan, atau saran Anda secara jelas..." required>{{ old('isi') }}</textarea>
            </div>
            <label style="display:flex;align-items:center;gap:10px;font-weight:700;color:var(--ink);cursor:pointer">
                <input type="checkbox" name="anonim" value="1" style="width:18px;height:18px">
                Kirim sebagai Anonim (Identitas disembunyikan)
            </label>
            <button type="submit" class="btn">Kirim Aspirasi ke MPH</button>
        </form>
    </div>

    <div class="stack">
        <h2 style="font-size:21px">Riwayat &amp; Tanggapan MPH</h2>
        @forelse($aspirasis as $asp)
            <div class="card">
                <div class="row-between">
                    <span class="mono muted" style="font-size:12.5px">{{ $asp->nomor }} · {{ $asp->kategori }}</span>
                    <div class="row" style="gap:6px">
                        @if($asp->anonim)
                            <span class="badge badge-dark">Anonim</span>
                        @endif
                        <span class="badge {{ $asp->status === 'Selesai' ? 'badge-ok' : ($asp->status === 'Diproses' ? 'badge-warn' : 'badge-info') }}">{{ $asp->status }}</span>
                    </div>
                </div>
                <h3 style="font-size:18px">{{ $asp->judul }}</h3>
                <p style="font-size:14px;white-space:pre-line">{{ $asp->isi }}</p>

                @if($asp->tanggapan->isNotEmpty())
                    <div style="border-top:1px solid var(--line);padding-top:10px;margin-top:6px" class="stack">
                        <strong style="font-size:13px;color:var(--ink)">Tanggapan MPH:</strong>
                        @foreach($asp->tanggapan as $tg)
                            <div style="background:var(--accent-soft);padding:12px;border-radius:12px;font-size:13.5px">
                                <div>{{ $tg->isi }}</div>
                                <div class="muted" style="font-size:12px;margin-top:4px">
                                    {{ $tg->akun?->nama ?? 'MPH HIMASTI' }} · {{ optional($tg->dibuat_pada)->format('d M Y H:i') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="card"><p class="muted">Belum ada aspirasi yang Anda kirimkan.</p></div>
        @endforelse
    </div>
</div>
@endsection
