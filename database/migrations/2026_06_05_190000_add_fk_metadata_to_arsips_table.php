<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('arsips', function (Blueprint $table): void {
            $table->string('nomor_agenda')->nullable()->after('nomor_surat')->index();
            $table->string('unit_pengolah')->nullable()->after('kategori_arsip')->index();
            $table->string('penyimpan_arsip')->nullable()->after('unit_pengolah');
            $table->string('media_arsip')->nullable()->after('penyimpan_arsip');
            $table->unsignedInteger('jumlah_berkas')->nullable()->after('media_arsip');
            $table->string('gedung')->nullable()->after('jumlah_berkas');
            $table->string('ruangan')->nullable()->after('gedung');
            $table->string('lemari')->nullable()->after('ruangan');
            $table->string('rak')->nullable()->after('lemari');
            $table->string('box')->nullable()->after('rak');
            $table->string('folder')->nullable()->after('box');
            $table->string('lokasi_fisik')->nullable()->after('folder')->index();
        });
    }

    public function down(): void
    {
        Schema::table('arsips', function (Blueprint $table): void {
            $table->dropColumn([
                'nomor_agenda',
                'unit_pengolah',
                'penyimpan_arsip',
                'media_arsip',
                'jumlah_berkas',
                'gedung',
                'ruangan',
                'lemari',
                'rak',
                'box',
                'folder',
                'lokasi_fisik',
            ]);
        });
    }
};
