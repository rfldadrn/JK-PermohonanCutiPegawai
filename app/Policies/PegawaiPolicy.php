<?php

namespace App\Policies;

use App\Models\Pegawai;
use Illuminate\Auth\Access\HandlesAuthorization;

class PegawaiPolicy
{
    use HandlesAuthorization;

    public function viewAny(Pegawai $user)
    {
        // Hanya admin/super-admin yang bisa lihat semua pegawai
        return $user->hasRole(['admin', 'super-admin']);
    }

    public function view(Pegawai $user, Pegawai $pegawai)
    {
        // Bisa lihat profil sendiri atau jika admin
        return $user->id === $pegawai->id 
            || $user->hasRole(['admin', 'super-admin']);
    }

    public function create(Pegawai $user)
    {
        return $user->hasRole(['admin', 'super-admin']);
    }

    public function update(Pegawai $user, Pegawai $pegawai)
    {
        // Bisa update profil sendiri (terbatas) atau admin bisa update semua
        return $user->id === $pegawai->id 
            || $user->hasRole(['admin', 'super-admin']);
    }

    public function delete(Pegawai $user, Pegawai $pegawai)
    {
        // Hanya admin yang bisa hapus
        return $user->hasRole(['admin', 'super-admin']);
    }

    public function manageRoles(Pegawai $user)
    {
        // Hanya super-admin yang bisa manage roles
        return $user->hasRole('super-admin');
    }
}
