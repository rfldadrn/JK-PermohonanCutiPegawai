<?php

namespace App\Policies;

use App\Models\Pegawai;
use Illuminate\Auth\Access\HandlesAuthorization;

class LaporanPolicy
{
    use HandlesAuthorization;

    public function viewAny(Pegawai $user)
    {
        // Admin, super-admin, atasan, dan pejabat bisa akses laporan
        return $user->hasRole(['admin', 'super-admin', 'atasan', 'pejabat']);
    }

    public function viewRekapPegawai(Pegawai $user)
    {
        // Pegawai bisa lihat rekap mereka sendiri, admin/atasan/pejabat bisa lihat semua
        return true;
    }

    public function viewRekapUnitKerja(Pegawai $user)
    {
        // Atasan bisa lihat rekap unit kerja mereka, admin bisa lihat semua
        return $user->hasRole(['admin', 'super-admin', 'atasan', 'pejabat']);
    }

    public function viewRekapOpd(Pegawai $user)
    {
        // Pejabat bisa lihat rekap OPD mereka, admin bisa lihat semua
        return $user->hasRole(['admin', 'super-admin', 'pejabat']);
    }

    public function export(Pegawai $user)
    {
        // Admin, atasan, dan pejabat bisa export laporan
        return $user->hasRole(['admin', 'super-admin', 'atasan', 'pejabat']);
    }
}
