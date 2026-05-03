<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CutiQuotaSetting extends Model
{
    use HasFactory;

    protected $table = 'cuti_quota_settings';

    protected $fillable = [
        'jenis_cuti_id',
        'jenis_kepegawaian',
        'jenis_jabatan',
        'quota_hari',
        'tahun',
        'aktif',
        'keterangan',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'tahun' => 'integer',
    ];

    /**
     * Relasi ke JenisCuti
     */
    public function jenisCuti(): BelongsTo
    {
        return $this->belongsTo(JenisCuti::class, 'jenis_cuti_id');
    }
}
