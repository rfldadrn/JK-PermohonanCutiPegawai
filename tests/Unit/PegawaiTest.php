<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Pegawai;
use App\Models\Opd;
use App\Models\UnitKerja;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PegawaiTest extends TestCase
{
    use RefreshDatabase;

    public function test_pegawai_has_nama_lengkap_attribute()
    {
        $opd = Opd::create(['kode' => 'OPD001', 'nama' => 'Dinas Test']);
        $unitKerja = UnitKerja::create(['kode' => 'UK001', 'nama' => 'Unit Test', 'opd_id' => $opd->kode]);
        
        $pegawai = Pegawai::create([
            'nip' => '199001012015031001',
            'nama' => 'John Doe',
            'gelar_depan' => 'Dr.',
            'gelar_belakang' => 'M.Eng',
            'email' => 'test@test.com',
            'password' => 'password',
            'jenis_kelamin' => 'L',
            'jenis_kepegawaian' => 'PNS',
            'unit_kerja_id' => $unitKerja->kode,
            'opd_id' => $opd->kode,
            'is_active' => true,
        ]);

        $this->assertEquals('Dr. John Doe, M.Eng', $pegawai->nama_lengkap);
    }

    public function test_pegawai_belongs_to_opd()
    {
        $opd = Opd::create(['kode' => 'OPD001', 'nama' => 'Dinas Test']);
        $unitKerja = UnitKerja::create(['kode' => 'UK001', 'nama' => 'Unit Test', 'opd_id' => $opd->kode]);
        
        $pegawai = Pegawai::create([
            'nip' => '199001012015031001',
            'nama' => 'John Doe',
            'email' => 'test@test.com',
            'password' => 'password',
            'jenis_kelamin' => 'L',
            'jenis_kepegawaian' => 'PNS',
            'unit_kerja_id' => $unitKerja->kode,
            'opd_id' => $opd->kode,
            'is_active' => true,
        ]);

        $this->assertInstanceOf(Opd::class, $pegawai->opd);
        $this->assertEquals('Dinas Test', $pegawai->opd->nama);
    }

    public function test_pegawai_belongs_to_unit_kerja()
    {
        $opd = Opd::create(['kode' => 'OPD001', 'nama' => 'Dinas Test']);
        $unitKerja = UnitKerja::create(['kode' => 'UK001', 'nama' => 'Unit Test', 'opd_id' => $opd->kode]);
        
        $pegawai = Pegawai::create([
            'nip' => '199001012015031001',
            'nama' => 'John Doe',
            'email' => 'test@test.com',
            'password' => 'password',
            'jenis_kelamin' => 'L',
            'jenis_kepegawaian' => 'PNS',
            'unit_kerja_id' => $unitKerja->kode,
            'opd_id' => $opd->kode,
            'is_active' => true,
        ]);

        $this->assertInstanceOf(UnitKerja::class, $pegawai->unitKerja);
        $this->assertEquals('Unit Test', $pegawai->unitKerja->nama);
    }
}
