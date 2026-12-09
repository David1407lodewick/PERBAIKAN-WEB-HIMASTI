@extends('himasti.layouts.admin')
@section('title', 'Verifikasi Prestasi — Panel Pengurus')
@section('page_title', 'Verifikasi Prestasi Mahasiswa')

@section('content')
<div class="card" style="margin-bottom:24px">
    <h2 style="font-size:20px">Menunggu Verifikasi BPH ({{ $pending->count() }})</h2>
    @forelse($pending as $pr)
        <div style="padding:16px;border:1px solid var(--line);border-radius:16px" class="stack">
            <div class="row-between">
                <div>
                    <span class="badge badge-warn">{{ $pr->tingkat }}</span>
                    <h3 style="font-size:18px;margin-top:6px">{{ $pr->nama_lomba }}</h3>
                    <div class="muted" style="font-size:13.5px">{{ $pr->namaPeraih() }} · {{ $pr->capaian }} · {{ optional($pr->tanggal)->format('d M Y') }}</div>
                </div>
                @if($pr->bukti)
                    <a href="{{ route('file.bukti_prestasi', $pr) }}" class="btn btn-outline btn-sm">Unduh Bukti Sertifikat</a>
                @endif
            </div>
            <div class="row" style="gap:10px;border-top:1px solid var(--line);padding-top:12px">
                <form method="POST" action="{{ route('admin.prestasi.verifikasi', $pr) }}">
                    @csrf
                    <input type="hidden" name="keputusan" value="Disetujui">
                    <button class="btn btn-sm">Setujui (Tampilkan di Publik)</button>
                </form>
                <form method="POST" action="{{ route('admin.prestasi.verifikasi', $pr) }}" class="row" style="flex:1;gap:8px">
                    @csrf
                    <input type="hidden" name="keputusan" value="Ditolak">
                    <input name="alasan_tolak" class="input" placeholder="Alasan penolakan prestasi..." style="flex:1;padding:8px 12px" required>
                    <button class="btn btn-danger btn-sm">Tolak</button>
                </form>
            </div>
        </div>
    @empty
        <p class="muted">Tidak ada pengajuan prestasi yang menunggu verifikasi.</p>
    @endforelse
</div>

<div class="card">
    <h2 style="font-size:20px">Arsip Prestasi Terverifikasi ({{ $semua->total() }})</h2>
    <div class="table-wrap">
        <table class="tbl">
            <thead><tr><th>Mahasiswa</th><th>Lomba &amp; Capaian</th><th>Tingkat</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($semua as $s)
                    <tr>
                        <td><strong>{{ $s->namaPeraih() }}</strong></td>
                        <td>{{ $s->nama_lomba }}<div class="muted" style="font-size:12px">{{ $s->capaian }}</div></td>
                        <td>{{ $s->tingkat }}</td>
                        <td><span class="badge {{ $s->status === 'Disetujui' ? 'badge-ok' : 'badge-danger' }}">{{ $s->status }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $semua->links() }}</div>
</div>
@endsection
