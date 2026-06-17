<?php

namespace App\Services;

use App\Models\Pegawai;
use App\Models\JenisCuti;
use App\Models\HariLibur;
use App\Models\RiwayatCuti;
use App\Models\PermohonanCuti;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class CutiService
{
    /**
     * Hitung jumlah hari kerja antara dua tanggal
     * Exclude Sabtu, Minggu, dan hari libur nasional/cuti bersama
     * 
     * Contoh: 18 Mei - 21 Mei = 4 hari (18, 19, 20, 21)
     *         19 Mei - 20 Mei = 2 hari (19, 20)
     */
    public function hitungHariKerja(string $tanggalMulai, string $tanggalSelesai): int
    {
        $mulai = Carbon::parse($tanggalMulai);
        $selesai = Carbon::parse($tanggalSelesai);
        
        if ($mulai->gt($selesai)) {
            return 0;
        }

        // Get hari libur dalam range
        $hariLibur = HariLibur::getHariLiburInRange($tanggalMulai, $tanggalSelesai);
        
        $jumlahHariKerja = 0;
        $period = CarbonPeriod::create($mulai, $selesai);
        
        foreach ($period as $date) {
            // Skip Sabtu (6) dan Minggu (0)
            if ($date->dayOfWeek === Carbon::SATURDAY || $date->dayOfWeek === Carbon::SUNDAY) {
                continue;
            }
            
            // Skip hari libur
            if (in_array($date->format('Y-m-d'), $hariLibur)) {
                continue;
            }
            
            $jumlahHariKerja++;
        }
        
        return $jumlahHariKerja;
    }
    
    /**
     * Validasi apakah tanggal adalah hari libur (weekend atau libur nasional)
     */
    public function isHariLibur(string $tanggal): array
    {
        $date = Carbon::parse($tanggal);
        
        // Cek weekend
        if ($date->dayOfWeek === Carbon::SATURDAY) {
            return [
                'is_libur' => true,
                'keterangan' => 'Sabtu (Weekend)'
            ];
        }
        
        if ($date->dayOfWeek === Carbon::SUNDAY) {
            return [
                'is_libur' => true,
                'keterangan' => 'Minggu (Weekend)'
            ];
        }
        
        // Cek hari libur nasional
        $hariLibur = HariLibur::where('tanggal', $tanggal)->first();
        if ($hariLibur) {
            return [
                'is_libur' => true,
                'keterangan' => $hariLibur->nama
            ];
        }
        
        return [
            'is_libur' => false,
            'keterangan' => ''
        ];
    }

    /**
     * Validasi hak cuti pegawai
     * Return array [success => bool, message => string, sisa_cuti => int]
     */
    public function validasiHakCuti(Pegawai $pegawai, int $jenisCutiId, int $jumlahHari): array
    {
        $jenisCuti = JenisCuti::find($jenisCutiId);
        
        if (!$jenisCuti) {
            return [
                'success' => false,
                'message' => 'Jenis cuti tidak ditemukan.',
                'sisa_cuti' => 0,
            ];
        }

        // Cek apakah jenis cuti berlaku untuk jenis kepegawaian pegawai
        if ($pegawai->jenis_kepegawaian === 'PNS' && !$jenisCuti->hak_pns) {
            return [
                'success' => false,
                'message' => 'Jenis cuti ini tidak berlaku untuk PNS.',
                'sisa_cuti' => 0,
            ];
        }

        if ($pegawai->jenis_kepegawaian === 'PPPK' && !$jenisCuti->hak_pppk) {
            return [
                'success' => false,
                'message' => 'Jenis cuti ini tidak berlaku untuk PPPK.',
                'sisa_cuti' => 0,
            ];
        }

        $tahun = date('Y');
        
        // Get atau buat riwayat cuti untuk tahun ini
        $riwayat = RiwayatCuti::firstOrCreate(
            [
                'pegawai_id' => $pegawai->id,
                'jenis_cuti_id' => $jenisCutiId,
                'tahun' => $tahun,
            ],
            [
                'hak_cuti' => $jenisCuti->getQuotaForPegawai($pegawai, $tahun),
                'terpakai' => 0,
            ]
        );

        $sisaCuti = $riwayat->sisa;

        // Validasi sisa cuti mencukupi
        if ($sisaCuti < $jumlahHari) {
            return [
                'success' => false,
                'message' => "Sisa hak cuti Anda tidak mencukupi. Sisa: {$sisaCuti} hari, diminta: {$jumlahHari} hari.",
                'sisa_cuti' => $sisaCuti,
            ];
        }

        // Validasi max hari jika ada batasan
        if ($jenisCuti->max_hari && $jumlahHari > $jenisCuti->max_hari) {
            return [
                'success' => false,
                'message' => "Maksimal pengajuan {$jenisCuti->nama} adalah {$jenisCuti->max_hari} hari.",
                'sisa_cuti' => $sisaCuti,
            ];
        }

        return [
            'success' => true,
            'message' => 'Hak cuti mencukupi.',
            'sisa_cuti' => $sisaCuti,
        ];
    }

    /**
     * Validasi syarat khusus untuk jenis cuti tertentu
     */
    public function validasiSyaratKhusus(Pegawai $pegawai, int $jenisCutiId): array
    {
        $jenisCuti = JenisCuti::find($jenisCutiId);
        
        if (!$jenisCuti) {
            return [
                'success' => false,
                'message' => 'Jenis cuti tidak ditemukan.',
            ];
        }

        // Validasi Cuti Melahirkan - hanya untuk perempuan
        if ($jenisCuti->kode === 'CM' && $pegawai->jenis_kelamin !== 'P') {
            return [
                'success' => false,
                'message' => 'Cuti melahirkan hanya dapat diajukan oleh pegawai perempuan.',
            ];
        }

        // Validasi Cuti Besar - masa kerja minimal 6 tahun
        if ($jenisCuti->kode === 'CB' && $pegawai->mk_tahun < 6) {
            return [
                'success' => false,
                'message' => 'Cuti besar hanya dapat diajukan setelah memiliki masa kerja minimal 6 tahun berkelanjutan.',
            ];
        }

        // Validasi Cuti Tahunan - masa kerja minimal 1 tahun
        if ($jenisCuti->kode === 'CT' && $pegawai->mk_tahun < 1) {
            return [
                'success' => false,
                'message' => 'Cuti tahunan hanya dapat diajukan setelah memiliki masa kerja minimal 1 tahun.',
            ];
        }

        return [
            'success' => true,
            'message' => 'Syarat khusus terpenuhi.',
        ];
    }

    /**
     * Cek apakah pegawai memiliki permohonan cuti yang masih menunggu approval
     */
    public function hasPendingPermohonan(Pegawai $pegawai): bool
    {
        return PermohonanCuti::where('pegawai_id', $pegawai->id)
            ->whereIn('status', [
                PermohonanCuti::STATUS_MENUNGGU_ATASAN,
                PermohonanCuti::STATUS_MENUNGGU_PEJABAT,
            ])
            ->exists();
    }

    /**
     * Proses persetujuan cuti dan update saldo
     */
    public function prosesPersetujuan(PermohonanCuti $permohonan): array
    {
        if ($permohonan->status !== PermohonanCuti::STATUS_DISETUJUI) {
            return [
                'success' => false,
                'message' => 'Permohonan belum disetujui.',
            ];
        }

        $tahun = $permohonan->tanggal_mulai->year;
        
        $riwayat = RiwayatCuti::where('pegawai_id', $permohonan->pegawai_id)
            ->where('jenis_cuti_id', $permohonan->jenis_cuti_id)
            ->where('tahun', $tahun)
            ->first();

        if (!$riwayat) {
            return [
                'success' => false,
                'message' => 'Riwayat cuti tidak ditemukan.',
            ];
        }

        if ($riwayat->kurangiCuti($permohonan->jumlah_hari)) {
            return [
                'success' => true,
                'message' => 'Saldo cuti berhasil dikurangi.',
                'sisa_cuti' => $riwayat->sisa,
            ];
        }

        return [
            'success' => false,
            'message' => 'Gagal mengurangi saldo cuti.',
        ];
    }

    /**
     * Kembalikan saldo cuti jika permohonan dibatalkan/ditolak
     */
    public function kembalikanSaldo(PermohonanCuti $permohonan): array
    {
        // Hanya kembalikan jika sebelumnya sudah dipotong (status DISETUJUI yang dibatalkan)
        $tahun = $permohonan->tanggal_mulai->year;
        
        $riwayat = RiwayatCuti::where('pegawai_id', $permohonan->pegawai_id)
            ->where('jenis_cuti_id', $permohonan->jenis_cuti_id)
            ->where('tahun', $tahun)
            ->first();

        if (!$riwayat) {
            return [
                'success' => true,
                'message' => 'Tidak ada saldo yang perlu dikembalikan.',
            ];
        }

        if ($riwayat->kembalikanCuti($permohonan->jumlah_hari)) {
            return [
                'success' => true,
                'message' => 'Saldo cuti berhasil dikembalikan.',
                'sisa_cuti' => $riwayat->sisa,
            ];
        }

        return [
            'success' => false,
            'message' => 'Gagal mengembalikan saldo cuti.',
        ];
    }

    /**
     * Proses pengajuan cuti baru
     */
    public function ajukanCuti(array $data, Pegawai $pegawai): array
    {
        // Validasi hak cuti
        $validasiHak = $this->validasiHakCuti(
            $pegawai, 
            $data['jenis_cuti_id'], 
            $data['jumlah_hari']
        );

        if (!$validasiHak['success']) {
            return $validasiHak;
        }

        // Validasi syarat khusus
        $validasiSyarat = $this->validasiSyaratKhusus($pegawai, $data['jenis_cuti_id']);
        
        if (!$validasiSyarat['success']) {
            return $validasiSyarat;
        }

        // Cek apakah ada permohonan pending
        if ($this->hasPendingPermohonan($pegawai)) {
            return [
                'success' => false,
                'message' => 'Anda masih memiliki permohonan cuti yang sedang menunggu persetujuan.',
            ];
        }

        // Generate nomor permohonan
        $jenisCuti = JenisCuti::find($data['jenis_cuti_id']);
        $nomorPermohonan = PermohonanCuti::generateNomorPermohonan($jenisCuti->kode);

        // Buat permohonan cuti
        $permohonan = PermohonanCuti::create([
            'nomor_permohonan' => $nomorPermohonan,
            'pegawai_id' => $pegawai->id,
            'jenis_cuti_id' => $data['jenis_cuti_id'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'jumlah_hari' => $data['jumlah_hari'],
            'keperluan' => $data['keperluan'],
            'alamat_cuti' => $data['alamat_cuti'] ?? null,
            'no_telp_cuti' => $data['no_telp_cuti'] ?? null,
            'dokumen_pendukung' => $data['dokumen_pendukung'] ?? null,
            'status' => PermohonanCuti::STATUS_MENUNGGU_ATASAN,
            'atasan_id' => $pegawai->atasan_id,
            'pejabat_id' => $pegawai->pejabat_berwenang_id,
        ]);

        // Kirim notifikasi ke atasan
        app(NotifikasiService::class)->notifikasiPengajuanBaru($permohonan);

        return [
            'success' => true,
            'message' => 'Permohonan cuti berhasil diajukan.',
            'permohonan' => $permohonan,
        ];
    }

    /**
     * Setujui permohonan cuti (untuk atasan atau pejabat)
     */
    public function setujuiPermohonan(int $permohonanId, Pegawai $approver, ?string $catatan = null): array
    {
        $permohonan = PermohonanCuti::findOrFail($permohonanId);

        // Cek apakah approver adalah atasan
        if ($permohonan->atasan_id == $approver->id && 
            $permohonan->status == PermohonanCuti::STATUS_MENUNGGU_ATASAN) {
            
            $permohonan->update([
                'status' => PermohonanCuti::STATUS_MENUNGGU_PEJABAT,
                'tgl_persetujuan_atasan' => now(),
                'catatan_atasan' => $catatan,
            ]);

            // Kirim notifikasi ke pejabat
            app(NotifikasiService::class)->notifikasiPersetujuanAtasan($permohonan);

            return [
                'success' => true,
                'message' => 'Permohonan disetujui dan diteruskan ke pejabat berwenang.',
            ];
        }

        // Cek apakah approver adalah pejabat
        if ($permohonan->pejabat_id == $approver->id && 
            $permohonan->status == PermohonanCuti::STATUS_MENUNGGU_PEJABAT) {
            
            $permohonan->update([
                'status' => PermohonanCuti::STATUS_DISETUJUI,
                'tgl_persetujuan_pejabat' => now(),
                'catatan_pejabat' => $catatan,
            ]);

            // Potong saldo cuti
            $this->prosesPersetujuan($permohonan);

            // Kirim notifikasi ke pegawai dan admin
            app(NotifikasiService::class)->notifikasiPersetujuanPejabat($permohonan);

            return [
                'success' => true,
                'message' => 'Permohonan disetujui dan saldo cuti telah dikurangi.',
            ];
        }

        return [
            'success' => false,
            'message' => 'Anda tidak memiliki wewenang untuk menyetujui permohonan ini.',
        ];
    }

    /**
     * Tolak permohonan cuti
     */
    public function tolakPermohonan(int $permohonanId, Pegawai $penolak, ?string $alasan = null): array
    {
        $permohonan = PermohonanCuti::findOrFail($permohonanId);

        // Cek apakah penolak adalah atasan atau pejabat yang berwenang
        $isAtasan = $permohonan->atasan_id == $penolak->id && 
                    $permohonan->status == PermohonanCuti::STATUS_MENUNGGU_ATASAN;
        
        $isPejabat = $permohonan->pejabat_id == $penolak->id && 
                     $permohonan->status == PermohonanCuti::STATUS_MENUNGGU_PEJABAT;

        if (!$isAtasan && !$isPejabat) {
            return [
                'success' => false,
                'message' => 'Anda tidak memiliki wewenang untuk menolak permohonan ini.',
            ];
        }

        $permohonan->update([
            'status' => PermohonanCuti::STATUS_DITOLAK,
            'catatan_penolakan' => $alasan,
        ]);

        // Kirim notifikasi penolakan
        $penolakOleh = $isAtasan ? 'Atasan' : 'Pejabat Berwenang';
        app(NotifikasiService::class)->notifikasiPenolakan($permohonan, $penolakOleh);

        return [
            'success' => true,
            'message' => 'Permohonan cuti ditolak.',
        ];
    }

    /**
     * Batalkan permohonan cuti (oleh pegawai)
     */
    public function batalkanPermohonan(int $permohonanId, Pegawai $pegawai): array
    {
        $permohonan = PermohonanCuti::findOrFail($permohonanId);

        // Cek apakah pegawai adalah pemilik permohonan
        if ($permohonan->pegawai_id != $pegawai->id) {
            return [
                'success' => false,
                'message' => 'Anda tidak memiliki wewenang untuk membatalkan permohonan ini.',
            ];
        }

        // Cek apakah permohonan dapat dibatalkan
        if (!$permohonan->canBeCancelled()) {
            return [
                'success' => false,
                'message' => 'Permohonan dengan status ' . $permohonan->status . ' tidak dapat dibatalkan.',
            ];
        }

        $permohonan->update([
            'status' => PermohonanCuti::STATUS_DIBATALKAN,
        ]);

        // Kirim notifikasi pembatalan
        app(NotifikasiService::class)->notifikasiPembatalan($permohonan);

        // Kembalikan saldo jika sudah dipotong
        if ($permohonan->status == PermohonanCuti::STATUS_DISETUJUI) {
            $this->kembalikanSaldo($permohonan);
        }

        return [
            'success' => true,
            'message' => 'Permohonan cuti berhasil dibatalkan.',
        ];
    }
}
