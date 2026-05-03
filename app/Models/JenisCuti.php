<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisCuti extends Model
{
    use HasFactory;

    protected $table = 'jenis_cuti';

    protected $fillable = [
        'kode',
        'nama',
        'max_hari',
        'hak_pns',
        'hak_pppk',
        'butuh_dokumen',
        'keterangan',
    ];

    protected $casts = [
        'hak_pns' => 'boolean',
        'hak_pppk' => 'boolean',
        'butuh_dokumen' => 'boolean',
    ];

    /**
     * Relasi ke PermohonanCuti
     */
    public function permohonanCuti(): HasMany
    {
        return $this->hasMany(PermohonanCuti::class, 'jenis_cuti_id');
    }

    /**
     * Relasi ke RiwayatCuti
     */
    public function riwayatCuti(): HasMany
    {
        return $this->hasMany(RiwayatCuti::class, 'jenis_cuti_id');
    }

    /**
     * Relasi ke CutiQuotaSetting
     */
    public function quotaSettings(): HasMany
    {
        return $this->hasMany(CutiQuotaSetting::class, 'jenis_cuti_id');
    }

    /**
     * Get quota hak cuti untuk pegawai tertentu dan tahun tertentu
     */
    public function getQuotaForPegawai(Pegawai $pegawai, int $tahun): int
    {
        // Cari quota setting yang paling spesifik
        $quotaSetting = $this->quotaSettings()
            ->where('tahun', $tahun)
            ->where('aktif', true)
            ->where(function ($query) use ($pegawai) {
                $query->where('jenis_kepegawaian', $pegawai->jenis_kepegawaian)
                      ->orWhere('jenis_kepegawaian', 'SEMUA');
            })
            ->where(function ($query) use ($pegawai) {
                $query->where('jenis_jabatan', $pegawai->jenis_jabatan)
                      ->orWhere('jenis_jabatan', 'SEMUA');
            })
            ->orderByRaw("
                CASE 
                    WHEN jenis_kepegawaian = ? AND jenis_jabatan = ? THEN 1
                    WHEN jenis_kepegawaian = ? AND jenis_jabatan = 'SEMUA' THEN 2
                    WHEN jenis_kepegawaian = 'SEMUA' AND jenis_jabatan = ? THEN 3
                    ELSE 4
                END
            ", [$pegawai->jenis_kepegawaian, $pegawai->jenis_jabatan, $pegawai->jenis_kepegawaian, $pegawai->jenis_jabatan])
            ->first();

        return $quotaSetting ? $quotaSetting->quota_hari : 0;
    }
}
