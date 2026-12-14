<?php

use App\Http\Controllers\Himasti\AdminPanelController;
use App\Http\Controllers\Himasti\AuthController;
use App\Http\Controllers\Himasti\FileDownloadController;
use App\Http\Controllers\Himasti\MemberPortalController;
use App\Http\Controllers\Himasti\PublicController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// AREA PUBLIK (React + Inertia.js)
// =========================================================================
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [PublicController::class, 'tentang'])->name('tentang');
Route::get('/anggota', [PublicController::class, 'anggotaAlumni'])->name('anggota.public');
Route::get('/divisi', [PublicController::class, 'divisiBph'])->name('divisi.index');
Route::get('/divisi/bph', [PublicController::class, 'divisiBph'])->name('divisi.bph');
Route::get('/divisi/{divisi}', [PublicController::class, 'divisiDetail'])->name('divisi.detail');
Route::get('/proker', [PublicController::class, 'proker'])->name('proker');
Route::get('/proker/{proker}', [PublicController::class, 'prokerDetail'])->name('proker.detail');

Route::get('/event', [PublicController::class, 'event'])->name('event');
Route::get('/event/cek-status', [PublicController::class, 'cekStatusEvent'])->name('event.cek_status');
Route::get('/event/{event}', [PublicController::class, 'eventDetail'])->name('event.detail');
Route::post('/event/{event}/daftar', [PublicController::class, 'daftarEvent'])->name('event.daftar');
Route::post('/pendaftaran-event/{pendaftaran}/bukti-bayar', [PublicController::class, 'unggahBuktiBayar'])->name('event.bukti_bayar');

Route::get('/berita', [PublicController::class, 'berita'])->name('berita');
Route::get('/berita/{berita}', [PublicController::class, 'beritaDetail'])->name('berita.detail');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');
Route::get('/galeri/{album}', [PublicController::class, 'galeriDetail'])->name('galeri.detail');

Route::get('/store', [PublicController::class, 'store'])->name('store');
Route::get('/store/{produk}', [PublicController::class, 'produkDetail'])->name('store.detail');

Route::get('/prestasi', [PublicController::class, 'prestasi'])->name('prestasi');
Route::get('/prestasi/{prestasi}', [PublicController::class, 'prestasiDetail'])->name('prestasi.detail');
Route::get('/prestasi/{prestasi}/gambar', [FileDownloadController::class, 'gambarPrestasiPublik'])->name('prestasi.gambar');
Route::get('/pemira', [PublicController::class, 'pemira'])->name('pemira');
Route::get('/kalender', [PublicController::class, 'kalender'])->name('kalender');
Route::get('/keuangan', [PublicController::class, 'keuangan'])->name('keuangan.public');
Route::get('/oprec', [PublicController::class, 'oprec'])->name('oprec.public');
Route::get('/aspirasi', [PublicController::class, 'aspirasi'])->name('aspirasi.public');
Route::get('/akademik', [PublicController::class, 'akademik'])->name('akademik.public');
Route::get('/akademik/study-club/{slug}', [PublicController::class, 'studyClubDetail'])->name('akademik.study_club');
Route::get('/akademik/beasiswa-magang', [PublicController::class, 'beasiswaMagang'])->name('akademik.beasiswa');

Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');
Route::get('/kerja-sama', [PublicController::class, 'kerjaSama'])->name('kerja_sama');
Route::get('/kerja-sama/{kategori}', [PublicController::class, 'kolaborasiDetail'])
    ->whereIn('kategori', ['sponsorship', 'media-partner', 'studi-banding'])
    ->name('kerja_sama.detail');
Route::post('/kerja-sama', [PublicController::class, 'kirimKerjaSama'])->name('kerja_sama.kirim');

// Layanan Media Publik Terpusat (gambar berita, poster, galeri, produk, banner, divisi, proker, logo, profil)
Route::get('/media/{path}', [FileDownloadController::class, 'publicMedia'])
    ->where('path', '.*')
    ->name('media.public');

