<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opd extends Model
{
    use HasFactory;

    protected $table = 'opd';

    protected $fillable = [
        'kode',
        'nama',
    ];

    /**
     * Relasi ke UnitKerja
     */
    public function unitKerja(): HasMany
    {
        return $this->hasMany(UnitKerja::class, 'opd_id');
    }

    /**
     * Relasi ke Pegawai
     */
    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'opd_id', 'kode');
    }
}
