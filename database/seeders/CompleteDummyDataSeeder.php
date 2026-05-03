<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use App\Models\PermohonanCuti;
use App\Models\Notifikasi;
use App\Models\RiwayatCuti;
use Carbon\Carbon;

class CompleteDummyDataSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Melengkapi data dummy untuk semua pegawai...');
        
        // 1. Fix role untuk Rifaldi Adrian (ID 7)
        $rifaldi = Pegawai::find(7);
        if ($rifaldi && !$rifaldi->hasAnyRole(['super-admin', 'admin', 'pejabat', 'atasan', 'pegawai'])) {
            $rifaldi->assignRole('pegawai');
            $this->command->info('✅ Role "pegawai" ditambahkan ke Rifaldi Adrian');
            
            // Set atasan dan pejabat
            $rifaldi->update([
                'atasan_id' => 4, // Ahmad Rizki
                'pejabat_berwenang_id' => 3, // Dr. Budi Santoso
            ]);
        }
        
        // 2. Tambah riwayat cuti untuk pegawai yang belum punya
        $pegawaiList = [
            ['id' => 4, 'status' => 'PNS'], // Ahmad Rizki (atasan)
            ['id' => 7, 'status' => 'PNS'], // Rifaldi Adrian
        ];
        
        foreach ($pegawaiList as $peg) {
            $existing = RiwayatCuti::where('pegawai_id', $peg['id'])
                ->where('tahun', date('Y'))
                ->exists();
                
            if (!$existing) {
                // Tahunan
                RiwayatCuti::create([
                    'pegawai_id' => $peg['id'],
                    'jenis_cuti_id' => 1, // Cuti Tahunan
                    'tahun' => date('Y'),
                    'hak_cuti' => 12,
                    'terpakai' => 0,
                ]);
                
                // Sakit (jika PNS)
                if ($peg['status'] === 'PNS') {
                    RiwayatCuti::create([
                        'pegawai_id' => $peg['id'],
                        'jenis_cuti_id' => 2, // Cuti Sakit
                        'tahun' => date('Y'),
                        'hak_cuti' => 30,
                        'terpakai' => 0,
                    ]);
                }
                
                $this->command->info("✅ Riwayat cuti dibuat untuk pegawai ID {$peg['id']}");
            }
        }
        
        // 3. Tambah permohonan cuti untuk variasi data
        $newPermohonan = [
            // Permohonan dari Rifaldi Adrian (pegawai ID 7)
            [
                'pegawai_id' => 7,
                'jenis_cuti_id' => 1, // Tahunan
                'tanggal_mulai' => Carbon::now()->addDays(15)->format('Y-m-d'),
                'tanggal_selesai' => Carbon::now()->addDays(18)->format('Y-m-d'),
                'jumlah_hari' => 3,
                'keperluan' => 'Liburan keluarga',
                'status' => 'MENUNGGU_ATASAN',
                'atasan_id' => 4,
                'pejabat_id' => 3,
            ],
            // Permohonan dari Ahmad Rizki (atasan, pegawai ID 4) - untuk test approval dari atasan lain
            [
                'pegawai_id' => 4,
                'jenis_cuti_id' => 1,
                'tanggal_mulai' => Carbon::now()->addDays(20)->format('Y-m-d'),
                'tanggal_selesai' => Carbon::now()->addDays(22)->format('Y-m-d'),
                'jumlah_hari' => 2,
                'keperluan' => 'Keperluan keluarga',
                'status' => 'MENUNGGU_PEJABAT', // Atasan approve sendiri, perlu pejabat
                'atasan_id' => 4,
                'pejabat_id' => 3,
            ],
        ];
        
        foreach ($newPermohonan as $data) {
            // Generate nomor permohonan
            $jenisCuti = \App\Models\JenisCuti::find($data['jenis_cuti_id']);
            $data['nomor_permohonan'] = PermohonanCuti::generateNomorPermohonan($jenisCuti->kode);
            
            PermohonanCuti::create($data);
        }
        
        $this->command->info('✅ 2 permohonan cuti baru ditambahkan');
        
        // 4. Tambah notifikasi untuk role yang belum punya
        $newNotifikasi = [
            // Notifikasi untuk Rifaldi Adrian (pegawai)
            [
                'user_id' => 7,
                'permohonan_id' => 6, // permohonan Rifaldi
                'judul' => 'Permohonan Cuti Diterima',
                'pesan' => 'Permohonan cuti Anda telah diterima dan menunggu approval atasan',
                'is_read' => false,
                'created_at' => Carbon::now(),
            ],
            // Notifikasi untuk super-admin
            [
                'user_id' => 1, // Admin System
                'permohonan_id' => 7, // permohonan Ahmad
                'judul' => 'Permohonan Cuti Disetujui',
                'pesan' => 'Permohonan cuti Ahmad Rizki telah disetujui dan perlu diproses',
                'is_read' => false,
                'created_at' => Carbon::now(),
            ],
            // Notifikasi untuk pejabat (Dr. Budi) tentang permohonan baru
            [
                'user_id' => 3,
                'permohonan_id' => 7,
                'judul' => 'Permohonan Menunggu Approval',
                'pesan' => 'Permohonan cuti dari Ahmad Rizki menunggu persetujuan Anda',
                'is_read' => false,
                'created_at' => Carbon::now(),
            ],
            // Notifikasi untuk atasan (Ahmad) tentang permohonan Rifaldi
            [
                'user_id' => 4,
                'permohonan_id' => 6,
                'judul' => 'Permohonan Cuti Baru',
                'pesan' => 'Rifaldi Adrian mengajukan permohonan cuti yang memerlukan persetujuan Anda',
                'is_read' => false,
                'created_at' => Carbon::now(),
            ],
        ];
        
        foreach ($newNotifikasi as $data) {
            Notifikasi::create($data);
        }
        
        $this->command->info('✅ 4 notifikasi baru ditambahkan');
        
        // Summary
        $this->command->newLine();
        $this->command->info('📊 RINGKASAN DATA SETELAH UPDATE:');
        $this->command->line('- Total Pegawai: ' . Pegawai::count());
        $this->command->line('- Total Permohonan Cuti: ' . PermohonanCuti::count());
        $this->command->line('- Total Notifikasi: ' . Notifikasi::count());
        $this->command->line('- Total Riwayat Cuti: ' . RiwayatCuti::count());
        
        $this->command->newLine();
        $this->command->info('✅ Data dummy lengkap berhasil dibuat!');
        $this->command->line('');
        $this->command->line('📝 Login credentials untuk testing:');
        $this->command->line('- Super Admin: 199001012015031001 / password');
        $this->command->line('- Admin: 199002022015032001 / password');
        $this->command->line('- Pejabat: 197505152000031001 / password');
        $this->command->line('- Atasan: 198008082005021001 / password');
        $this->command->line('- Pegawai 1: 199206152019032001 / password');
        $this->command->line('- Pegawai 2: 199801012021212001 / password');
        $this->command->line('- Pegawai 3: 137102250599000001 / password');
    }
}
