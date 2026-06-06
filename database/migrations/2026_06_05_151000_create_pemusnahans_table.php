<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemusnahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsips')->restrictOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('DIAJUKAN')->index();
            $table->text('alasan')->nullable();
            $table->string('nomor_berita_acara')->nullable()->index();
            $table->string('berita_acara_path')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('destroyed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['arsip_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemusnahans');
    }
};
