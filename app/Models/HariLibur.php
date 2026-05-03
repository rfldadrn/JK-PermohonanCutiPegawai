<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HariLibur extends Model
{
    use HasFactory;

    protected $table = 'hari_libur';

    protected $fillable = [
        'tanggal',
        'nama',
        'jenis',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Check apakah tanggal tertentu adalah hari libur
     */
    public static function isHariLibur($tanggal): bool
    {
        return self::where('tanggal', $tanggal)->exists();
    }

    /**
     * Get daftar hari libur dalam range tanggal
     * Returns array of date strings in 'Y-m-d' format
     */
    public static function getHariLiburInRange($tanggalMulai, $tanggalSelesai)
    {
        return self::whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->pluck('tanggal')
            ->map(fn($date) => $date->format('Y-m-d'))
            ->toArray();
    }
}
