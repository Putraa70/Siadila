<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsips')->cascadeOnDelete();
            $table->foreignId('arsip_file_id')->constrained('arsip_files')->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->string('change_note')->nullable();
            $table->json('metadata_snapshot_json')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->unique(['arsip_id', 'version_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_versions');
    }
};
