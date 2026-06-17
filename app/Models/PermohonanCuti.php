<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermohonanCuti extends Model
{
    use HasFactory;

    protected $table = 'permohonan_cuti';

    protected $fillable = [
        'nomor_permohonan',
        'pegawai_id',
        'jenis_cuti_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'jumlah_hari',
        'keperluan',
        'alamat_cuti',
        'no_telp_cuti',
        'dokumen_pendukung',
        'status',
        'catatan_atasan',
        'catatan_pejabat',
        'catatan_penolakan',
        'atasan_id',
        'pejabat_id',
        'tgl_persetujuan_atasan',
        'tgl_persetujuan_pejabat',
        'admin_id',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'tgl_persetujuan_atasan' => 'datetime',
        'tgl_persetujuan_pejabat' => 'datetime',
    ];

    const STATUS_DRAFT = 'DRAFT';
    const STATUS_MENUNGGU_ATASAN = 'MENUNGGU_ATASAN';
    const STATUS_MENUNGGU_PEJABAT = 'MENUNGGU_PEJABAT';
    const STATUS_DISETUJUI = 'DISETUJUI';
    const STATUS_DITOLAK = 'DITOLAK';
    const STATUS_DIBATALKAN = 'DIBATALKAN';

    /**
     * Relasi ke Pegawai (pemohon)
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
     * Relasi ke Atasan (approver level 1)
     */
    public function atasan(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'atasan_id');
    }

    /**
     * Relasi ke Pejabat (approver level 2)
     */
    public function pejabat(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pejabat_id');
    }

    /**
     * Relasi ke Admin (yang memproses surat)
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'admin_id');
    }

    /**
     * Relasi ke Notifikasi
     */
    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'permohonan_id');
    }

    /**
     * Generate nomor permohonan otomatis
     */
    public static function generateNomorPermohonan(string $kodeJenisCuti): string
    {
        $tahun = date('Y');
        $lastNumber = self::where('nomor_permohonan', 'like', "$kodeJenisCuti/$tahun/%")
            ->orderBy('nomor_permohonan', 'desc')
            ->first();

        if ($lastNumber) {
            $parts = explode('/', $lastNumber->nomor_permohonan);
            $urutan = intval($parts[2] ?? 0) + 1;
        } else {
            $urutan = 1;
        }

        return sprintf('%s/%s/%03d', $kodeJenisCuti, $tahun, $urutan);
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk permohonan yang perlu diapprove atasan
     */
    public function scopeNeedAtasanApproval($query, $atasanId)
    {
        return $query->where('atasan_id', $atasanId)
            ->where('status', self::STATUS_MENUNGGU_ATASAN);
    }

    /**
     * Scope untuk permohonan yang perlu diapprove pejabat
     */
    public function scopeNeedPejabatApproval($query, $pejabatId)
    {
        return $query->where('pejabat_id', $pejabatId)
            ->where('status', self::STATUS_MENUNGGU_PEJABAT);
    }

    /**
     * Check apakah permohonan bisa dibatalkan
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_MENUNGGU_ATASAN]);
    }

    /**
     * Check apakah permohonan sudah disetujui
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    /**
     * Check apakah permohonan ditolak
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_DITOLAK;
    }
}
