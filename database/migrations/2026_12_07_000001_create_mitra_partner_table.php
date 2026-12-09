<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('mitra_partner')) {
            Schema::create('mitra_partner', function (Blueprint $table) {
                $table->id();
                $table->string('nama_instansi', 160);
                $table->string('kategori', 60)->default('Mitra');
                $table->string('logo', 255);
                $table->unsignedInteger('urutan')->default(1);
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_partner');
    }
};
