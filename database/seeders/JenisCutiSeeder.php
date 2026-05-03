<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisCuti;

class JenisCutiSeeder extends Seeder
{
    /**
     * Seed jenis cuti berdasarkan PP No. 11 Tahun 2017 (PNS) dan PP No. 49 Tahun 2018 (PPPK)
     */
    public function run(): void
    {
        $jenisCuti = [
            [
                'kode' => 'CT',
                'nama' => 'Cuti Tahunan',
                'max_hari' => 12,
                'hak_pns' => true,
                'hak_pppk' => true,
                'butuh_dokumen' => false,
                'keterangan' => 'Cuti tahunan 12 hari per tahun bagi pegawai dengan masa kerja minimal 1 tahun. Dasar hukum: PP No. 11 Tahun 2017 Pasal 4.',
            ],
            [
                'kode' => 'CB',
                'nama' => 'Cuti Besar',
                'max_hari' => 90,
                'hak_pns' => true,
                'hak_pppk' => false,
                'butuh_dokumen' => false,
                'keterangan' => 'Cuti besar 3 bulan (90 hari) diberikan setelah pegawai bekerja sekurang-kurangnya 6 tahun secara berkelanjutan. Hanya untuk PNS. Dasar hukum: PP No. 11 Tahun 2017 Pasal 9.',
            ],
            [
                'kode' => 'CS',
                'nama' => 'Cuti Sakit',
                'max_hari' => null,
                'hak_pns' => true,
                'hak_pppk' => true,
                'butuh_dokumen' => true,
                'keterangan' => 'Cuti sakit diberikan kepada pegawai yang sakit berdasarkan surat keterangan dokter. Cuti sakit lebih dari 14 hari harus dilampiri surat keterangan dokter. Dasar hukum: PP No. 11 Tahun 2017 Pasal 15.',
            ],
            [
                'kode' => 'CM',
                'nama' => 'Cuti Melahirkan',
                'max_hari' => 90,
                'hak_pns' => true,
                'hak_pppk' => true,
                'butuh_dokumen' => true,
                'keterangan' => 'Cuti melahirkan diberikan kepada pegawai perempuan selama 3 bulan (90 hari). Hanya dapat diberikan maksimal 3 kali selama masa kepegawaian. Dasar hukum: PP No. 11 Tahun 2017 Pasal 18.',
            ],
            [
                'kode' => 'CAP',
                'nama' => 'Cuti Alasan Penting',
                'max_hari' => 30,
                'hak_pns' => true,
                'hak_pppk' => true,
                'butuh_dokumen' => true,
                'keterangan' => 'Cuti karena alasan penting seperti: menikah, menikahkan anak, mengkhitankan anak, membaptiskan anak, isteri melahirkan/keguguran, suami/isteri/anak/orang tua meninggal. Maksimal 30 hari kumulatif dalam 1 tahun. Dasar hukum: PP No. 11 Tahun 2017 Pasal 20.',
            ],
            [
                'kode' => 'CBR',
                'nama' => 'Cuti Bersama',
                'max_hari' => null,
                'hak_pns' => true,
                'hak_pppk' => true,
                'butuh_dokumen' => false,
                'keterangan' => 'Cuti bersama yang ditetapkan oleh pemerintah secara nasional melalui Keputusan Presiden. Biasanya terkait dengan hari raya keagamaan. Tidak mengurangi kuota cuti tahunan.',
            ],
        ];

        foreach ($jenisCuti as $jenis) {
            JenisCuti::updateOrCreate(
                ['kode' => $jenis['kode']],
                $jenis
            );
        }
    }
}
