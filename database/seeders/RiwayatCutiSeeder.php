<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use App\Models\JenisCuti;
use App\Models\RiwayatCuti;

class RiwayatCutiSeeder extends Seeder
{
    /**
     * Seed riwayat cuti untuk semua pegawai aktif di tahun berjalan.
     */
    public function run(): void
    {
        $tahun = (int) date('Y');

        $pegawaiList = Pegawai::query()
            ->where('is_active', true)
            ->get();

        $jenisCutiList = JenisCuti::query()->get();

        foreach ($pegawaiList as $pegawai) {
            foreach ($jenisCutiList as $jenisCuti) {
                // Hanya buat riwayat untuk jenis cuti yang memang berhak dimiliki pegawai.
                if ($pegawai->jenis_kepegawaian === 'PNS' && !$jenisCuti->hak_pns) {
                    continue;
                }

                if ($pegawai->jenis_kepegawaian === 'PPPK' && !$jenisCuti->hak_pppk) {
                    continue;
                }

                $hakCuti = $jenisCuti->getQuotaForPegawai($pegawai, $tahun);

                RiwayatCuti::updateOrCreate(
                    [
                        'pegawai_id' => $pegawai->id,
                        'jenis_cuti_id' => $jenisCuti->id,
                        'tahun' => $tahun,
                    ],
                    [
                        'hak_cuti' => $hakCuti,
                        'terpakai' => 0,
                    ]
                );
            }
        }

        $this->command->info('Riwayat cuti tahun ' . $tahun . ' berhasil dibuat/diperbarui untuk semua pegawai aktif.');
    }
}
