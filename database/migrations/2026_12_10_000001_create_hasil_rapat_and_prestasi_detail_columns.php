<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('hasil_rapat')) {
            Schema::create('hasil_rapat', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 200);
                $table->string('jenis', 60)->default('Pleno')->index();
                $table->foreignId('divisi_id')->nullable()->constrained('divisi')->nullOnDelete();
                $table->date('tanggal')->nullable()->index();
                $table->unsignedInteger('jumlah_peserta')->default(0);
                $table->text('ringkasan')->nullable();
                $table->string('status', 20)->default('Final')->index(); // Final, Draf, Arsip
                $table->foreignId('diunggah_oleh')->nullable()->constrained('akun_pengurus')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('prestasi')) {
            Schema::table('prestasi', function (Blueprint $table) {
                if (! Schema::hasColumn('prestasi', 'kategori')) {
                    $table->string('kategori', 60)->nullable()->after('capaian');
                }
                if (! Schema::hasColumn('prestasi', 'foto')) {
                    $table->string('foto', 255)->nullable()->after('bukti');
                }
                if (! Schema::hasColumn('prestasi', 'ringkasan')) {
                    $table->text('ringkasan')->nullable()->after('link_bukti');
                }
                if (! Schema::hasColumn('prestasi', 'detail')) {
                    $table->text('detail')->nullable()->after('ringkasan');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_rapat');

        if (Schema::hasTable('prestasi')) {
            Schema::table('prestasi', function (Blueprint $table) {
                foreach (['kategori', 'foto', 'ringkasan', 'detail'] as $col) {
                    if (Schema::hasColumn('prestasi', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
