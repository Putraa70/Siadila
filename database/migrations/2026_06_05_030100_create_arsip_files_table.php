<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsips')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk')->default('local');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->string('extension', 20)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->string('checksum_sha256', 64)->index();
            $table->boolean('is_primary')->default(false)->index();
            $table->boolean('encrypted')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['arsip_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_files');
    }
};
