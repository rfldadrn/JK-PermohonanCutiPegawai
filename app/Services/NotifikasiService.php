<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\PermohonanCuti;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotifikasiService
{
    /**
     * Kirim notifikasi ke user
     */
    public function kirimNotifikasi(int $userId, string $judul, string $pesan, ?int $permohonanId = null): Notifikasi
    {
        return Notifikasi::create([
            'user_id' => $userId,
            'permohonan_id' => $permohonanId,
            'judul' => $judul,
            'pesan' => $pesan,
            'is_read' => false,
            'created_at' => now(),
        ]);
    }

    /**
     * Kirim notifikasi pengajuan cuti baru ke atasan
     */
    public function notifikasiPengajuanBaru(PermohonanCuti $permohonan): void
    {
        if (!$permohonan->atasan_id) {
            return;
        }

        $pegawai = $permohonan->pegawai;
        $jenisCuti = $permohonan->jenisCuti;

        $judul = 'Permohonan Cuti Baru';
        $pesan = sprintf(
            '%s mengajukan %s dari %s sampai %s (%d hari). Silakan tinjau dan berikan persetujuan.',
            $pegawai->nama_lengkap,
            $jenisCuti->nama,
            $permohonan->tanggal_mulai->format('d/m/Y'),
            $permohonan->tanggal_selesai->format('d/m/Y'),
            $permohonan->jumlah_hari
        );

        $this->kirimNotifikasi($permohonan->atasan_id, $judul, $pesan, $permohonan->id);

        // Kirim email jika atasan punya email
        $this->kirimEmail($permohonan->atasan, $judul, $pesan);
    }

    /**
     * Kirim notifikasi persetujuan atasan ke pejabat
     */
    public function notifikasiPersetujuanAtasan(PermohonanCuti $permohonan): void
    {
        if (!$permohonan->pejabat_id) {
            return;
        }

        $pegawai = $permohonan->pegawai;
        $jenisCuti = $permohonan->jenisCuti;

        $judul = 'Permohonan Cuti Disetujui Atasan';
        $pesan = sprintf(
            'Permohonan %s dari %s telah disetujui oleh atasan langsung. Silakan tinjau untuk persetujuan final.',
            $jenisCuti->nama,
            $pegawai->nama_lengkap
        );

        $this->kirimNotifikasi($permohonan->pejabat_id, $judul, $pesan, $permohonan->id);
        $this->kirimEmail($permohonan->pejabat, $judul, $pesan);
    }

    /**
     * Kirim notifikasi persetujuan pejabat ke pegawai dan admin
     */
    public function notifikasiPersetujuanPejabat(PermohonanCuti $permohonan): void
    {
        $pegawai = $permohonan->pegawai;
        $jenisCuti = $permohonan->jenisCuti;

        // Notifikasi ke pegawai
        $judul = 'Permohonan Cuti Disetujui';
        $pesan = sprintf(
            'Selamat! Permohonan %s Anda dari %s sampai %s telah disetujui.',
            $jenisCuti->nama,
            $permohonan->tanggal_mulai->format('d/m/Y'),
            $permohonan->tanggal_selesai->format('d/m/Y')
        );

        $this->kirimNotifikasi($permohonan->pegawai_id, $judul, $pesan, $permohonan->id);
        $this->kirimEmail($pegawai, $judul, $pesan);

        // Notifikasi ke admin kepegawaian (semua user dengan role admin)
        $admins = Pegawai::role('admin')->get();
        foreach ($admins as $admin) {
            $judulAdmin = 'Permohonan Cuti Perlu Diproses';
            $pesanAdmin = sprintf(
                'Permohonan %s dari %s telah disetujui. Silakan cetak surat cuti.',
                $jenisCuti->nama,
                $pegawai->nama_lengkap
            );
            $this->kirimNotifikasi($admin->id, $judulAdmin, $pesanAdmin, $permohonan->id);
        }
    }

    /**
     * Kirim notifikasi penolakan ke pegawai
     */
    public function notifikasiPenolakan(PermohonanCuti $permohonan, string $penolakOleh): void
    {
        $jenisCuti = $permohonan->jenisCuti;

        $judul = 'Permohonan Cuti Ditolak';
        $pesan = sprintf(
            'Permohonan %s Anda dari %s sampai %s ditolak oleh %s. Alasan: %s',
            $jenisCuti->nama,
            $permohonan->tanggal_mulai->format('d/m/Y'),
            $permohonan->tanggal_selesai->format('d/m/Y'),
            $penolakOleh,
            $permohonan->catatan_penolakan ?? '-'
        );

        $this->kirimNotifikasi($permohonan->pegawai_id, $judul, $pesan, $permohonan->id);
        $this->kirimEmail($permohonan->pegawai, $judul, $pesan);
    }

    /**
     * Kirim notifikasi pembatalan
     */
    public function notifikasiPembatalan(PermohonanCuti $permohonan): void
    {
        // Notifikasi ke atasan jika permohonan sudah sampai ke atasan
        if ($permohonan->atasan_id && in_array($permohonan->status, [
            PermohonanCuti::STATUS_MENUNGGU_ATASAN,
            PermohonanCuti::STATUS_MENUNGGU_PEJABAT,
        ])) {
            $judul = 'Permohonan Cuti Dibatalkan';
            $pesan = sprintf(
                '%s membatalkan permohonan %s.',
                $permohonan->pegawai->nama_lengkap,
                $permohonan->jenisCuti->nama
            );
            $this->kirimNotifikasi($permohonan->atasan_id, $judul, $pesan, $permohonan->id);
        }
    }

    /**
     * Kirim email notifikasi
     */
    private function kirimEmail(?Pegawai $penerima, string $judul, string $pesan): void
    {
        if (!$penerima || !$penerima->email) {
            return;
        }

        // Implementasi pengiriman email
        // Menggunakan Laravel Mail
        try {
            Mail::raw($pesan, function ($message) use ($penerima, $judul) {
                $message->to($penerima->email, $penerima->nama)
                    ->subject($judul);
            });
        } catch (\Exception $e) {
            // Log error tapi jangan block proses
            Log::error('Gagal kirim email: ' . $e->getMessage());
        }
    }

    /**
     * Get jumlah notifikasi yang belum dibaca untuk user
     */
    public function getUnreadCount(int $userId): int
    {
        return Notifikasi::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca
     */
    public function markAllAsRead(int $userId): int
    {
        return Notifikasi::where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
