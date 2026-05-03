<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HariLibur;

class HariLiburTestSeeder extends Seeder
{
    /**
     * Seed hari libur untuk testing
     */
    public function run(): void
    {
        // Tanggal 5 Mei 2026 sebagai hari libur untuk testing
        HariLibur::updateOrCreate(
            ['tanggal' => '2026-05-05'],
            [
                'nama' => 'Kenaikan Isa Almasih',
                'jenis' => 'NASIONAL'
            ]
        );

        // Tanggal 1 Mei 2026 - Hari Buruh
        HariLibur::updateOrCreate(
            ['tanggal' => '2026-05-01'],
            [
                'nama' => 'Hari Buruh Internasional',
                'jenis' => 'NASIONAL'
            ]
        );

        // Tanggal 17 Agustus 2026 - Hari Kemerdekaan
        HariLibur::updateOrCreate(
            ['tanggal' => '2026-08-17'],
            [
                'nama' => 'Hari Kemerdekaan RI',
                'jenis' => 'NASIONAL'
            ]
        );

        echo "✓ Hari libur test data created:\n";
        echo "  - 1 Mei 2026: Hari Buruh Internasional\n";
        echo "  - 5 Mei 2026: Kenaikan Isa Almasih\n";
        echo "  - 17 Agustus 2026: Hari Kemerdekaan RI\n\n";
        
        echo "Test case:\n";
        echo "Tanggal 4-6 Mei 2026:\n";
        echo "  4 Mei (Senin) = hari kerja ✓\n";
        echo "  5 Mei (Selasa) = LIBUR NASIONAL ✗\n";
        echo "  6 Mei (Rabu) = hari kerja ✓\n";
        echo "  Total: 2 hari kerja\n";
    }
}
