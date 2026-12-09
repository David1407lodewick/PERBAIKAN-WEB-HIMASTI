@extends('himasti.layouts.public')
@section('title', 'Pemira HIMASTI — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <h1>PEMIRA HIMASTI IT Del</h1>
        <p>Informasi resmi jadwal Pemilihan Raya, profil kandidat beserta visi &amp; misi, serta pengumuman hasil perolehan suara setelah periode Pemira berakhir.</p>
    </div>
</section>

<section class="container" style="margin-top:28px">
    <div class="alert alert-info">
        <strong>Catatan Resmi:</strong> Website HIMASTI menampilkan jadwal, kandidat, dan hasil resmi setelah diumumkan oleh Panitia Pemira. Pemungutan suara (voting) dilaksanakan di luar website sesuai mekanisme Panitia Pemira.
    </div>

    @forelse($pemiraList as $pm)
        <div class="card" style="margin-bottom:26px">
            <div class="row-between">
                <div>
                    <span class="eyebrow">Periode Pemilihan Raya</span>
                    <h2 style="font-size:24px">{{ $pm->nama }}</h2>
                    <p class="muted" style="font-size:14px">
                        Jadwal: <strong>{{ $pm->tanggal_mulai->format('d M Y') }}</strong> s.d. <strong>{{ $pm->tanggal_selesai->format('d M Y') }}</strong>
                    </p>
                </div>
                <span class="badge {{ $pm->hasil_diumumkan ? 'badge-ok' : 'badge-warn' }}">
                    {{ $pm->hasil_diumumkan ? 'Hasil Resmi Diumumkan' : 'Tahap Sosialisasi / Pemungutan Suara' }}
                </span>
            </div>

            @php $totalSuara = max(1, $pm->kandidat->sum('perolehan_suara')); @endphp
            <div class="grid-2" style="margin-top:12px">
                @foreach($pm->kandidat as $k)
                    <div style="border:1px solid var(--line);border-radius:16px;padding:20px;background:#FAFBFD" class="stack">
                        <div class="row-between">
                            <span class="badge badge-dark">Nomor Urut {{ $k->nomor_urut }}</span>
                            @if($pm->hasil_diumumkan)
                                <span class="badge badge-ok">{{ $k->perolehan_suara }} Suara ({{ round(($k->perolehan_suara / $totalSuara) * 100, 1) }}%)</span>
                            @endif
                        </div>
                        <h3 style="font-size:20px">{{ $k->nama }}</h3>
                        <div>
                            <strong style="color:var(--ink);font-size:13.5px">Visi:</strong>
                            <p style="font-size:14px">{{ $k->visi }}</p>
                        </div>
                        <div>
                            <strong style="color:var(--ink);font-size:13.5px">Misi:</strong>
                            <p style="font-size:14px;white-space:pre-line">{{ $k->misi }}</p>
                        </div>
                        @if($pm->hasil_diumumkan)
                            <div style="background:var(--line);height:10px;border-radius:999px;overflow:hidden;margin-top:4px">
                                <div style="width:{{ round(($k->perolehan_suara / $totalSuara) * 100, 1) }}%;height:100%;background:var(--accent)"></div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="card"><p class="muted">Belum ada jadwal Pemira yang dipublikasikan.</p></div>
    @endforelse
</section>
@endsection
