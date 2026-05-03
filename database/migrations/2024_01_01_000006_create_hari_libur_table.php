<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hari_libur', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->string('nama', 100);
            $table->enum('jenis', ['NASIONAL', 'CUTI_BERSAMA']);
            $table->timestamps();
            
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hari_libur');
    }
};
