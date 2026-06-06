<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_retensis', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->unsignedSmallInteger('retensi_aktif_tahun');
            $table->unsignedSmallInteger('retensi_inaktif_tahun');
            $table->enum('nasib_akhir', ['PERMANEN', 'MUSNAH', 'DINILAI_KEMBALI'])->index();
            $table->text('dasar_hukum')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status')->default('active')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['kode', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_retensis');
    }
};
