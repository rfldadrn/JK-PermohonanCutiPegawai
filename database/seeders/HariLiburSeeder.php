<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HariLibur;

class HariLiburSeeder extends Seeder
{
    /**
     * Seed hari libur nasional dan cuti bersama tahun 2025
     */
    public function run(): void
    {
        $hariLibur = [
            // Libur Nasional 2025
            ['tanggal' => '2025-01-01', 'nama' => 'Tahun Baru 2025', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-01-29', 'nama' => 'Tahun Baru Imlek 2576', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-03-29', 'nama' => 'Isra Mikraj Nabi Muhammad SAW', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-03-31', 'nama' => 'Hari Raya Nyepi Tahun Baru Saka 1947', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-04-18', 'nama' => 'Wafat Yesus Kristus', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-03-31', 'nama' => 'Hari Suci Idul Fitri 1446 H', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-04-01', 'nama' => 'Hari Suci Idul Fitri 1446 H', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-05-01', 'nama' => 'Hari Buruh Internasional', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-05-12', 'nama' => 'Hari Raya Waisak 2569', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-05-29', 'nama' => 'Kenaikan Yesus Kristus', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-06-01', 'nama' => 'Hari Lahir Pancasila', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-06-07', 'nama' => 'Hari Raya Idul Adha 1446 H', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-06-27', 'nama' => 'Tahun Baru Islam 1447 H', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-08-17', 'nama' => 'Hari Kemerdekaan RI', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-09-05', 'nama' => 'Maulid Nabi Muhammad SAW', 'jenis' => 'NASIONAL'],
            ['tanggal' => '2025-12-25', 'nama' => 'Hari Raya Natal', 'jenis' => 'NASIONAL'],

            // Cuti Bersama 2025 (estimasi - biasanya ditetapkan dengan SKB)
            ['tanggal' => '2025-03-28', 'nama' => 'Cuti Bersama Idul Fitri', 'jenis' => 'CUTI_BERSAMA'],
            ['tanggal' => '2025-04-02', 'nama' => 'Cuti Bersama Idul Fitri', 'jenis' => 'CUTI_BERSAMA'],
            ['tanggal' => '2025-04-03', 'nama' => 'Cuti Bersama Idul Fitri', 'jenis' => 'CUTI_BERSAMA'],
            ['tanggal' => '2025-04-04', 'nama' => 'Cuti Bersama Idul Fitri', 'jenis' => 'CUTI_BERSAMA'],
            ['tanggal' => '2025-06-06', 'nama' => 'Cuti Bersama Idul Adha', 'jenis' => 'CUTI_BERSAMA'],
            ['tanggal' => '2025-12-24', 'nama' => 'Cuti Bersama Natal', 'jenis' => 'CUTI_BERSAMA'],
            ['tanggal' => '2025-12-26', 'nama' => 'Cuti Bersama Natal & Tahun Baru', 'jenis' => 'CUTI_BERSAMA'],
        ];

        foreach ($hariLibur as $libur) {
            HariLibur::updateOrCreate(
                ['tanggal' => $libur['tanggal']],
                $libur
            );
        }
    }
}
