<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Kelas (8 kelas default: 11IF1..14IF2, dikelola dari Admin)
        if (! Schema::hasTable('kelas')) {
            Schema::create('kelas', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 30)->unique();
                $table->string('nama', 100);
                $table->unsignedSmallInteger('angkatan')->nullable();
                $table->boolean('aktif')->default(true)->index();
                $table->unsignedInteger('urutan')->default(1);
                $table->timestamps();
            });
        }

        // 2. Periode Kas Bulanan (unik per kombinasi bulan + tahun)
        if (! Schema::hasTable('periode_kas')) {
            Schema::create('periode_kas', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 80);
                $table->unsignedTinyInteger('bulan');
                $table->unsignedSmallInteger('tahun');
                $table->unsignedBigInteger('nominal_per_kelas')->default(50000);
                $table->date('tenggat_bayar')->nullable();
                $table->timestamps();
                $table->unique(['bulan', 'tahun']);
            });
        }

        // 3. Pembayaran Kas per Kelas (unik per periode_kas + kelas, terhubung ke transaksi_keuangan)
        if (! Schema::hasTable('pembayaran_kas_kelas')) {
            Schema::create('pembayaran_kas_kelas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('periode_kas_id')->constrained('periode_kas')->cascadeOnDelete();
                $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
                $table->string('status', 20)->default('Belum Bayar')->index(); // Belum Bayar, Sudah Bayar
                $table->date('tanggal_bayar')->nullable();
                $table->unsignedBigInteger('nominal')->default(0);
                $table->text('catatan')->nullable();
                $table->foreignId('transaksi_keuangan_id')->nullable()->constrained('transaksi_keuangan')->nullOnDelete();
                $table->foreignId('dicatat_oleh')->nullable()->constrained('akun_pengurus')->nullOnDelete();
                $table->timestamps();
                $table->unique(['periode_kas_id', 'kelas_id']);
            });
        }

        // 4. Status Anggota (Aktif, Tidak Aktif, Alumni) & kelas_id pada tabel anggota
        Schema::table('anggota', function (Blueprint $table) {
            if (! Schema::hasColumn('anggota', 'status')) {
                $table->string('status', 20)->default('Aktif')->index()->after('bio');
            }
            if (! Schema::hasColumn('anggota', 'kelas_id')) {
                $table->foreignId('kelas_id')->nullable()->after('angkatan')->constrained('kelas')->nullOnDelete();
            }
        });

        // Pastikan seluruh data anggota yang sudah ada terisi 'Aktif'
        DB::table('anggota')->whereNull('status')->orWhere('status', '')->update(['status' => 'Aktif']);

        // 5. Kolom foto/gambar tambahan agar seluruh 11 fitur mendukung upload & ganti foto terpusat
        Schema::table('divisi', function (Blueprint $table) {
            if (! Schema::hasColumn('divisi', 'foto')) {
                $table->string('foto', 255)->nullable()->after('deskripsi');
            }
        });

        Schema::table('program_kerja', function (Blueprint $table) {
            if (! Schema::hasColumn('program_kerja', 'gambar')) {
                $table->string('gambar', 255)->nullable()->after('deskripsi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('program_kerja', function (Blueprint $table) {
            if (Schema::hasColumn('program_kerja', 'gambar')) {
                $table->dropColumn('gambar');
            }
        });

        Schema::table('divisi', function (Blueprint $table) {
            if (Schema::hasColumn('divisi', 'foto')) {
                $table->dropColumn('foto');
            }
        });

        Schema::table('anggota', function (Blueprint $table) {
            if (Schema::hasColumn('anggota', 'kelas_id')) {
                $table->dropConstrainedForeignId('kelas_id');
            }
            if (Schema::hasColumn('anggota', 'status')) {
                $table->dropColumn('status');
            }
        });

        Schema::dropIfExists('pembayaran_kas_kelas');
        Schema::dropIfExists('periode_kas');
        Schema::dropIfExists('kelas');
    }
};
