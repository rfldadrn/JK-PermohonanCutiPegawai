<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;

/**
 * Model Pegawai untuk sistem cuti
 * 
 * @property int $id
 * @property string $nip
 * @property string $nama
 * @property string $email
 * @property string $jenis_kepegawaian
 * 
 * @method \Illuminate\Database\Eloquent\Collection|\Spatie\Permission\Models\Role[] getRoleNames()
 * @method bool hasRole($roles, string $guard = null)
 * @method bool hasAnyRole($roles, string $guard = null)
 * @method $this assignRole(...$roles)
 * @method $this syncRoles(...$roles)
 * @method \Illuminate\Database\Eloquent\Relations\HasMany riwayatCuti()
 * @method \Illuminate\Database\Eloquent\Relations\HasMany permohonanCuti()
 * @method \Illuminate\Database\Eloquent\Relations\HasMany notifikasi()
 */
class Pegawai extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;




    /**
     * Guard name untuk spatie/permission
     */
    protected $guard_name = 'web';

    protected $table = 'pegawai';

    protected $fillable = [
        'pns_id',
        'nip',
        'nama',
        'gelar_depan',
        'gelar_belakang',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'email',
        'no_hp',
        'alamat',
        'jenis_kepegawaian',
        'status_kawin',
        'jumlah_anak',
        'mk_tahun',
        'mk_bulan',
        'tmt_pns',
        'golongan',
        'jabatan_nama',
        'jenis_jabatan',
        'eselon_level',
        'unit_kerja_id',
        'opd_id',
        'atasan_id',
        'pejabat_berwenang_id',
        'password',
        'foto',
        'is_active',
        'force_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tmt_pns' => 'date',
        'is_active' => 'boolean',
        'force_change_password' => 'boolean',
        'password' => 'hashed',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'nip';
    }

    /**
     * Get nama lengkap dengan gelar
     */
    public function getNamaLengkapAttribute(): string
    {
        $nama = $this->gelar_depan ? $this->gelar_depan . ' ' : '';
        $nama .= $this->nama;
        $nama .= $this->gelar_belakang ? ', ' . $this->gelar_belakang : '';
        return $nama;
    }

    /**
     * Relasi ke Unit Kerja
     */
    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id', 'kode');
    }

    /**
     * Relasi ke OPD
     */
    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class, 'opd_id', 'kode');
    }

    /**
     * Relasi ke Atasan Langsung (self-referencing)
     */
    public function atasan(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Pegawai::class, 'atasan_id');
    }

    /**
     * Relasi ke Pejabat Berwenang (self-referencing)
     */
    public function pejabatBerwenang(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Pegawai::class, 'pejabat_berwenang_id');
    }

    /**
     * Relasi ke Bawahan (pegawai yang atasannya adalah user ini)
     */
    public function bawahan(): HasMany
    {
        return $this->hasMany(\App\Models\Pegawai::class, 'atasan_id');
    }

    /**
     * Relasi ke Permohonan Cuti yang diajukan pegawai ini
     */
    public function permohonanCuti(): HasMany
    {
        return $this->hasMany(PermohonanCuti::class, 'pegawai_id');
    }

    /**
     * Relasi ke Permohonan Cuti yang harus diapprove sebagai atasan
     */
    public function permohonanCutiAsAtasan(): HasMany
    {
        return $this->hasMany(PermohonanCuti::class, 'atasan_id');
    }

    /**
     * Relasi ke Permohonan Cuti yang harus diapprove sebagai pejabat
     */
    public function permohonanCutiAsPejabat(): HasMany
    {
        return $this->hasMany(PermohonanCuti::class, 'pejabat_id');
    }

    /**
     * Relasi ke Riwayat Cuti
     */
    public function riwayatCuti(): HasMany
    {
        return $this->hasMany(RiwayatCuti::class, 'pegawai_id');
    }

    /**
     * Relasi ke Notifikasi
     */
    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }

    /**
     * Get sisa hak cuti untuk jenis cuti tertentu di tahun tertentu
     */
    public function getSisaCuti(int $jenisCutiId, int $tahun): int
    {
        $riwayat = $this->riwayatCuti()
            ->where('jenis_cuti_id', $jenisCutiId)
            ->where('tahun', $tahun)
            ->first();

        if (!$riwayat) {
            return 0;
        }

        return $riwayat->hak_cuti - $riwayat->terpakai;
    }

    /**
     * Override username untuk login
     */
    public function getAuthIdentifierName()
    {
        return 'nip';
    }
}
