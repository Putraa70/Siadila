<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsips')->restrictOnDelete();
            $table->foreignId('jadwal_retensi_id')->constrained('jadwal_retensis')->restrictOnDelete();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_aktif_berakhir')->nullable();
            $table->date('tanggal_inaktif_berakhir')->nullable();
            $table->string('rekomendasi')->nullable();
            $table->string('status')->default('AKTIF')->index();
            $table->timestamp('evaluated_at')->nullable();
            $table->timestamps();

            $table->unique('arsip_id');
            $table->index(['jadwal_retensi_id', 'status']);
            $table->index(['tanggal_inaktif_berakhir', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retensis');
    }
};
