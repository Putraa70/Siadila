<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsips', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->foreignId('klasifikasi_arsip_id')->constrained('klasifikasi_arsips')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nomor_arsip')->unique();
            $table->string('nomor_surat')->nullable()->index();
            $table->string('judul');
            $table->string('perihal')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('tipe_arsip')->default('DINAMIS')->index();
            $table->string('kategori_arsip')->nullable()->index();
            $table->string('status_arsip')->default('DRAFT')->index();
            $table->date('tanggal_surat')->nullable()->index();
            $table->date('tanggal_terima')->nullable()->index();
            $table->string('pengirim')->nullable();
            $table->string('penerima')->nullable();
            $table->string('tingkat_akses')->default('INTERNAL')->index();
            $table->date('retensi_due_at')->nullable()->index();
            $table->timestamp('indexed_at')->nullable();
            $table->string('ocr_status')->default('PENDING')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['unit_id', 'status_arsip']);
            $table->index(['klasifikasi_arsip_id', 'retensi_due_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsips');
    }
};
