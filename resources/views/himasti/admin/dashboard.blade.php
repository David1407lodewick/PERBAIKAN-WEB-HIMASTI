@extends('himasti.layouts.admin')
@section('title', 'Dashboard Pengurus — Panel HIMASTI')
@section('page_title', 'Dashboard Pengurus')

@section('content')
<div class="grid-4" style="margin-bottom:24px">
    @if($akun->bolehAkses('proker'))
        <a href="{{ route('admin.proker') }}" class="kpi-card card-link">
            <div class="kpi-label">LPJ Perlu Tindakan</div>
            <div class="kpi-val" style="color:{{ $summary['lpj_terlambat'] > 0 ? '#B42318' : 'var(--ink)' }}">{{ $summary['lpj_terlambat'] }}</div>
        </a>
    @endif
    @if($akun->bolehAkses('verifikasi_bayar'))
        <a href="{{ route('admin.verifikasi_bayar') }}" class="kpi-card card-link">
            <div class="kpi-label">Bukti Bayar Menunggu</div>
            <div class="kpi-val">{{ $summary['bayar_pending'] }}</div>
        </a>
    @endif
    @if($akun->bolehAkses('keuangan'))
        <a href="{{ route('admin.keuangan') }}" class="kpi-card card-link">
            <div class="kpi-label">Saldo Kas HIMASTI</div>
            <div class="kpi-val" style="font-size:22px">Rp {{ number_format($summary['saldo'], 0, ',', '.') }}</div>
        </a>
    @endif
    @if($akun->bolehAkses('akademik'))
        <a href="{{ route('admin.akademik') }}" class="kpi-card card-link">
            <div class="kpi-label">Bank Soal / Tutor Pending</div>
            <div class="kpi-val">{{ $summary['bank_soal_pending'] + $summary['tutor_pending'] }}</div>
        </a>
    @endif
    @if($akun->bolehAkses('prestasi'))
        <a href="{{ route('admin.prestasi') }}" class="kpi-card card-link">
            <div class="kpi-label">Prestasi Menunggu BPH</div>
            <div class="kpi-val">{{ $summary['prestasi_pending'] }}</div>
        </a>
    @endif
    @if($akun->bolehAkses('aspirasi'))
        <a href="{{ route('admin.aspirasi') }}" class="kpi-card card-link">
            <div class="kpi-label">Aspirasi Aktif</div>
            <div class="kpi-val">{{ $summary['aspirasi_baru'] }}</div>
        </a>
    @endif
    @if($akun->bolehAkses('kerja_sama'))
        <a href="{{ route('admin.kerja_sama') }}" class="kpi-card card-link">
            <div class="kpi-label">Kerja Sama Baru</div>
            <div class="kpi-val">{{ $summary['kerja_sama_baru'] }}</div>
        </a>
    @endif
    @if($akun->bolehAkses('oprec'))
        <a href="{{ route('admin.oprec') }}" class="kpi-card card-link">
            <div class="kpi-label">Pendaftar Oprec Diproses</div>
            <div class="kpi-val">{{ $summary['oprec_pending'] }}</div>
        </a>
    @endif
</div>

{{-- Komponen Alert Peringatan LPJ Belum Diunggah (>14 hari setelah selesai) --}}
@if($lpjPerluTindakan->isNotEmpty() && $akun->bolehAkses('proker'))
    <section class="lpj-alert" role="alert" aria-label="Peringatan LPJ Belum Diunggah">
        <div class="lpj-alert-header">
            <div class="lpj-alert-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div>
                <h2 style="font-size:18px;color:#92400E">Peringatan: LPJ Belum Diunggah</h2>
                <p style="font-size:13.5px;color:#92400E;margin-top:2px">
                    Terdapat {{ $lpjPerluTindakan->count() }} kegiatan yang telah melewati batas 14 hari sejak selesai namun belum melengkapi dokumen LPJ.
                </p>
            </div>
        </div>

        <div class="lpj-alert-list">
            @foreach($lpjPerluTindakan as $lp)
                <div class="lpj-alert-item">
                    <div>
                        <strong style="color:var(--ink);font-size:15px">{{ $lp->nama }}</strong>
                        <div class="muted" style="font-size:13px;margin-top:2px">
                            {{ $lp->divisi?->nama ?? 'Divisi HIMASTI' }} &middot; Selesai {{ $lp->tanggal_selesai->format('d M Y') }}
                            &middot; <span class="badge badge-danger" style="font-size:11.5px">Terlambat {{ $lp->hariTerlambatLpj() }} hari</span>
                        </div>
                    </div>
                    <a href="{{ route('admin.proker') }}#proker-{{ $lp->id }}" class="btn btn-primary btn-sm">Unggah LPJ</a>
                </div>
            @endforeach
        </div>
    </section>
