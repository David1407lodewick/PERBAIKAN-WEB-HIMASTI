@extends('himasti.layouts.admin')
@section('title', 'Keuangan HIMASTI — Panel Bendahara')
@section('page_title', 'Keuangan & Laporan Kas')

@section('content')
<div class="row-between" style="margin-bottom:20px">
    <div class="grid-3" style="flex:1">
        <div class="kpi-card"><div class="kpi-label">Total Pemasukan</div><div class="kpi-val" style="color:#135C33;font-size:22px">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Total Pengeluaran</div><div class="kpi-val" style="color:#B42318;font-size:22px">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Saldo Kas Saat Ini</div><div class="kpi-val" style="font-size:22px">Rp {{ number_format($saldo, 0, ',', '.') }}</div></div>
    </div>
</div>

<div class="row" style="margin-bottom:20px">
    <a href="{{ route('admin.keuangan.export') }}" class="btn btn-primary btn-sm">Unduh Laporan Excel (.xlsx)</a>
    <a href="{{ route('admin.keuangan.cetak') }}" target="_blank" class="btn btn-dark btn-sm">Cetak / Simpan Laporan PDF</a>
</div>

{{-- Grafik Bulanan Pemasukan vs Pengeluaran --}}
@php $maxVal = max(1, collect($bulanan)->flatMap(fn($b) => [$b['pemasukan'], $b['pengeluaran']])->max()); @endphp
<div class="card" style="margin-bottom:24px">
    <h2 style="font-size:19px">Grafik Bulanan Pemasukan &amp; Pengeluaran (6 Bulan Terakhir)</h2>
    <div class="grid-3" style="grid-template-columns:repeat(6,minmax(0,1fr));align-items:end;height:180px;gap:12px;padding-top:12px">
        @foreach($bulanan as $bl)
            <div style="display:flex;flex-direction:column;align-items:center;gap:6px;height:100%;justify-content:flex-end">
                <div style="display:flex;align-items:flex-end;gap:4px;height:130px">
                    <div title="Pemasukan: Rp {{ number_format($bl['pemasukan'],0,',','.') }}"
                         style="width:18px;border-radius:6px 6px 0 0;background:#135C33;height:{{ max(4, round(($bl['pemasukan']/$maxVal)*120)) }}px"></div>
                    <div title="Pengeluaran: Rp {{ number_format($bl['pengeluaran'],0,',','.') }}"
                         style="width:18px;border-radius:6px 6px 0 0;background:#B42318;height:{{ max(4, round(($bl['pengeluaran']/$maxVal)*120)) }}px"></div>
                </div>
                <span style="font-size:12px;font-weight:700;color:var(--ink)">{{ $bl['label'] }}</span>
            </div>
        @endforeach
    </div>
    <div class="row" style="font-size:12.5px">
        <span><strong style="color:#135C33">■</strong> Pemasukan</span>
        <span><strong style="color:#B42318">■</strong> Pengeluaran</span>
    </div>
</div>

<div class="split">
    <div class="card">
        <h2 style="font-size:19px">Catat Transaksi Baru</h2>
        <form method="POST" action="{{ route('admin.keuangan.store') }}" enctype="multipart/form-data" class="stack">
            @csrf
            <div class="grid-2">
                <div class="field"><label>Tanggal</label><input name="tanggal" type="date" class="input" value="{{ date('Y-m-d') }}" required></div>
                <div class="field"><label>Jenis</label><select name="jenis" class="select"><option value="Pemasukan">Pemasukan</option><option value="Pengeluaran">Pengeluaran</option></select></div>
            </div>
            <div class="grid-2">
                <div class="field"><label>Kategori</label><input name="kategori" class="input" placeholder="Iuran / Sponsorship / Kegiatan" required></div>
                <div class="field"><label>Nominal (Rp)</label><input name="nominal" type="number" min="100" class="input" required></div>
            </div>
            <div class="field"><label>Keterangan</label><textarea name="keterangan" class="textarea" style="min-height:70px"></textarea></div>
            <div class="field"><label>Bukti Transaksi (JPG, PNG, PDF · Maks 2 MB)</label><input name="bukti" type="file" class="input" accept=".jpg,.jpeg,.png,.pdf"></div>
            <button type="submit" class="btn">Simpan Transaksi</button>
        </form>
    </div>

    <div class="card">
        <h2 style="font-size:19px">Riwayat Transaksi ({{ $transaksis->count() }})</h2>
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Tanggal &amp; Kategori</th><th>Nominal</th><th>Bukti / Aksi</th></tr></thead>
                <tbody>
                    @foreach($transaksis as $tr)
                        <tr>
                            <td>
                                <div class="muted" style="font-size:12px">{{ $tr->tanggal->format('d M Y') }}</div>
                                <strong>{{ $tr->kategori }}</strong>
                                <div class="muted" style="font-size:12.5px">{{ $tr->keterangan }}</div>
                            </td>
                            <td style="white-space:nowrap;font-weight:800;color:{{ $tr->jenis === 'Pemasukan' ? '#135C33' : '#B42318' }}">
                                {{ $tr->jenis === 'Pemasukan' ? '+' : '-' }} Rp {{ number_format($tr->nominal, 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="row" style="gap:6px">
                                    @if($tr->bukti)<a href="{{ route('file.keuangan', $tr) }}" class="btn btn-outline btn-sm">Bukti</a>@endif
                                    <form method="POST" action="{{ route('admin.keuangan.delete', $tr) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
