<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ocr_results', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('arsip_file_id')->constrained('arsip_files')->cascadeOnDelete();
            $table->string('status', 30)->default('PENDING')->index();
            $table->string('language', 20)->default('ind');
            $table->longText('text_content')->nullable();
            $table->unsignedInteger('processing_time')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['arsip_file_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ocr_results');
    }
};
