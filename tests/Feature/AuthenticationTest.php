<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Pegawai;
use App\Models\Opd;
use App\Models\UnitKerja;
use App\Models\JenisCuti;
use App\Models\PermohonanCuti;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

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
        
        // Create test pegawai
        $this->pegawai = Pegawai::create([
            'nip' => '199001012015031001',
            'nama' => 'Test User',
            'email' => 'test@test.com',
            'password' => Hash::make('199001012015031001'),
            'jenis_kelamin' => 'L',
            'jenis_kepegawaian' => 'PNS',
            'unit_kerja_id' => $unitKerja->kode,
            'opd_id' => $opd->kode,
            'is_active' => true,
            'force_change_password' => false,
        ]);
    }

    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        $response = $this->post('/login', [
            'nip' => '199001012015031001',
            'password' => '199001012015031001',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/');
    }

    public function test_users_can_not_authenticate_with_invalid_password()
    {
        $response = $this->post('/login', [
            'nip' => '199001012015031001',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }
}