// =========================================================================
// AUTENTIKASI & SYSTEM STATES
// =========================================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/anggota', [AuthController::class, 'loginAnggota'])->name('login.anggota');
Route::post('/login/pengurus', [AuthController::class, 'loginPengurus'])->name('login.pengurus');
Route::get('/auth/openid/redirect', [AuthController::class, 'redirectOpenId'])->name('auth.openid.redirect');
Route::get('/auth/openid/callback', [AuthController::class, 'callbackOpenId'])->name('auth.openid.callback');
Route::get('/sso/callback', [AuthController::class, 'callbackOpenId'])->name('sso.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/login-gagal', [AuthController::class, 'showLoginGagal'])->name('auth.login_gagal');
Route::get('/login-dikunci', [AuthController::class, 'showLoginDikunci'])->name('auth.login_dikunci');
Route::get('/session-expired', [AuthController::class, 'showSessionExpired'])->name('auth.session_expired');
Route::get('/akses-ditolak', [AuthController::class, 'showForbidden'])->name('auth.forbidden');

// =========================================================================
// UNDUH BERKAS PRIVAT TEROTENTIKASI
// =========================================================================
Route::get('/file/bank-soal/{bankSoal}', [FileDownloadController::class, 'bankSoal'])->name('file.bank_soal');
Route::get('/file/proker/{proker}/{jenis}', [FileDownloadController::class, 'proker'])
    ->whereIn('jenis', ['proposal', 'lpj'])->name('file.proker');
Route::get('/file/bukti-bayar/{pendaftaran}', [FileDownloadController::class, 'buktiBayar'])->name('file.bukti_bayar');
Route::get('/file/keuangan/{transaksi}', [FileDownloadController::class, 'buktiKeuangan'])->name('file.keuangan');
Route::get('/file/prestasi/{prestasi}', [FileDownloadController::class, 'buktiPrestasi'])->name('file.bukti_prestasi');

