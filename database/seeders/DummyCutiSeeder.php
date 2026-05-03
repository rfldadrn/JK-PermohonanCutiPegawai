<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use App\Models\JenisCuti;
use App\Models\PermohonanCuti;
use App\Models\RiwayatCuti;
use App\Models\Notifikasi;
use Carbon\Carbon;

class DummyCutiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get pegawai
        $pegawaiPns = Pegawai::where('nip', '199206152019032001')->first();
        $pegawaiPppk = Pegawai::where('nip', '199801012021212001')->first();
        $atasan = Pegawai::where('nip', '198008082005021001')->first();
        $pejabat = Pegawai::where('nip', '197505152000031001')->first();
        $admin = Pegawai::where('nip', '199002022015032001')->first();

        if (!$pegawaiPns || !$atasan || !$pejabat) {
            $this->command->error('Pegawai tidak ditemukan. Jalankan UserSeeder terlebih dahulu.');
            return;
        }

        // Get jenis cuti
        $cutiTahunan = JenisCuti::where('kode', 'CT')->first();
        $cutiSakit = JenisCuti::where('kode', 'CS')->first();
        $cutiAlasanPenting = JenisCuti::where('kode', 'CAP')->first();

        $tahun = date('Y');

        // === SCENARIO 1: Permohonan MENUNGGU_ATASAN ===
        $permohonan1 = PermohonanCuti::create([
            'nomor_permohonan' => 'CT/' . $tahun . '/001',
            'pegawai_id' => $pegawaiPns->id,
            'jenis_cuti_id' => $cutiTahunan->id,
            'tanggal_mulai' => Carbon::now()->addDays(7),
            'tanggal_selesai' => Carbon::now()->addDays(11), // 5 hari kerja
            'jumlah_hari' => 5,
            'keperluan' => 'Liburan keluarga ke Bukittinggi dan sekitarnya',
            'alamat_cuti' => 'Jl. Panorama No. 45, Bukittinggi',
            'no_telp_cuti' => '081234567890',
            'status' => PermohonanCuti::STATUS_MENUNGGU_ATASAN,
            'atasan_id' => $atasan->id,
            'pejabat_id' => $pejabat->id,
            'created_at' => Carbon::now()->subHours(2),
        ]);

        // Notifikasi untuk atasan
        Notifikasi::create([
            'user_id' => $atasan->id,
            'permohonan_id' => $permohonan1->id,
            'judul' => 'Permohonan Cuti Baru',
            'pesan' => sprintf(
                '%s mengajukan %s dari %s sampai %s (%d hari). Silakan tinjau dan berikan persetujuan.',
                $pegawaiPns->nama_lengkap,
                $cutiTahunan->nama,
                $permohonan1->tanggal_mulai->format('d/m/Y'),
                $permohonan1->tanggal_selesai->format('d/m/Y'),
                $permohonan1->jumlah_hari
            ),
            'is_read' => false,
            'created_at' => Carbon::now()->subHours(2),
        ]);

        // === SCENARIO 2: Permohonan MENUNGGU_PEJABAT ===
        $permohonan2 = PermohonanCuti::create([
            'nomor_permohonan' => 'CT/' . $tahun . '/002',
            'pegawai_id' => $pegawaiPns->id,
            'jenis_cuti_id' => $cutiTahunan->id,
            'tanggal_mulai' => Carbon::now()->addDays(14),
            'tanggal_selesai' => Carbon::now()->addDays(16), // 3 hari kerja
            'jumlah_hari' => 3,
            'keperluan' => 'Menghadiri acara keluarga di Jakarta',
            'alamat_cuti' => 'Jl. Sudirman No. 123, Jakarta Selatan',
            'no_telp_cuti' => '081234567890',
            'status' => PermohonanCuti::STATUS_MENUNGGU_PEJABAT,
            'atasan_id' => $atasan->id,
            'pejabat_id' => $pejabat->id,
            'tgl_persetujuan_atasan' => Carbon::now()->subHours(3),
            'created_at' => Carbon::now()->subHours(5),
        ]);

        // Notifikasi untuk pejabat
        Notifikasi::create([
            'user_id' => $pejabat->id,
            'permohonan_id' => $permohonan2->id,
            'judul' => 'Permohonan Cuti Disetujui Atasan',
            'pesan' => sprintf(
                'Permohonan %s dari %s telah disetujui oleh atasan langsung. Silakan tinjau untuk persetujuan final.',
                $cutiTahunan->nama,
                $pegawaiPns->nama_lengkap
            ),
            'is_read' => false,
            'created_at' => Carbon::now()->subHours(3),
        ]);

        // Notifikasi read untuk atasan
        Notifikasi::create([
            'user_id' => $atasan->id,
            'permohonan_id' => $permohonan2->id,
            'judul' => 'Permohonan Cuti Baru',
            'pesan' => 'Permohonan cuti telah Anda setujui dan diteruskan ke pejabat berwenang.',
            'is_read' => true,
            'created_at' => Carbon::now()->subHours(5),
        ]);

        // === SCENARIO 3: Permohonan DISETUJUI ===
        $permohonan3 = PermohonanCuti::create([
            'nomor_permohonan' => 'CS/' . $tahun . '/001',
            'pegawai_id' => $pegawaiPns->id,
            'jenis_cuti_id' => $cutiSakit->id,
            'tanggal_mulai' => Carbon::now()->subDays(2),
            'tanggal_selesai' => Carbon::now()->addDay(), // 2 hari kerja
            'jumlah_hari' => 2,
            'keperluan' => 'Sakit demam dan flu, istirahat di rumah',
            'alamat_cuti' => 'Jl. Veteran No. 88, Padang',
            'no_telp_cuti' => '081234567890',
            'dokumen_pendukung' => 'surat_dokter_sample.pdf',
            'status' => PermohonanCuti::STATUS_DISETUJUI,
            'atasan_id' => $atasan->id,
            'pejabat_id' => $pejabat->id,
            'tgl_persetujuan_atasan' => Carbon::now()->subDays(1)->subHours(5),
            'tgl_persetujuan_pejabat' => Carbon::now()->subDays(1)->subHours(2),
            'created_at' => Carbon::now()->subDays(3),
        ]);

        // Notifikasi untuk pegawai
        Notifikasi::create([
            'user_id' => $pegawaiPns->id,
            'permohonan_id' => $permohonan3->id,
            'judul' => 'Permohonan Cuti Disetujui',
            'pesan' => sprintf(
                'Selamat! Permohonan %s Anda dari %s sampai %s telah disetujui.',
                $cutiSakit->nama,
                $permohonan3->tanggal_mulai->format('d/m/Y'),
                $permohonan3->tanggal_selesai->format('d/m/Y')
            ),
            'is_read' => false,
            'created_at' => Carbon::now()->subDays(1)->subHours(2),
        ]);

        // Notifikasi untuk admin
        if ($admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'permohonan_id' => $permohonan3->id,
                'judul' => 'Permohonan Cuti Perlu Diproses',
                'pesan' => sprintf(
                    'Permohonan %s dari %s telah disetujui. Silakan cetak surat cuti.',
                    $cutiSakit->nama,
                    $pegawaiPns->nama_lengkap
                ),
                'is_read' => false,
                'created_at' => Carbon::now()->subDays(1)->subHours(2),
            ]);
        }

        // === SCENARIO 4: Permohonan DITOLAK ===
        $permohonan4 = PermohonanCuti::create([
            'nomor_permohonan' => 'CAP/' . $tahun . '/001',
            'pegawai_id' => $pegawaiPns->id,
            'jenis_cuti_id' => $cutiAlasanPenting->id,
            'tanggal_mulai' => Carbon::now()->addDays(3),
            'tanggal_selesai' => Carbon::now()->addDays(5),
            'jumlah_hari' => 3,
            'keperluan' => 'Keperluan mendesak keluarga',
            'alamat_cuti' => 'Jl. Pemuda No. 20, Padang',
            'no_telp_cuti' => '081234567890',
            'status' => PermohonanCuti::STATUS_DITOLAK,
            'catatan_penolakan' => 'Mohon maaf, tidak dapat disetujui karena bertepatan dengan periode penting pekerjaan. Silakan ajukan di waktu lain.',
            'atasan_id' => $atasan->id,
            'pejabat_id' => $pejabat->id,
            'created_at' => Carbon::now()->subDays(2),
        ]);

        // Notifikasi penolakan
        Notifikasi::create([
            'user_id' => $pegawaiPns->id,
            'permohonan_id' => $permohonan4->id,
            'judul' => 'Permohonan Cuti Ditolak',
            'pesan' => sprintf(
                'Permohonan %s Anda dari %s sampai %s ditolak oleh Atasan. Alasan: %s',
                $cutiAlasanPenting->nama,
                $permohonan4->tanggal_mulai->format('d/m/Y'),
                $permohonan4->tanggal_selesai->format('d/m/Y'),
                $permohonan4->catatan_penolakan
            ),
            'is_read' => false,
            'created_at' => Carbon::now()->subDays(2),
        ]);

        // === Scenario 5: Permohonan PPPK (jika ada) ===
        if ($pegawaiPppk) {
            $permohonan5 = PermohonanCuti::create([
                'nomor_permohonan' => 'CT/' . $tahun . '/003',
                'pegawai_id' => $pegawaiPppk->id,
                'jenis_cuti_id' => $cutiTahunan->id,
                'tanggal_mulai' => Carbon::now()->addDays(21),
                'tanggal_selesai' => Carbon::now()->addDays(23),
                'jumlah_hari' => 3,
                'keperluan' => 'Mudik lebaran',
                'alamat_cuti' => 'Kampung halaman, Solok',
                'no_telp_cuti' => '081298765432',
                'status' => PermohonanCuti::STATUS_MENUNGGU_ATASAN,
                'atasan_id' => $atasan->id,
                'pejabat_id' => $pejabat->id,
                'created_at' => Carbon::now()->subHours(1),
            ]);

            Notifikasi::create([
                'user_id' => $atasan->id,
                'permohonan_id' => $permohonan5->id,
                'judul' => 'Permohonan Cuti Baru',
                'pesan' => sprintf(
                    '%s (PPPK) mengajukan %s dari %s sampai %s (%d hari). Silakan tinjau dan berikan persetujuan.',
                    $pegawaiPppk->nama_lengkap,
                    $cutiTahunan->nama,
                    $permohonan5->tanggal_mulai->format('d/m/Y'),
                    $permohonan5->tanggal_selesai->format('d/m/Y'),
                    $permohonan5->jumlah_hari
                ),
                'is_read' => false,
                'created_at' => Carbon::now()->subHours(1),
            ]);
        }

        // === Update Riwayat Cuti (untuk permohonan yang disetujui) ===
        // Buat atau update riwayat cuti untuk pegawai PNS
        $riwayatCutiTahunan = RiwayatCuti::firstOrCreate(
            [
                'pegawai_id' => $pegawaiPns->id,
                'jenis_cuti_id' => $cutiTahunan->id,
                'tahun' => $tahun,
            ],
            [
                'hak_cuti' => 12, // Default cuti tahunan PNS
                'terpakai' => 0,
            ]
        );

        $riwayatCutiSakit = RiwayatCuti::firstOrCreate(
            [
                'pegawai_id' => $pegawaiPns->id,
                'jenis_cuti_id' => $cutiSakit->id,
                'tahun' => $tahun,
            ],
            [
                'hak_cuti' => 30, // Cuti sakit biasanya unlimited, tapi set 30 untuk display
                'terpakai' => 2, // Sudah pakai 2 hari (permohonan3)
            ]
        );

        // Tambah terpakai untuk cuti sakit yang sudah disetujui
        $riwayatCutiSakit->increment('terpakai', 2);

        if ($pegawaiPppk) {
            RiwayatCuti::firstOrCreate(
                [
                    'pegawai_id' => $pegawaiPppk->id,
                    'jenis_cuti_id' => $cutiTahunan->id,
                    'tahun' => $tahun,
                ],
                [
                    'hak_cuti' => 12, // Default cuti tahunan PPPK
                    'terpakai' => 0,
                ]
            );
        }

        $this->command->info('✅ Dummy data berhasil dibuat:');
        $this->command->info('   - 5 permohonan cuti dengan berbagai status');
        $this->command->info('   - 7+ notifikasi untuk testing');
        $this->command->info('   - Riwayat cuti untuk pegawai');
        $this->command->line('');
        $this->command->info('📊 Status Permohonan:');
        $this->command->info('   - MENUNGGU_ATASAN: 2 permohonan');
        $this->command->info('   - MENUNGGU_PEJABAT: 1 permohonan');
        $this->command->info('   - DISETUJUI: 1 permohonan');
        $this->command->info('   - DITOLAK: 1 permohonan');
    }
}
