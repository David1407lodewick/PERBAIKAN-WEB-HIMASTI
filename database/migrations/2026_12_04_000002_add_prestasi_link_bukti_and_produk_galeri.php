<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('prestasi') && ! Schema::hasColumn('prestasi', 'link_bukti')) {
            Schema::table('prestasi', function (Blueprint $table) {
                $table->string('link_bukti', 500)->nullable()->after('bukti');
            });
        }

        if (Schema::hasTable('produk') && ! Schema::hasColumn('produk', 'galeri_foto')) {
            Schema::table('produk', function (Blueprint $table) {
                $table->json('galeri_foto')->nullable()->after('foto');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('prestasi') && Schema::hasColumn('prestasi', 'link_bukti')) {
            Schema::table('prestasi', function (Blueprint $table) {
                $table->dropColumn('link_bukti');
            });
        }

        if (Schema::hasTable('produk') && Schema::hasColumn('produk', 'galeri_foto')) {
            Schema::table('produk', function (Blueprint $table) {
                $table->dropColumn('galeri_foto');
            });
        }
    }
};
