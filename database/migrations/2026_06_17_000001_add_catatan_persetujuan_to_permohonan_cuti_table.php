<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_cuti', function (Blueprint $table) {
            $table->text('catatan_atasan')->nullable()->after('catatan_penolakan');
            $table->text('catatan_pejabat')->nullable()->after('catatan_atasan');
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_cuti', function (Blueprint $table) {
            $table->dropColumn(['catatan_atasan', 'catatan_pejabat']);
        });
    }
};
