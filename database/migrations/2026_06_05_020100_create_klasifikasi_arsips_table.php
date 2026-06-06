<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klasifikasi_arsips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('klasifikasi_arsips')->nullOnDelete();
            $table->foreignId('jadwal_retensi_id')->constrained('jadwal_retensis')->restrictOnDelete();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('status')->default('active')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['kode', 'nama']);
            $table->index(['parent_id', 'jadwal_retensi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klasifikasi_arsips');
    }
};
