<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('pns_id', 50)->nullable()->comment('ID dari SIASN');
            $table->string('nip', 18)->unique()->comment('NIP 18 digit, digunakan sebagai username');
            $table->string('nama', 150);
            $table->string('gelar_depan', 30)->nullable();
            $table->string('gelar_belakang', 50)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('agama', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('no_hp', 15)->nullable();
            $table->text('alamat')->nullable();
            $table->enum('jenis_kepegawaian', ['PNS', 'PPPK']);
            $table->string('status_kawin', 20)->nullable();
            $table->tinyInteger('jumlah_anak')->default(0);
            $table->tinyInteger('mk_tahun')->default(0)->comment('Masa kerja tahun');
            $table->tinyInteger('mk_bulan')->default(0)->comment('Masa kerja bulan');
            $table->date('tmt_pns')->nullable()->comment('TMT PNS');
            $table->string('golongan', 5)->nullable()->comment('Contoh: IV/c');
            $table->string('jabatan_nama', 200)->nullable();
            $table->string('jenis_jabatan', 30)->nullable()->comment('STRUKTURAL/FUNGSIONAL/PELAKSANA');
            $table->string('eselon_level', 5)->nullable()->comment('I, II, III, IV');
            $table->string('unit_kerja_id', 50)->nullable();
            $table->string('opd_id', 50)->nullable();
            $table->foreignId('atasan_id')->nullable()->constrained('pegawai')->nullOnDelete()->comment('Atasan langsung untuk approval');
            $table->foreignId('pejabat_berwenang_id')->nullable()->constrained('pegawai')->nullOnDelete()->comment('Pejabat untuk approval level 2');
            $table->string('password');
            $table->string('foto')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('force_change_password')->default(true)->comment('Paksa ganti password login pertama');
            $table->rememberToken();
            $table->timestamps();
            
            // Indexes
            $table->index('unit_kerja_id');
            $table->index('opd_id');
            $table->index('atasan_id');
            $table->index('pejabat_berwenang_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
