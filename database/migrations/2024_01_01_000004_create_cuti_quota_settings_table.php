<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cuti_quota_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_cuti_id')->constrained('jenis_cuti')->onDelete('cascade');
            $table->enum('jenis_kepegawaian', ['PNS', 'PPPK', 'SEMUA'])->default('SEMUA');
            $table->enum('jenis_jabatan', ['STRUKTURAL', 'FUNGSIONAL', 'PELAKSANA', 'SEMUA'])->default('SEMUA');
            $table->smallInteger('quota_hari');
            $table->year('tahun');
            $table->boolean('aktif')->default(true);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Index untuk query lebih cepat (nama index dipendekkan)
            $table->index([
                'jenis_cuti_id', 'jenis_kepegawaian', 'jenis_jabatan', 'tahun', 'aktif'
            ], 'quota_setting_multi_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cuti_quota_settings');
    }
};
