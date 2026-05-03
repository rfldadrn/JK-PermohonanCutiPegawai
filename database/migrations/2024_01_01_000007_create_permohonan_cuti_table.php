<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan_cuti', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_permohonan', 30)->unique()->comment('Auto-generate: CT/2025/001');
            $table->foreignId('pegawai_id')->constrained('pegawai')->onDelete('cascade');
            $table->foreignId('jenis_cuti_id')->constrained('jenis_cuti')->onDelete('restrict');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->tinyInteger('jumlah_hari');
            $table->text('keperluan');
            $table->text('alamat_cuti')->nullable();
            $table->string('no_telp_cuti', 15)->nullable();
            $table->string('dokumen_pendukung')->nullable()->comment('Path file upload');
            $table->enum('status', ['DRAFT', 'MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT', 'DISETUJUI', 'DITOLAK', 'DIBATALKAN'])->default('DRAFT');
            $table->text('catatan_penolakan')->nullable();
            $table->foreignId('atasan_id')->nullable()->constrained('pegawai')->nullOnDelete()->comment('Snapshot atasan saat pengajuan');
            $table->foreignId('pejabat_id')->nullable()->constrained('pegawai')->nullOnDelete()->comment('Snapshot pejabat saat pengajuan');
            $table->timestamp('tgl_persetujuan_atasan')->nullable();
            $table->timestamp('tgl_persetujuan_pejabat')->nullable();
            $table->foreignId('admin_id')->nullable()->constrained('pegawai')->nullOnDelete()->comment('Admin yang memproses surat');
            $table->timestamps();
            
            // Indexes
            $table->index('pegawai_id');
            $table->index('jenis_cuti_id');
            $table->index('status');
            $table->index('tanggal_mulai');
            $table->index('tanggal_selesai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_cuti');
    }
};
