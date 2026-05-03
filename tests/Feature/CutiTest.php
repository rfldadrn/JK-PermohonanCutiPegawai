<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Pegawai;
use App\Models\Opd;
use App\Models\UnitKerja;
use App\Models\JenisCuti;
use App\Models\PermohonanCuti;
use App\Models\RiwayatCuti;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class CutiTest extends TestCase
{
    use RefreshDatabase;

    protected $pegawai;
    protected $jenisCuti;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create OPD
        $opd = Opd::create([
            'kode' => 'OPD001',
            'nama' => 'Dinas Pendidikan'
        ]);
        
        // Create Unit Kerja
        $unitKerja = UnitKerja::create([
            'kode' => 'UK001',
            'nama' => 'Bidang Pendidikan Dasar',
            'opd_id' => $opd->kode
        ]);
        
        // Create jenis cuti
        $this->jenisCuti = JenisCuti::create([
            'kode' => 'CT',
            'nama' => 'Cuti Tahunan',
            'max_hari' => 12,
            'hak_pns' => true,
            'hak_pppk' => true,
            'butuh_dokumen' => false,
        ]);
        
        // Create test pegawai
        $this->pegawai = Pegawai::create([
            'nip' => '199001012015031001',
            'nama' => 'Test User',
            'email' => 'test@test.com',
            'password' => Hash::make('password'),
            'jenis_kelamin' => 'L',
            'jenis_kepegawaian' => 'PNS',
            'unit_kerja_id' => $unitKerja->kode,
            'opd_id' => $opd->kode,
            'is_active' => true,
            'force_change_password' => false,
        ]);
        
        // Create riwayat cuti
        RiwayatCuti::create([
            'pegawai_id' => $this->pegawai->id,
            'jenis_cuti_id' => $this->jenisCuti->id,
            'tahun' => date('Y'),
            'hak_cuti' => 12,
            'terpakai' => 0,
        ]);
    }

    public function test_pegawai_can_access_cuti_index()
    {
        $response = $this->actingAs($this->pegawai)->get('/cuti');
        $response->assertStatus(200);
    }

    public function test_pegawai_can_see_create_cuti_form()
    {
        $response = $this->actingAs($this->pegawai)->get('/cuti/create');
        $response->assertStatus(200);
    }

    public function test_pegawai_has_correct_quota()
    {
        $sisa = $this->pegawai->getSisaCuti($this->jenisCuti->id, date('Y'));
        $this->assertEquals(12, $sisa);
    }
}
