<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_cuti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai')->onDelete('cascade');
            $table->foreignId('jenis_cuti_id')->constrained('jenis_cuti')->onDelete('restrict');
            $table->year('tahun');
            $table->smallInteger('hak_cuti')->default(0)->comment('Total hak cuti tahun ini');
            $table->smallInteger('terpakai')->default(0)->comment('Total hari cuti yang sudah digunakan');
            $table->timestamps();
            
            // Unique constraint: satu pegawai, satu jenis cuti, satu tahun
            $table->unique(['pegawai_id', 'jenis_cuti_id', 'tahun']);
            $table->index(['pegawai_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_cuti');
    }
};
