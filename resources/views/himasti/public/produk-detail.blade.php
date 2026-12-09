@extends('himasti.layouts.public')
@section('title', $produk->nama . ' — HIMASTI Store')

@section('content')
<section class="page-banner">
    <div class="container">
        <a href="{{ route('store') }}" style="color:#CFE0F5;text-decoration:none;font-weight:700">&larr; Kembali ke HIMASTI Store</a>
        <h1>{{ $produk->nama }}</h1>
        <p>Katalog resmi HIMASTI Store IT Del · Pemesanan langsung melalui WhatsApp Penjual.</p>
    </div>
</section>

<section class="container" style="margin-top:28px;max-width:1020px">
    <div class="card">
        <div class="split" style="align-items:center">
            <div>
                @if($produk->foto)
                    <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama }}" style="border-radius:16px;width:100%;max-height:360px;object-fit:cover">
                @else
                    <div style="height:280px;border-radius:16px;background:linear-gradient(135deg,#0F1B4C,#2F5B96);display:flex;align-items:center;justify-content:center;color:#FFFFFF;font-family:var(--display);font-size:24px;font-weight:900">
                        HIMASTI STORE
                    </div>
                @endif
            </div>
            <div class="stack">
                <span class="badge {{ $produk->status === 'Tersedia' ? 'badge-ok' : 'badge-danger' }}" style="width:fit-content">{{ $produk->status }}</span>
                <h2 style="font-size:26px">{{ $produk->nama }}</h2>
                <div style="font-family:var(--display);font-size:30px;font-weight:900;color:var(--accent)">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>
                <div><strong>Varian / Ukuran:</strong> {{ $produk->varian ?: '-' }}</div>
                <p style="white-space:pre-line">{{ $produk->deskripsi }}</p>
                <div class="alert alert-info" style="margin-bottom:0">
                    Sesuai kebijakan HIMASTI Store, transaksi pemesanan dan pembayaran dilakukan secara langsung melalui kontak WhatsApp penjual resmi (tidak tersedia keranjang atau checkout otomatis).
                </div>
                @if($produk->status === 'Tersedia')
                    <a href="{{ $produk->tautanWhatsApp($site->no_whatsapp_store) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                        Hubungi Penjual (WhatsApp)
                    </a>
                @else
                    <button type="button" class="btn btn-primary" disabled style="opacity:.55;cursor:not-allowed">Produk Sedang Habis</button>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
