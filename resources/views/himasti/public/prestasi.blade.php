@extends('himasti.layouts.public')
@section('title', 'Prestasi Mahasiswa S1 Informatika — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="badge-accent-pill">Prestasi Terverifikasi</span>
        <h1>Prestasi Mahasiswa S1 Informatika</h1>
        <p>Rekam jejak {{ $totalDisetujui }} prestasi mahasiswa S1 Informatika IT Del yang telah disetujui dan diverifikasi oleh BPH HIMASTI.</p>
    </div>
</section>

<section class="container" style="margin-top:26px">
    <div class="grid-4" style="margin-bottom:22px">
        <div class="kpi-card"><div class="kpi-label">Total Terverifikasi</div><div class="kpi-val">{{ $totalDisetujui }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Internasional</div><div class="kpi-val">{{ $ringkasanTingkat['Internasional'] ?? 0 }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Nasional</div><div class="kpi-val">{{ $ringkasanTingkat['Nasional'] ?? 0 }}</div></div>
        <div class="kpi-card"><div class="kpi-label">Regional &amp; Lokal</div><div class="kpi-val">{{ ($ringkasanTingkat['Regional/Provinsi'] ?? 0) + ($ringkasanTingkat['Lokal/Institusi'] ?? 0) }}</div></div>
    </div>

    <form method="GET" action="{{ route('prestasi') }}" class="card" style="margin-bottom:20px">
        <div class="grid-4" style="align-items:end">
            <div class="field">
                <label for="q">Cari Lomba / Mahasiswa</label>
                <input id="q" name="q" type="search" class="input" value="{{ $q }}" placeholder="Nama lomba, mahasiswa, capaian...">
            </div>
            <div class="field">
                <label for="tingkat">Tingkat</label>
                <select id="tingkat" name="tingkat" class="select">
                    <option value="">Semua Tingkat</option>
                    @foreach(['Internasional', 'Nasional', 'Regional/Provinsi', 'Lokal/Institusi'] as $t)
                        <option value="{{ $t }}" {{ $tingkat === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="tahun">Tahun</label>
                <select id="tahun" name="tahun" class="select">
                    <option value="">Semua Tahun</option>
                    @foreach($daftarTahun as $y)
                        <option value="{{ $y }}" {{ (string)$tahun === (string)$y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <button type="submit" class="btn btn-sm">Filter</button>
                <a href="{{ route('prestasi') }}" class="btn btn-outline btn-sm">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-wrap">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Nama Lomba / Kompetisi</th>
                    <th>Capaian</th>
                    <th>Tingkat</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prestasis as $pr)
                    <tr>
                        <td><strong style="color:var(--ink)">{{ $pr->namaPeraih() }}</strong></td>
                        <td>
                            <strong>{{ $pr->nama_lomba }}</strong>
                            @if($pr->penyelenggara)
                                <div class="muted" style="font-size:12.5px">{{ $pr->penyelenggara }}</div>
                            @endif
                        </td>
                        <td>{{ $pr->capaian ?: '-' }}</td>
                        <td>
                            <span class="badge {{ $pr->tingkat === 'Internasional' ? 'badge-dark' : ($pr->tingkat === 'Nasional' ? 'badge-ok' : 'badge-info') }}">
                                {{ $pr->tingkat }}
                            </span>
                        </td>
                        <td style="white-space:nowrap">{{ optional($pr->tanggal)->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;padding:28px" class="muted">Tidak ada prestasi sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $prestasis->links() }}</div>
</section>
@endsection
