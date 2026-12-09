@extends('himasti.layouts.public')
@section('title', 'HIMASTI Store Merchandise — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="badge-accent-pill">Katalog Merchandise</span>
        <h1>HIMASTI Store Merchandise</h1>
        <p>Katalog resmi atribut &amp; merchandise HIMASTI IT Del. Pemesanan dilakukan langsung melalui tombol <strong>Hubungi Penjual (WhatsApp)</strong>.</p>
    </div>
</section>

<section class="container" style="margin-top:26px">
    <div class="row-between" style="margin-bottom:20px">
        <div class="chips">
            <a href="{{ route('store') }}" class="tab-link {{ !$status ? 'active' : '' }}">Semua Produk</a>
            <a href="{{ route('store', ['status' => 'Tersedia']) }}" class="tab-link {{ $status === 'Tersedia' ? 'active' : '' }}">Tersedia</a>
            <a href="{{ route('store', ['status' => 'Habis']) }}" class="tab-link {{ $status === 'Habis' ? 'active' : '' }}">Habis</a>
        </div>
        @if(!empty($site->no_whatsapp_store))
            <span class="badge badge-info">Kontak Penjual WA: {{ $site->no_whatsapp_store }}</span>
        @endif
    </div>

    <div class="grid-3">
        @forelse($produks as $pr)
            <article class="card">
                @if($pr->foto)
                    <img src="{{ asset($pr->foto) }}" alt="{{ $pr->nama }}" style="border-radius:12px;height:185px;object-fit:cover;width:100%">
                @else
                    <div style="height:160px;border-radius:12px;background:linear-gradient(135deg,#EAF1FB,#CFE0F5);display:flex;align-items:center;justify-content:center;color:var(--ink);font-family:var(--display);font-weight:900">
                        HIMASTI MERCH
                    </div>
                @endif
                <div class="row-between">
                    <span class="badge {{ $pr->status === 'Tersedia' ? 'badge-ok' : 'badge-danger' }}">{{ $pr->status }}</span>
                    <strong style="color:var(--ink);font-size:18px">Rp {{ number_format($pr->harga, 0, ',', '.') }}</strong>
                </div>
                <h2 style="font-size:19px">{{ $pr->nama }}</h2>
                <p class="muted" style="font-size:13.5px">{{ \Illuminate\Support\Str::limit($pr->deskripsi, 110) }}</p>
                <div style="font-size:13px;color:var(--muted)"><strong>Varian:</strong> {{ $pr->varian ?: '-' }}</div>
                <div class="row" style="margin-top:auto;padding-top:10px">
                    <a href="{{ route('store.detail', $pr) }}" class="btn btn-outline btn-sm" style="flex:1">Detail</a>
                    @if($pr->status === 'Tersedia')
                        <a href="{{ $pr->tautanWhatsApp($site->no_whatsapp_store) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" style="flex:1.4">
                            Hubungi Penjual (WA)
                        </a>
                    @else
                        <button type="button" class="btn btn-primary btn-sm" style="flex:1.4;opacity:.5;cursor:not-allowed" disabled>Stok Habis</button>
                    @endif
                </div>
            </article>
        @empty
            <div class="card"><p class="muted">Belum ada produk pada katalog HIMASTI Store.</p></div>
        @endforelse
    </div>
</section>
@endsection
