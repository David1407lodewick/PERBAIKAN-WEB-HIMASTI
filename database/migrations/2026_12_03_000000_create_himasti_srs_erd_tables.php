<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migrasi Skema Database Resmi Website HIMASTI IT Del
 * Sesuai SRS Re-engineering Website HIMASTI (Tabel 78 & Gambar 47 ERD: Tepat 27 Tabel).
 * Kompatibel penuh dengan PostgreSQL (db_himasti di pgAdmin 4) dan SQLite (testing).
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. periode
        Schema::create('periode', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->unsignedSmallInteger('tahun_mulai');
            $table->unsignedSmallInteger('tahun_selesai');
            $table->boolean('aktif')->default(false)->index();
            $table->timestamps();
        });

        // 2. divisi
        Schema::create('divisi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->cascadeOnDelete();
            $table->string('nama', 120);
            $table->text('deskripsi')->nullable();
            $table->boolean('pengelola_akademik')->default(false);
            $table->timestamps();
            $table->index(['periode_id', 'nama']);
        });

        // 3. anggota
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 30)->unique();
            $table->string('nama', 150);
            $table->unsignedSmallInteger('angkatan');
            $table->string('program_studi', 100)->default('Informatika');
            $table->string('email', 150)->index();
            $table->string('no_hp', 30)->nullable();
            $table->string('foto', 255)->nullable();
            $table->text('bio')->nullable();
            $table->timestamp('terakhir_login')->nullable();
            $table->timestamps();
        });

        // 4. akun_pengurus
        Schema::create('akun_pengurus', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('username', 80)->unique();
            $table->string('password_hash', 255);
            $table->string('peran', 50)->index(); // Super Admin, BPH, Ketua Divisi, Bendahara, Panitia Pemira, MPH
            $table->foreignId('divisi_id')->nullable()->constrained('divisi')->nullOnDelete();
            $table->string('status', 20)->default('Aktif')->index(); // Aktif, Nonaktif
            $table->unsignedTinyInteger('gagal_login')->default(0);
            $table->timestamp('dikunci_sampai')->nullable();
            $table->timestamps();
        });

        // 5. pengurus
        Schema::create('pengurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('divisi_id')->nullable()->constrained('divisi')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('jabatan', 120);
            $table->string('foto', 255)->nullable();
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
            $table->index(['periode_id', 'urutan']);
        });

        // 6. pengaturan_situs
        Schema::create('pengaturan_situs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_situs', 150)->default('HIMASTI IT Del');
            $table->string('logo', 255)->nullable();
            $table->text('tentang')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('email', 150)->nullable();
            $table->string('no_whatsapp', 30)->nullable();
            $table->string('no_whatsapp_store', 30)->nullable();
            $table->string('instagram', 150)->nullable();
            $table->timestamps();
        });

        // 7. program_kerja
        Schema::create('program_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('divisi_id')->constrained('divisi')->cascadeOnDelete();
            $table->string('nama', 180);
            $table->string('penanggung_jawab', 150);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('status', 30)->default('Rencana')->index(); // Rencana, Berjalan, Selesai, Batal
            $table->string('file_proposal', 255)->nullable();
            $table->string('file_lpj', 255)->nullable();
            $table->string('status_tinjauan', 40)->default('Menunggu Tinjauan'); // Menunggu Tinjauan, Disetujui, Perlu Revisi
            $table->text('catatan_tinjauan')->nullable();
            $table->foreignId('ditinjau_oleh')->nullable()->constrained('akun_pengurus')->nullOnDelete();
            $table->timestamps();
            $table->index(['divisi_id', 'status']);
        });

        // 8. event
        Schema::create('event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('divisi_id')->constrained('divisi')->cascadeOnDelete();
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal')->index();
            $table->string('waktu', 60);
            $table->string('tempat', 200);
            $table->string('poster', 255)->nullable();
            $table->string('status', 20)->default('Draf')->index(); // Draf, Terbit
            $table->boolean('pendaftaran_dibuka')->default(true);
            $table->string('sasaran_peserta', 30)->default('Umum'); // Anggota saja, Umum
            $table->unsignedInteger('kuota')->default(100);
            $table->date('batas_daftar')->nullable();
            $table->unsignedBigInteger('biaya')->default(0);
            $table->text('info_pembayaran')->nullable();
            $table->timestamps();
        });

        // 9. pendaftaran_event
        Schema::create('pendaftaran_event', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 40)->unique();
            $table->foreignId('event_id')->constrained('event')->cascadeOnDelete();
            $table->foreignId('anggota_id')->nullable()->constrained('anggota')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('email', 150)->index();
            $table->string('no_hp', 30)->nullable();
            $table->string('instansi', 150)->nullable();
            $table->string('status', 40)->default('Terdaftar')->index(); // Terdaftar, Menunggu Pembayaran, Menunggu Verifikasi, Ditolak, Dibatalkan
            $table->string('bukti_bayar', 255)->nullable();
            $table->text('alasan_tolak')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('akun_pengurus')->nullOnDelete();
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamps();
            $table->index(['event_id', 'email']);
            $table->index(['event_id', 'anggota_id']);
        });

        // 10. berita
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('divisi_id')->constrained('divisi')->cascadeOnDelete();
            $table->foreignId('penulis_id')->nullable()->constrained('akun_pengurus')->nullOnDelete();
            $table->string('judul', 220);
            $table->text('isi');
            $table->string('gambar', 255)->nullable();
            $table->string('status', 20)->default('Draf')->index(); // Draf, Terbit
            $table->date('tanggal_terbit')->nullable()->index();
            $table->timestamps();
        });

        // 11. album_galeri
        Schema::create('album_galeri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('divisi_id')->constrained('divisi')->cascadeOnDelete();
            $table->string('judul', 200);
            $table->date('tanggal_kegiatan')->index();
            $table->timestamps();
        });

        // 12. foto_galeri
        Schema::create('foto_galeri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_id')->constrained('album_galeri')->cascadeOnDelete();
            $table->string('file', 255);
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });

        // 13. periode_oprec
        Schema::create('periode_oprec', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->cascadeOnDelete();
            $table->string('nama', 180);
            $table->date('tanggal_buka');
            $table->date('tanggal_tutup');
            $table->timestamps();
        });

        // 14. pendaftar_oprec
        Schema::create('pendaftar_oprec', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_oprec_id')->constrained('periode_oprec')->cascadeOnDelete();
            $table->foreignId('anggota_id')->constrained('anggota')->cascadeOnDelete();
            $table->foreignId('divisi_pilihan_id')->constrained('divisi')->cascadeOnDelete();
            $table->text('alasan');
            $table->string('status', 30)->default('Diproses')->index(); // Diproses, Wawancara, Diterima, Tidak Diterima
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->unique(['periode_oprec_id', 'anggota_id']);
        });

        // 15. aspirasi
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 40)->unique();
            $table->foreignId('anggota_id')->constrained('anggota')->cascadeOnDelete();
            $table->string('kategori', 60)->index(); // Akademik, Fasilitas, Kegiatan, Kepengurusan, Lainnya
            $table->string('judul', 200);
            $table->text('isi');
            $table->boolean('anonim')->default(false);
            $table->string('status', 30)->default('Baru')->index(); // Baru, Diproses, Selesai
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamps();
        });

        // 16. tanggapan_aspirasi
        Schema::create('tanggapan_aspirasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->foreignId('akun_id')->constrained('akun_pengurus')->cascadeOnDelete();
            $table->text('isi');
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamps();
        });

        // 17. produk
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 180);
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('harga');
            $table->string('varian', 180)->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('status', 20)->default('Tersedia')->index(); // Tersedia, Habis
            $table->timestamps();
        });

        // 18. transaksi_keuangan
        Schema::create('transaksi_keuangan', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->index();
            $table->string('jenis', 20)->index(); // Pemasukan, Pengeluaran
            $table->string('kategori', 80);
            $table->unsignedBigInteger('nominal');
            $table->text('keterangan')->nullable();
            $table->string('bukti', 255)->nullable();
            $table->foreignId('dicatat_oleh')->constrained('akun_pengurus')->cascadeOnDelete();
            $table->timestamps();
        });

        // 19. pemira
        Schema::create('pemira', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 180);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('hasil_diumumkan')->default(false);
            $table->timestamps();
        });

        // 20. kandidat
        Schema::create('kandidat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemira_id')->constrained('pemira')->cascadeOnDelete();
            $table->unsignedSmallInteger('nomor_urut');
            $table->string('nama', 180);
            $table->string('foto', 255)->nullable();
            $table->text('visi');
            $table->text('misi');
            $table->unsignedInteger('perolehan_suara')->default(0);
            $table->timestamps();
        });

        // 21. bank_soal
        Schema::create('bank_soal', function (Blueprint $table) {
            $table->id();
            $table->string('mata_kuliah', 150)->index();
            $table->unsignedTinyInteger('semester')->index();
            $table->unsignedSmallInteger('tahun')->index();
            $table->string('file', 255);
            $table->string('status', 35)->default('Menunggu Persetujuan')->index(); // Menunggu Persetujuan, Disetujui, Ditolak
            $table->text('alasan_tolak')->nullable();
            $table->foreignId('pengunggah_anggota_id')->nullable()->constrained('anggota')->nullOnDelete();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('akun_pengurus')->nullOnDelete();
            $table->timestamps();
        });

        // 22. permintaan_tutor
        Schema::create('permintaan_tutor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->cascadeOnDelete();
            $table->string('mata_kuliah', 150)->index();
            $table->string('topik', 200);
            $table->string('waktu_luang', 150);
            $table->string('mode', 20)->default('Luring'); // Daring, Luring
            $table->string('status', 30)->default('Menunggu')->index(); // Menunggu, Mencari Tutor, Disetujui, Selesai, Ditolak
            $table->foreignId('tutor_id')->nullable()->constrained('anggota')->nullOnDelete();
            $table->string('jadwal', 150)->nullable();
            $table->string('tempat_atau_tautan', 255)->nullable();
            $table->text('alasan_tolak')->nullable();
            $table->foreignId('ditangani_oleh')->nullable()->constrained('akun_pengurus')->nullOnDelete();
            $table->text('isi_pengumuman')->nullable();
            $table->timestamp('diumumkan_pada')->nullable();
            $table->timestamps();
        });

        // 23. kalender_akademik
        Schema::create('kalender_akademik', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('jenis', 50)->index(); // Akademik, Ujian, Libur, Organisasi, Deadline
            $table->date('tanggal_mulai')->index();
            $table->date('tanggal_selesai')->index();
            $table->text('keterangan')->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('akun_pengurus')->nullOnDelete();
            $table->timestamps();
        });

        // 24. banner
        Schema::create('banner', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('gambar', 255)->nullable();
            $table->string('tautan', 255)->nullable();
            $table->date('tampil_mulai')->index();
            $table->date('tampil_sampai')->index();
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });

        // 25. prestasi
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->nullable()->constrained('anggota')->nullOnDelete();
            $table->string('nama_mahasiswa', 180)->nullable(); // untuk rekap historis 175 prestasi S1IF
            $table->string('nama_lomba', 255);
            $table->string('capaian', 150)->nullable();
            $table->string('penyelenggara', 200)->nullable();
            $table->string('tingkat', 50)->index(); // Lokal/Institusi, Regional/Provinsi, Nasional, Internasional
            $table->date('tanggal')->index();
            $table->string('bukti', 255)->nullable();
            $table->string('status', 30)->default('Menunggu Verifikasi')->index(); // Menunggu Verifikasi, Disetujui, Ditolak
            $table->text('alasan_tolak')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('akun_pengurus')->nullOnDelete();
            $table->timestamps();
        });

        // 26. kerja_sama
        Schema::create('kerja_sama', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('email', 150);
            $table->string('instansi', 180);
            $table->string('jenis', 60); // Sponsorship, Media Partner, Kunjungan Industri, Seminar Bersama, Lainnya
            $table->text('pesan');
            $table->string('status', 30)->default('Baru')->index(); // Baru, Dihubungi, Selesai
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 27. log_aktivitas
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('akun_id')->nullable()->constrained('akun_pengurus')->nullOnDelete();
            $table->string('modul', 80)->index();
            $table->string('aktivitas', 180);
            $table->text('keterangan')->nullable();
            $table->timestamp('waktu')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        $tables = [
            'log_aktivitas', 'kerja_sama', 'prestasi', 'banner', 'kalender_akademik',
            'permintaan_tutor', 'bank_soal', 'kandidat', 'pemira', 'transaksi_keuangan',
            'produk', 'tanggapan_aspirasi', 'aspirasi', 'pendaftar_oprec', 'periode_oprec',
            'foto_galeri', 'album_galeri', 'berita', 'pendaftaran_event', 'event',
            'program_kerja', 'pengaturan_situs', 'pengurus', 'akun_pengurus',
            'anggota', 'divisi', 'periode',
        ];

        foreach ($tables as $t) {
            Schema::dropIfExists($t);
        }
    }
};
