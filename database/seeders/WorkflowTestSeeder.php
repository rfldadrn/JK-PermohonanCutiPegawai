<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use App\Models\Opd;
use App\Models\UnitKerja;
use App\Models\JenisCuti;
use App\Models\RiwayatCuti;
use Illuminate\Support\Facades\Hash;

class WorkflowTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seeder ini membuat 3 akun untuk testing workflow:
     * 1. Budi Santoso (Pegawai PNS) - yang akan mengajukan cuti
     * 2. Andi Wijaya (Atasan) - yang akan menyetujui sebagai atasan
     * 3. Siti Nurhaliza (Pejabat) - yang akan menyetujui sebagai pejabat berwenang
     */
    public function run(): void
    {
        // Ambil OPD dan Unit Kerja pertama (atau buat jika tidak ada)
        $opd = Opd::firstOrCreate(
            ['kode' => 'OPD-TEST'],
            ['nama' => 'OPD Testing Workflow']
        );

        $unitKerja = UnitKerja::firstOrCreate(
            ['kode' => 'UNIT-TEST', 'opd_id' => $opd->id],
            ['nama' => 'Unit Testing Workflow']
        );

        $jenisCutiTahunan = JenisCuti::where('nama', 'Cuti Tahunan')->first();

        // 1. Buat akun PEJABAT (Pejabat Berwenang)
        $pejabat = Pegawai::updateOrCreate(
            ['nip' => '199001012020121001'],
            [
                'nama' => 'Siti Nurhaliza, S.Sos., M.Si',
                'email' => 'siti.nurhaliza@pemkotpadang.go.id',
                'password' => Hash::make('password'),
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Padang',
                'tanggal_lahir' => '1990-01-01',
                'agama' => 'Islam',
                'status_kawin' => 'Menikah',
                'alamat' => 'Jl. Khatib Sulaiman No. 25, Padang',
                'no_hp' => '081234567890',
                'jenis_kepegawaian' => 'PNS',
                'golongan' => 'IV/b',
                'jabatan_nama' => 'Kepala Bidang Kepegawaian',
                'unit_kerja_id' => $unitKerja->id,
                'mk_tahun' => 15,
                'mk_bulan' => 3,
                'tmt_pns' => '2008-01-01',
            ]
        );
        
        if (!$pejabat->hasRole('pejabat')) {
            $pejabat->assignRole('pejabat');
        }

        if ($jenisCutiTahunan) {
            RiwayatCuti::updateOrCreate(
                [
                    'pegawai_id' => $pejabat->id,
                    'jenis_cuti_id' => $jenisCutiTahunan->id,
                    'tahun' => date('Y')
                ],
                [
                    'hak_cuti' => 12,
                    'terpakai' => 0
                ]
            );
        }

        echo "✓ Pejabat: {$pejabat->email}\n";

        // 2. Buat akun ATASAN
        $atasan = Pegawai::updateOrCreate(
            ['nip' => '198505052015031002'],
            [
                'nama' => 'Andi Wijaya, S.T., M.T',
                'email' => 'andi.wijaya@pemkotpadang.go.id',
                'password' => Hash::make('password'),
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Bukittinggi',
                'tanggal_lahir' => '1985-05-05',
                'agama' => 'Islam',
                'status_kawin' => 'Menikah',
                'alamat' => 'Jl. Prof. M. Yamin No. 45, Padang',
                'no_hp' => '081234567891',
                'jenis_kepegawaian' => 'PNS',
                'golongan' => 'III/d',
                'jabatan_nama' => 'Kepala Sub Bagian Umum',
                'unit_kerja_id' => $unitKerja->id,
                'mk_tahun' => 10,
                'mk_bulan' => 8,
                'tmt_pns' => '2015-03-01',
            ]
        );
        
        if (!$atasan->hasRole('atasan')) {
            $atasan->assignRole('atasan');
        }

        if ($jenisCutiTahunan) {
            RiwayatCuti::updateOrCreate(
                [
                    'pegawai_id' => $atasan->id,
                    'jenis_cuti_id' => $jenisCutiTahunan->id,
                    'tahun' => date('Y')
                ],
                [
                    'hak_cuti' => 12,
                    'terpakai' => 2
                ]
            );
        }

        echo "✓ Atasan: {$atasan->email}\n";

        // 3. Buat akun PEGAWAI PNS
        $pegawai = Pegawai::updateOrCreate(
            ['nip' => '199207122020121003'],
            [
                'nama' => 'Budi Santoso, S.Kom',
                'email' => 'budi.santoso@pemkotpadang.go.id',
                'password' => Hash::make('password'),
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Padang',
                'tanggal_lahir' => '1992-07-12',
                'agama' => 'Islam',
                'status_kawin' => 'Menikah',
                'alamat' => 'Jl. Veteran No. 12, Padang',
                'no_hp' => '081234567892',
                'jenis_kepegawaian' => 'PNS',
                'golongan' => 'III/a',
                'jabatan_nama' => 'Analis Sistem Informasi',
                'unit_kerja_id' => $unitKerja->id,
                'atasan_id' => $atasan->id,
                'pejabat_berwenang_id' => $pejabat->id,
                'mk_tahun' => 5,
                'mk_bulan' => 6,
                'tmt_pns' => '2020-12-01',
            ]
        );
        
        if (!$pegawai->hasRole('pegawai')) {
            $pegawai->assignRole('pegawai');
        }

        if ($jenisCutiTahunan) {
            RiwayatCuti::updateOrCreate(
                [
                    'pegawai_id' => $pegawai->id,
                    'jenis_cuti_id' => $jenisCutiTahunan->id,
                    'tahun' => date('Y')
                ],
                [
                    'hak_cuti' => 12,
                    'terpakai' => 0
                ]
            );
        }

        echo "✓ Pegawai: {$pegawai->email}\n\n";

        echo "=== AKUN TESTING WORKFLOW ===\n\n";
        echo "1. PEGAWAI: budi.santoso@pemkotpadang.go.id | password\n";
        echo "2. ATASAN: andi.wijaya@pemkotpadang.go.id | password\n";
        echo "3. PEJABAT: siti.nurhaliza@pemkotpadang.go.id | password\n\n";
        echo "Workflow: Pegawai ajukan → Atasan setujui → Pejabat setujui\n";
    }
}
