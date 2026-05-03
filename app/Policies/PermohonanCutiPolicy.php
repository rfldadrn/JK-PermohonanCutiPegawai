<?php

namespace App\Policies;

use App\Models\Pegawai;
use App\Models\PermohonanCuti;
use Illuminate\Auth\Access\HandlesAuthorization;

class PermohonanCutiPolicy
{
    use HandlesAuthorization;

    public function viewAny(Pegawai $user)
    {
        return true; // Semua pegawai bisa lihat daftar cuti mereka sendiri
    }

    public function view(Pegawai $user, PermohonanCuti $permohonanCuti)
    {
        // Bisa lihat jika: owner, atasan, pejabat, atau admin
        return $user->id === $permohonanCuti->pegawai_id
            || $user->id === $permohonanCuti->pegawai->atasan_id
            || $user->id === $permohonanCuti->pegawai->pejabat_berwenang_id
            || $user->hasRole(['admin', 'super-admin']);
    }

    public function create(Pegawai $user)
    {
        return true; // Semua pegawai bisa ajukan cuti
    }

    public function update(Pegawai $user, PermohonanCuti $permohonanCuti)
    {
        // Hanya owner yang bisa update, dan hanya jika masih pending
        return $user->id === $permohonanCuti->pegawai_id 
            && $permohonanCuti->status === 'pending';
    }

    public function delete(Pegawai $user, PermohonanCuti $permohonanCuti)
    {
        // Hanya owner yang bisa hapus, dan hanya jika masih pending
        return $user->id === $permohonanCuti->pegawai_id 
            && $permohonanCuti->status === 'pending';
    }

    public function approve(Pegawai $user, PermohonanCuti $permohonanCuti)
    {
        // Atasan bisa approve jika perlu approval atasan
        if ($permohonanCuti->perlu_persetujuan_atasan 
            && $user->id === $permohonanCuti->pegawai->atasan_id) {
            return true;
        }

        // Pejabat bisa approve jika perlu approval pejabat
        if ($permohonanCuti->perlu_persetujuan_pejabat 
            && $user->id === $permohonanCuti->pegawai->pejabat_berwenang_id) {
            return true;
        }

        return false;
    }

    public function reject(Pegawai $user, PermohonanCuti $permohonanCuti)
    {
        // Same as approve
        return $this->approve($user, $permohonanCuti);
    }
}