@endif

<div class="split">
    <div class="card">
        <span class="eyebrow">Cakupan Wewenang Anda</span>
        <h2 style="font-size:20px">Peran: {{ $akun->peran }}</h2>
        <p class="muted" style="font-size:14px">
            @if($akun->peran === 'Super Admin')
                Akses penuh ke seluruh modul manajemen, termasuk pengelolaan akun Super Admin, Pengaturan Kontak &amp; Media Sosial, Open Recruitment, dan audit Log Aktivitas.
            @elseif($akun->peran === 'BPH')
                Mengelola Profil &amp; Kepengurusan, Program Kerja &amp; Tinjauan Proposal/LPJ, Event, Berita/Galeri, Merchandise, Akademik, Verifikasi Prestasi, Kerja Sama, Akun Pengurus, Pengaturan Kontak &amp; Media Sosial, Pengaturan Situs, dan Log Aktivitas.
            @elseif($akun->peran === 'Bendahara')
                Memiliki akses manajemen kegiatan ditambah wewenang khusus pencatatan Keuangan, unduh laporan, dan Verifikasi Pembayaran Event.
            @elseif($akun->peran === 'Ketua Divisi')
                Mengelola Program Kerja (termasuk unggah Proposal/LPJ), Event &amp; Pendaftar, serta Berita &amp; Galeri khusus untuk <strong>{{ $akun->divisi?->nama }}</strong>.
                @if($akun->adalahKetuaDivisiPendidikan)
                    Karena divisi Anda berstatus <strong>Pengelola Akademik</strong>, Anda juga mengelola Bank Soal, Tutor Sebaya, dan Kalender Akademik.
                @endif
            @elseif($akun->peran === 'Panitia Pemira')
                Mengelola Pemilihan Raya (jadwal, kandidat, perolehan suara, dan pengumuman hasil) serta berperan sebagai <strong>Pengelola &amp; Pewawancara Open Recruitment</strong> (periode pendaftaran, wawancara, dan hasil seleksi).
            @elseif($akun->peran === 'MPH')
                Melihat daftar aspirasi anggota (dengan proteksi identitas anonim), memberikan tanggapan resmi, dan memperbarui status tindak lanjut.
            @endif
        </p>
    </div>

    @if($akun->bolehAkses('log_aktivitas'))
        <div class="card">
            <div class="row-between">
                <h2 style="font-size:20px">Log Aktivitas Terbaru</h2>
                <a href="{{ route('admin.log_aktivitas') }}" style="font-size:13.5px;font-weight:700">Lihat Semua &rarr;</a>
            </div>
            @forelse($logTerbaru as $lg)
                <div style="padding:8px 0;border-bottom:1px solid var(--line);font-size:13.5px">
                    <strong style="color:var(--ink)">{{ $lg->aktivitas }}</strong>
                    <div class="muted" style="font-size:12.5px">{{ $lg->akun?->nama ?? 'Sistem' }} · {{ $lg->modul }} · {{ optional($lg->waktu)->format('d M Y H:i') }}</div>
                </div>
            @empty
                <p class="muted">Belum ada catatan aktivitas.</p>
            @endforelse
        </div>
    @endif
</div>
@endsection
