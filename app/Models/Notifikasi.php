<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasi';

    public $timestamps = false; // Only created_at

    protected $fillable = [
        'user_id',
        'permohonan_id',
        'judul',
        'pesan',
        'is_read',
        'created_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
    ];

    /**
     * Relasi ke Pegawai (penerima)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'user_id');
    }

    /**
     * Relasi ke Permohonan Cuti
     */
    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(PermohonanCuti::class, 'permohonan_id');
    }

    /**
     * Scope untuk notifikasi yang belum dibaca
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Tandai sebagai sudah dibaca
     */
    public function markAsRead(): bool
    {
        $this->is_read = true;
        return $this->save();
    }
}
