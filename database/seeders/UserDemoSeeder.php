<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use App\Models\Opd;
use App\Models\UnitKerja;
use Illuminate\Support\Facades\Hash;

class UserDemoSeeder extends Seeder
{
    /**
     * Seed user demo untuk testing
     */
    public function run(): void
    {

        // Buat OPD demo
        $opdBkd = Opd::updateOrCreate(
            ['kode' => 'OPD001'],
            ['nama' => 'Badan Kepegawaian Daerah']
        );

        $opdDisdik = Opd::updateOrCreate(
            ['kode' => 'OPD002'],
            ['nama' => 'Dinas Pendidikan']
        );

        // Buat Unit Kerja demo
        $unitKepegawaian = UnitKerja::updateOrCreate(
            ['kode' => 'UNIT001'],
            ['nama' => 'Sub Bagian Kepegawaian', 'opd_id' => $opdBkd->id]
        );

        $unitDikdas = UnitKerja::updateOrCreate(
            ['kode' => 'UNIT002'],
            ['nama' => 'Bidang Pendidikan Dasar', 'opd_id' => $opdDisdik->id]
        );

        // 1. Super Admin
        $superAdmin = Pegawai::updateOrCreate(
            ['nip' => '199001012015031001'],
            [
                'nama' => 'Admin System',
                'jenis_kelamin' => 'L',
                'email' => 'admin@pemkotpadang.go.id',
                'no_hp' => '081234567890',
                'jenis_kepegawaian' => 'PNS',
                'mk_tahun' => 10,
                'golongan' => 'III/d',
                'jabatan_nama' => 'Administrator Sistem',
                'jenis_jabatan' => 'FUNGSIONAL',
                'unit_kerja_id' => $unitKepegawaian->id,
                'opd_id' => $opdBkd->id,
                'password' => Hash::make('199001012015031001'),
                'is_active' => true,
                'force_change_password' => false,
            ]
        );
        $superAdmin->assignRole('super-admin');

        // 2. Admin Kepegawaian
        $admin = Pegawai::updateOrCreate(
            ['nip' => '199002022015032001'],
            [
                'nama' => 'Siti Aminah',
                'jenis_kelamin' => 'P',
                'email' => 'kepegawaian@pemkotpadang.go.id',
                'no_hp' => '081234567891',
                'jenis_kepegawaian' => 'PNS',
                'mk_tahun' => 8,
                'golongan' => 'III/c',
                'jabatan_nama' => 'Staf Kepegawaian',
                'jenis_jabatan' => 'FUNGSIONAL',
                'unit_kerja_id' => $unitKepegawaian->id,
                'opd_id' => $opdBkd->id,
                'password' => Hash::make('199002022015032001'),
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        // 3. Pejabat (Kepala Dinas)
        $pejabat = Pegawai::updateOrCreate(
            ['nip' => '197505152000031001'],
            [
                'nama' => 'Dr. Budi Santoso, M.Pd',
                'gelar_depan' => 'Dr.',
                'gelar_belakang' => 'M.Pd',
                'jenis_kelamin' => 'L',
                'email' => 'kepala.disdik@pemkotpadang.go.id',
                'no_hp' => '081234567892',
                'jenis_kepegawaian' => 'PNS',
                'mk_tahun' => 25,
                'golongan' => 'IV/b',
                'jabatan_nama' => 'Kepala Dinas Pendidikan',
                'jenis_jabatan' => 'STRUKTURAL',
                'eselon_level' => 'II',
                'unit_kerja_id' => $unitDikdas->id,
                'opd_id' => $opdDisdik->id,
                'password' => Hash::make('197505152000031001'),
                'is_active' => true,
            ]
        );
        $pejabat->assignRole('pejabat');

        // 4. Atasan (Kepala Bidang)
        $atasan = Pegawai::updateOrCreate(
            ['nip' => '198008082005021001'],
            [
                'nama' => 'Ahmad Rizki, S.Pd, M.M',
                'gelar_belakang' => 'S.Pd, M.M',
                'jenis_kelamin' => 'L',
                'email' => 'kabid.dikdas@pemkotpadang.go.id',
                'no_hp' => '081234567893',
                'jenis_kepegawaian' => 'PNS',
                'mk_tahun' => 18,
                'golongan' => 'IV/a',
                'jabatan_nama' => 'Kepala Bidang Pendidikan Dasar',
                'jenis_jabatan' => 'STRUKTURAL',
                'eselon_level' => 'III',
                'unit_kerja_id' => $unitDikdas->id,
                'opd_id' => $opdDisdik->id,
                'pejabat_berwenang_id' => $pejabat->id,
                'password' => Hash::make('198008082005021001'),
                'is_active' => true,
            ]
        );
        $atasan->assignRole('atasan');

        // 5. Pegawai Biasa
        $pegawai = Pegawai::updateOrCreate(
            ['nip' => '199206152019032001'],
            [
                'nama' => 'Rina Marlina, S.Pd',
                'gelar_belakang' => 'S.Pd',
                'jenis_kelamin' => 'P',
                'email' => 'rina.marlina@pemkotpadang.go.id',
                'no_hp' => '081234567894',
                'jenis_kepegawaian' => 'PNS',
                'mk_tahun' => 6,
                'golongan' => 'III/b',
                'jabatan_nama' => 'Guru',
                'jenis_jabatan' => 'FUNGSIONAL',
                'unit_kerja_id' => $unitDikdas->id,
                'opd_id' => $opdDisdik->id,
                'atasan_id' => $atasan->id,
                'pejabat_berwenang_id' => $pejabat->id,
                'password' => Hash::make('199206152019032001'),
                'is_active' => true,
            ]
        );
        $pegawai->assignRole('pegawai');

        // 6. Pegawai PPPK
        $pegawaiPppk = Pegawai::updateOrCreate(
            ['nip' => '199801012021212001'],
            [
                'nama' => 'Dedi Kurniawan, S.Kom',
                'gelar_belakang' => 'S.Kom',
                'jenis_kelamin' => 'L',
                'email' => 'dedi.kurniawan@pemkotpadang.go.id',
                'no_hp' => '081234567895',
                'jenis_kepegawaian' => 'PPPK',
                'mk_tahun' => 3,
                'golongan' => 'IX',
                'jabatan_nama' => 'Analis TI',
                'jenis_jabatan' => 'FUNGSIONAL',
                'unit_kerja_id' => $unitDikdas->id,
                'opd_id' => $opdDisdik->id,
                'atasan_id' => $atasan->id,
                'pejabat_berwenang_id' => $pejabat->id,
                'password' => Hash::make('199801012021212001'),
                'is_active' => true,
            ]
        );
        $pegawaiPppk->assignRole('pegawai');

        $this->command->info('User demo berhasil dibuat:');
        $this->command->info('Super Admin: NIP 199001012015031001 / Password: 199001012015031001');
        $this->command->info('Admin: NIP 199002022015032001 / Password: 199002022015032001');
        $this->command->info('Pejabat: NIP 197505152000031001 / Password: 197505152000031001');
        $this->command->info('Atasan: NIP 198008082005021001 / Password: 198008082005021001');
        $this->command->info('Pegawai PNS: NIP 199206152019032001 / Password: 199206152019032001');
        $this->command->info('Pegawai PPPK: NIP 199801012021212001 / Password: 199801012021212001');
    }
}
