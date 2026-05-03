<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatCuti extends Model
{
    use HasFactory;

    protected $table = 'riwayat_cuti';

    protected $fillable = [
        'pegawai_id',
        'jenis_cuti_id',
        'tahun',
        'hak_cuti',
        'terpakai',
    ];

    protected $casts = [
        'tahun' => 'integer',
    ];

    /**
     * Relasi ke Pegawai
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    /**
     * Relasi ke Jenis Cuti
     */
    public function jenisCuti(): BelongsTo
    {
        return $this->belongsTo(JenisCuti::class, 'jenis_cuti_id');
    }

    /**
     * Accessor untuk sisa cuti
     */
    public function getSisaAttribute(): int
    {
        return $this->hak_cuti - $this->terpakai;
    }

    /**
     * Kurangi sisa cuti
     */
    public function kurangiCuti(int $jumlahHari): bool
    {
        if ($this->sisa < $jumlahHari) {
            return false;
        }

        $this->terpakai += $jumlahHari;
        return $this->save();
    }

    /**
     * Kembalikan sisa cuti (jika permohonan dibatalkan)
     */
    public function kembalikanCuti(int $jumlahHari): bool
    {
        $this->terpakai = max(0, $this->terpakai - $jumlahHari);
        return $this->save();
    }
}