// =========================================================================
// PORTAL ANGGOTA (Hanya Anggota S1 Informatika berstatus Aktif)
// =========================================================================
Route::prefix('portal')->name('portal.')->middleware('anggota.auth')->group(function () {
    Route::get('/dashboard', [MemberPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [MemberPortalController::class, 'profil'])->name('profil');
    Route::post('/profil', [MemberPortalController::class, 'updateProfil'])->name('profil.update');

    Route::get('/event-saya', [MemberPortalController::class, 'eventSaya'])->name('event_saya');

    Route::get('/aspirasi', [MemberPortalController::class, 'aspirasi'])->name('aspirasi');
    Route::post('/aspirasi', [MemberPortalController::class, 'kirimAspirasi'])->name('aspirasi.kirim');

    Route::get('/oprec', [MemberPortalController::class, 'oprec'])->name('oprec');
    Route::post('/oprec', [MemberPortalController::class, 'daftarOprec'])->name('oprec.daftar');

    Route::get('/akademik', [MemberPortalController::class, 'akademik'])->name('akademik');
    Route::post('/akademik/bank-soal', [MemberPortalController::class, 'unggahBankSoal'])->name('akademik.bank_soal');
    Route::post('/akademik/tutor', [MemberPortalController::class, 'ajukanTutor'])->name('akademik.tutor');

    Route::get('/prestasi', [MemberPortalController::class, 'prestasi'])->name('prestasi');
    Route::post('/prestasi', [MemberPortalController::class, 'tambahPrestasi'])->name('prestasi.tambah');
});

// =========================================================================
// PANEL PENGURUS (RBAC Server-Side)
// =========================================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminPanelController::class, 'dashboard'])
        ->middleware('pengurus.access:dashboard')->name('dashboard');

    Route::middleware('pengurus.access:profil_kepengurusan')->group(function () {
        Route::get('/profil-kepengurusan', [AdminPanelController::class, 'profilKepengurusan'])->name('profil_kepengurusan');
        Route::post('/profil-organisasi', [AdminPanelController::class, 'updateProfilOrganisasi'])->name('profil_organisasi.update');
        Route::post('/periode', [AdminPanelController::class, 'storePeriode'])->name('periode.store');
        Route::post('/periode/{periode}/aktifkan', [AdminPanelController::class, 'aktifkanPeriode'])->name('periode.aktifkan');
        Route::post('/divisi', [AdminPanelController::class, 'storeDivisi'])->name('divisi.store');
        Route::post('/divisi/{divisi}/foto', [AdminPanelController::class, 'updateDivisiFoto'])->name('divisi.foto');
        Route::delete('/divisi/{divisi}', [AdminPanelController::class, 'deleteDivisi'])->name('divisi.delete');
        Route::post('/pengurus', [AdminPanelController::class, 'storePengurus'])->name('pengurus.store');
        Route::post('/pengurus/{pengurus}/foto', [AdminPanelController::class, 'updatePengurusFoto'])->name('pengurus.foto');
        Route::delete('/pengurus/{pengurus}', [AdminPanelController::class, 'deletePengurus'])->name('pengurus.delete');
        Route::post('/banner', [AdminPanelController::class, 'storeBanner'])->name('banner.store');
        Route::post('/banner/{banner}/foto', [AdminPanelController::class, 'updateBannerFoto'])->name('banner.foto');
        Route::delete('/banner/{banner}', [AdminPanelController::class, 'deleteBanner'])->name('banner.delete');
    });

    // Data & Status Anggota (Aktif, Tidak Aktif, Alumni + Bulk Update + Sync SDI)
    Route::middleware('pengurus.access:anggota')->group(function () {
        Route::get('/anggota', [AdminPanelController::class, 'anggota'])->name('anggota');
        Route::get('/anggota/connect-sdi', [AdminPanelController::class, 'connectSdiAnggota'])->name('anggota.connect_sdi');
        Route::post('/anggota/sync-sdi', [AdminPanelController::class, 'syncAnggotaSdi'])->name('anggota.sync_sdi');
        Route::post('/anggota', [AdminPanelController::class, 'storeAnggota'])->name('anggota.store');
        Route::post('/anggota/bulk-status', [AdminPanelController::class, 'bulkStatusAnggota'])->name('anggota.bulk_status');
        Route::post('/anggota/{anggota}', [AdminPanelController::class, 'updateAnggota'])->name('anggota.update');
    });

    Route::middleware('pengurus.access:proker')->group(function () {
        Route::get('/proker', [AdminPanelController::class, 'proker'])->name('proker');
        Route::post('/proker', [AdminPanelController::class, 'storeProker'])->name('proker.store');
        Route::post('/proker/{proker}/foto', [AdminPanelController::class, 'updateProkerFoto'])->name('proker.foto');
        Route::post('/proker/{proker}/status', [AdminPanelController::class, 'updateProkerStatus'])->name('proker.status');
        Route::post('/proker/{proker}/dokumen', [AdminPanelController::class, 'uploadProkerDokumen'])->name('proker.dokumen');
        Route::post('/proker/{proker}/tinjau', [AdminPanelController::class, 'tinjauProker'])->name('proker.tinjau');
        Route::delete('/proker/{proker}', [AdminPanelController::class, 'deleteProker'])->name('proker.delete');
    });

    Route::middleware('pengurus.access:event')->group(function () {
        Route::get('/event', [AdminPanelController::class, 'event'])->name('event');
        Route::post('/event', [AdminPanelController::class, 'storeEvent'])->name('event.store');
        Route::post('/event/{event}/poster', [AdminPanelController::class, 'updateEventPoster'])->name('event.poster');
        Route::post('/event/{event}/toggle', [AdminPanelController::class, 'toggleEventPendaftaran'])->name('event.toggle');
        Route::post('/pendaftaran/{pendaftaran}/batal', [AdminPanelController::class, 'batalkanPendaftaran'])->name('event.pendaftar.batal');
        Route::get('/event/{event}/export-excel', [AdminPanelController::class, 'exportPendaftarExcel'])->name('event.export');
    });

    Route::middleware('pengurus.access:verifikasi_bayar')->group(function () {
        Route::get('/verifikasi-bayar', [AdminPanelController::class, 'verifikasiBayar'])->name('verifikasi_bayar');
        Route::post('/verifikasi-bayar/{pendaftaran}', [AdminPanelController::class, 'aksiVerifikasiBayar'])->name('verifikasi_bayar.aksi');
    });

    Route::middleware('pengurus.access:berita_galeri')->group(function () {
        Route::get('/berita-galeri', [AdminPanelController::class, 'beritaGaleri'])->name('berita_galeri');
        Route::post('/berita', [AdminPanelController::class, 'storeBerita'])->name('berita.store');
        Route::post('/berita/{berita}/foto', [AdminPanelController::class, 'updateBeritaFoto'])->name('berita.foto');
        Route::delete('/berita/{berita}', [AdminPanelController::class, 'deleteBerita'])->name('berita.delete');
        Route::post('/album', [AdminPanelController::class, 'storeAlbum'])->name('album.store');
        Route::post('/album/{album}/foto', [AdminPanelController::class, 'uploadFotoAlbum'])->name('album.foto');
        Route::delete('/foto-galeri/{foto}', [AdminPanelController::class, 'deleteFotoGaleri'])->name('album.foto.delete');
    });

    Route::middleware('pengurus.access:oprec')->group(function () {
        Route::get('/oprec', [AdminPanelController::class, 'oprec'])->name('oprec');
        Route::post('/oprec/periode', [AdminPanelController::class, 'storePeriodeOprec'])->name('oprec.periode.store');
        Route::post('/oprec/pendaftar/{pendaftar}', [AdminPanelController::class, 'updateStatusOprec'])->name('oprec.pendaftar.update');
    });

    Route::middleware('pengurus.access:merchandise')->group(function () {
        Route::get('/merchandise', [AdminPanelController::class, 'merchandise'])->name('merchandise');
        Route::post('/merchandise/produk', [AdminPanelController::class, 'storeProduk'])->name('merchandise.store');
        Route::post('/merchandise/produk/{produk}/foto', [AdminPanelController::class, 'updateProdukFoto'])->name('merchandise.foto');
        Route::post('/merchandise/produk/{produk}/toggle', [AdminPanelController::class, 'toggleProdukStatus'])->name('merchandise.toggle');
        Route::delete('/merchandise/produk/{produk}', [AdminPanelController::class, 'deleteProduk'])->name('merchandise.delete');
        Route::post('/merchandise/whatsapp', [AdminPanelController::class, 'updateWaStore'])->name('merchandise.whatsapp');
    });

    Route::middleware('pengurus.access:akademik')->group(function () {
        Route::get('/akademik', [AdminPanelController::class, 'akademik'])->name('akademik');
        Route::get('/akademik/bank-soal/export', [AdminPanelController::class, 'exportBankSoalCsv'])->name('akademik.bank_soal.export');
        Route::post('/akademik/bank-soal', [AdminPanelController::class, 'storeBankSoalAdmin'])->name('akademik.bank_soal.store');
        Route::post('/akademik/bank-soal/{bankSoal}/moderasi', [AdminPanelController::class, 'moderasiBankSoal'])->name('akademik.bank_soal.moderasi');
        Route::post('/akademik/bank-soal/{bankSoal}', [AdminPanelController::class, 'updateBankSoalAdmin'])->name('akademik.bank_soal.update');
        Route::delete('/akademik/bank-soal/{bankSoal}', [AdminPanelController::class, 'deleteBankSoalAdmin'])->name('akademik.bank_soal.delete');
        Route::post('/akademik/tutor/{permintaan}/proses', [AdminPanelController::class, 'prosesTutor'])->name('akademik.tutor.proses');
        Route::post('/akademik/tutor/{permintaan}/pengumuman', [AdminPanelController::class, 'buatPengumumanTutor'])->name('akademik.tutor.pengumuman');
        Route::post('/akademik/kalender', [AdminPanelController::class, 'storeAgendaKalender'])->name('akademik.kalender.store');
        Route::delete('/akademik/kalender/{agenda}', [AdminPanelController::class, 'deleteAgendaKalender'])->name('akademik.kalender.delete');
    });

    Route::middleware('pengurus.access:hasil_rapat')->group(function () {
        Route::get('/hasil-rapat', [AdminPanelController::class, 'hasilRapat'])->name('hasil_rapat');
        Route::post('/hasil-rapat', [AdminPanelController::class, 'storeHasilRapat'])->name('hasil_rapat.store');
        Route::post('/hasil-rapat/{rapat}', [AdminPanelController::class, 'updateHasilRapat'])->name('hasil_rapat.update');
    });

    Route::middleware('pengurus.access:prestasi')->group(function () {
        Route::get('/prestasi', [AdminPanelController::class, 'prestasi'])->name('prestasi');
        Route::post('/prestasi/{prestasi}/verifikasi', [AdminPanelController::class, 'verifikasiPrestasi'])->name('prestasi.verifikasi');
        Route::post('/prestasi/{prestasi}/detail', [AdminPanelController::class, 'updatePrestasiDetail'])->name('prestasi.detail');
    });

    Route::middleware('pengurus.access:kerja_sama')->group(function () {
        Route::get('/kerja-sama', [AdminPanelController::class, 'kerjaSama'])->name('kerja_sama');
        Route::post('/kerja-sama/mitra', [AdminPanelController::class, 'storeMitraPartner'])->name('kerja_sama.mitra.store');
        Route::post('/kerja-sama/mitra/{mitra}/logo', [AdminPanelController::class, 'updateMitraPartnerLogo'])->name('kerja_sama.mitra.logo');
        Route::post('/kerja-sama/mitra/{mitra}/toggle', [AdminPanelController::class, 'toggleMitraPartner'])->name('kerja_sama.mitra.toggle');
        Route::delete('/kerja-sama/mitra/{mitra}', [AdminPanelController::class, 'deleteMitraPartner'])->name('kerja_sama.mitra.delete');
        Route::post('/kerja-sama/{kerjaSama}', [AdminPanelController::class, 'updateKerjaSama'])->name('kerja_sama.update');
    });

    // Keuangan + Uang Kas per Kelas + Master Kelas (KHUSUS Bendahara & Super Admin)
    Route::middleware('pengurus.access:keuangan')->group(function () {
        Route::get('/keuangan', [AdminPanelController::class, 'keuangan'])->name('keuangan');
        Route::post('/keuangan/transaksi', [AdminPanelController::class, 'storeTransaksi'])->name('keuangan.store');
        Route::delete('/keuangan/transaksi/{transaksi}', [AdminPanelController::class, 'deleteTransaksi'])->name('keuangan.delete');
        Route::get('/keuangan/export-excel', [AdminPanelController::class, 'exportKeuanganExcel'])->name('keuangan.export');
        Route::get('/keuangan/cetak', [AdminPanelController::class, 'cetakLaporanKeuangan'])->name('keuangan.cetak');

        Route::post('/keuangan/kelas', [AdminPanelController::class, 'storeKelas'])->name('keuangan.kelas.store');
        Route::post('/keuangan/kelas/{kelas}/toggle', [AdminPanelController::class, 'toggleKelas'])->name('keuangan.kelas.toggle');
        Route::post('/keuangan/periode-kas', [AdminPanelController::class, 'storePeriodeKas'])->name('keuangan.periode.store');
        Route::post('/keuangan/kas/bulk-bayar', [AdminPanelController::class, 'bayarKasKelasBulk'])->name('keuangan.kas.bulk');
        Route::post('/keuangan/kas/{pembayaran}/bayar', [AdminPanelController::class, 'bayarKasKelas'])->name('keuangan.kas.bayar');
        Route::post('/keuangan/kas/{pembayaran}/batal', [AdminPanelController::class, 'batalkanKasKelas'])->name('keuangan.kas.batal');
        Route::get('/keuangan/kas/export-excel', [AdminPanelController::class, 'exportKasKelasExcel'])->name('keuangan.kas.export');
    });

    Route::middleware('pengurus.access:pemira')->group(function () {
        Route::get('/pemira', [AdminPanelController::class, 'pemira'])->name('pemira');
        Route::post('/pemira', [AdminPanelController::class, 'storePemira'])->name('pemira.store');
        Route::post('/pemira/{pemira}/kandidat', [AdminPanelController::class, 'storeKandidat'])->name('pemira.kandidat.store');
        Route::post('/pemira/kandidat/{kandidat}/suara', [AdminPanelController::class, 'updateSuaraKandidat'])->name('pemira.kandidat.suara');
        Route::post('/pemira/{pemira}/umumkan', [AdminPanelController::class, 'umumkanHasilPemira'])->name('pemira.umumkan');
    });

    Route::middleware('pengurus.access:aspirasi')->group(function () {
        Route::get('/aspirasi', [AdminPanelController::class, 'aspirasi'])->name('aspirasi');
        Route::post('/aspirasi/{aspirasi}/tanggapi', [AdminPanelController::class, 'tanggapiAspirasi'])->name('aspirasi.tanggapi');
    });

    Route::middleware('pengurus.access:akun_pengurus')->group(function () {
        Route::get('/akun-pengurus', [AdminPanelController::class, 'akunPengurus'])->name('akun_pengurus');
        Route::post('/akun-pengurus', [AdminPanelController::class, 'storeAkunPengurus'])->name('akun_pengurus.store');
        Route::post('/akun-pengurus/{target}/toggle', [AdminPanelController::class, 'toggleAkunStatus'])->name('akun_pengurus.toggle');
    });

    Route::middleware('pengurus.access:pengaturan_situs')->group(function () {
        Route::get('/pengaturan-situs', [AdminPanelController::class, 'pengaturanSitus'])->name('pengaturan_situs');
        Route::post('/pengaturan-situs', [AdminPanelController::class, 'updatePengaturanSitus'])->name('pengaturan_situs.update');
    });

    Route::middleware('pengurus.access:pengaturan_kontak')->group(function () {
        Route::get('/pengaturan-kontak', [AdminPanelController::class, 'pengaturanKontak'])->name('pengaturan_kontak');
        Route::post('/pengaturan-kontak', [AdminPanelController::class, 'updatePengaturanKontak'])->name('pengaturan_kontak.update');
    });

    Route::get('/log-aktivitas', [AdminPanelController::class, 'logAktivitas'])
        ->middleware('pengurus.access:log_aktivitas')->name('log_aktivitas');
});

// Alias URL prototipe (.html)
Route::redirect('/index.html', '/');
Route::redirect('/tentang.html', '/tentang');
Route::redirect('/proker.html', '/proker');
Route::redirect('/event.html', '/event');
Route::redirect('/berita.html', '/berita');
Route::redirect('/galeri.html', '/galeri');
Route::redirect('/store.html', '/store');
Route::redirect('/prestasi.html', '/prestasi');
Route::redirect('/pemira.html', '/pemira');
Route::redirect('/kalender.html', '/kalender');
Route::redirect('/keuangan.html', '/keuangan');
Route::redirect('/kerja-sama.html', '/kerja-sama');
Route::redirect('/login.html', '/login');
Route::redirect('/portal-anggota.html', '/portal/dashboard');
Route::redirect('/admin-dashboard.html', '/admin/dashboard');
