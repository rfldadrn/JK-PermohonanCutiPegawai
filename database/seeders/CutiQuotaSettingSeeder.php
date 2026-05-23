<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CutiQuotaSetting;
use App\Models\JenisCuti;

class CutiQuotaSettingSeeder extends Seeder
{
    /**
     * Seed quota cuti default untuk tahun berjalan
     */
    public function run(): void
    {
        $tahun = (int) date('Y');
        
        // Cuti Tahunan: 12 hari untuk semua jenis pegawai dan jabatan
        $jenisCutiTahunan = JenisCuti::where('kode', 'CT')->first();
        if ($jenisCutiTahunan) {
            CutiQuotaSetting::updateOrCreate([
                'jenis_cuti_id' => $jenisCutiTahunan->id,
                'jenis_kepegawaian' => 'SEMUA',
                'jenis_jabatan' => 'SEMUA',
                'tahun' => $tahun,
            ], [
                'quota_hari' => 12,
                'aktif' => true,
                'keterangan' => 'Quota cuti tahunan standar untuk semua pegawai',
            ]);
        }

        // Cuti Besar: 90 hari untuk PNS saja (PPPK tidak berhak)
        $jenisCutiBesar = JenisCuti::where('kode', 'CB')->first();
        if ($jenisCutiBesar) {
            CutiQuotaSetting::updateOrCreate([
                'jenis_cuti_id' => $jenisCutiBesar->id,
                'jenis_kepegawaian' => 'PNS',
                'jenis_jabatan' => 'SEMUA',
                'tahun' => $tahun,
            ], [
                'quota_hari' => 90,
                'aktif' => true,
                'keterangan' => 'Cuti besar hanya untuk PNS dengan masa kerja >= 6 tahun',
            ]);
        }

        // Cuti Sakit: tidak ada batasan hari (quota besar)
        $jenisCutiSakit = JenisCuti::where('kode', 'CS')->first();
        if ($jenisCutiSakit) {
            CutiQuotaSetting::updateOrCreate([
                'jenis_cuti_id' => $jenisCutiSakit->id,
                'jenis_kepegawaian' => 'SEMUA',
                'jenis_jabatan' => 'SEMUA',
                'tahun' => $tahun,
            ], [
                'quota_hari' => 365,
                'aktif' => true,
                'keterangan' => 'Cuti sakit tidak terbatas sesuai surat dokter',
            ]);
        }

        // Cuti Melahirkan: 90 hari untuk perempuan
        $jenisCutiMelahirkan = JenisCuti::where('kode', 'CM')->first();
        if ($jenisCutiMelahirkan) {
            CutiQuotaSetting::updateOrCreate([
                'jenis_cuti_id' => $jenisCutiMelahirkan->id,
                'jenis_kepegawaian' => 'SEMUA',
                'jenis_jabatan' => 'SEMUA',
                'tahun' => $tahun,
            ], [
                'quota_hari' => 90,
                'aktif' => true,
                'keterangan' => 'Cuti melahirkan 90 hari (3 bulan) untuk pegawai perempuan',
            ]);
        }

        // Cuti Alasan Penting: 30 hari kumulatif
        $jenisCutiAlasanPenting = JenisCuti::where('kode', 'CAP')->first();
        if ($jenisCutiAlasanPenting) {
            CutiQuotaSetting::updateOrCreate([
                'jenis_cuti_id' => $jenisCutiAlasanPenting->id,
                'jenis_kepegawaian' => 'SEMUA',
                'jenis_jabatan' => 'SEMUA',
                'tahun' => $tahun,
            ], [
                'quota_hari' => 30,
                'aktif' => true,
                'keterangan' => 'Cuti alasan penting maksimal 30 hari kumulatif per tahun',
            ]);
        }

        // Cuti Bersama: tidak mengurangi quota (set quota besar)
        $jenisCutiBersama = JenisCuti::where('kode', 'CBR')->first();
        if ($jenisCutiBersama) {
            CutiQuotaSetting::updateOrCreate([
                'jenis_cuti_id' => $jenisCutiBersama->id,
                'jenis_kepegawaian' => 'SEMUA',
                'jenis_jabatan' => 'SEMUA',
                'tahun' => $tahun,
            ], [
                'quota_hari' => 365,
                'aktif' => true,
                'keterangan' => 'Cuti bersama tidak mengurangi quota cuti tahunan',
            ]);
        }
    }
}
