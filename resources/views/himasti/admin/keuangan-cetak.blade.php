<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan HIMASTI IT Del</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body style="background:#fff;padding:32px">
<div class="container" style="max-width:960px">
    <div class="row-between" style="border-bottom:2px solid var(--ink);padding-bottom:16px;margin-bottom:24px">
        <div>
            <h1 style="font-size:24px">LAPORAN KEUANGAN HIMASTI IT DEL</h1>
            <p class="muted">Dicetak oleh: {{ $akun->nama }} ({{ $akun->peran }}) · {{ date('d M Y H:i') }} WIB</p>
        </div>
        <button onclick="window.print()" class="btn btn-sm no-print">Cetak / Simpan PDF</button>
    </div>

    <div class="grid-3" style="margin-bottom:24px">
        <div class="kpi-card"><div class="kpi-label">Total Pemasukan</div><div class="kpi-val" style="font-size:20px;color:#135C33">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Total Pengeluaran</div><div class="kpi-val" style="font-size:20px;color:#B42318">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Saldo Akhir</div><div class="kpi-val" style="font-size:20px">Rp {{ number_format($saldo, 0, ',', '.') }}</div></div>
    </div>

    <table class="tbl" style="border:1px solid var(--line)">
        <thead><tr><th>No</th><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th></tr></thead>
        <tbody>
            @foreach($transaksis as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="white-space:nowrap">{{ $t->tanggal->format('d M Y') }}</td>
                    <td>{{ $t->jenis }}</td>
                    <td>{{ $t->kategori }}</td>
                    <td>{{ $t->keterangan ?: '-' }}</td>
                    <td style="white-space:nowrap;font-weight:700">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
