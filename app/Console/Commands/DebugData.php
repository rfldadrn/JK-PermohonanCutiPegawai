<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PermohonanCuti;
use App\Models\Notifikasi;
use App\Models\Pegawai;

class DebugData extends Command
{
    protected $signature = 'app:debug-data';
    protected $description = 'Debug data for testing';

    public function handle()
    {
        $this->info('=== PERMOHONAN CUTI ===');
        $permohonan = PermohonanCuti::with(['pegawai', 'atasan', 'pejabat'])->get();
        foreach($permohonan as $p) {
            $this->line(sprintf(
                'ID: %d | Pegawai: %s (%d) | Atasan: %d | Pejabat: %d | Status: %s',
                $p->id,
                $p->pegawai->nama,
                $p->pegawai_id,
                $p->atasan_id ?? 0,
                $p->pejabat_id ?? 0,
                $p->status
            ));
        }
        
        $this->newLine();
        $this->info('=== NOTIFIKASI ===');
        $notif = Notifikasi::with('user')->get();
        foreach($notif as $n) {
            $this->line(sprintf(
                'ID: %d | User: %s (%d) | Judul: %s | Read: %s',
                $n->id,
                $n->user->nama,
                $n->user_id,
                $n->judul,
                $n->is_read ? 'Yes' : 'No'
            ));
        }
        
        $this->newLine();
        $this->info('=== PEGAWAI ===');
        $pegawai = Pegawai::all();
        foreach($pegawai as $peg) {
            $roles = $peg->getRoleNames()->implode(', ');
            $this->line(sprintf(
                'ID: %d | NIP: %s | Nama: %s | Roles: %s | Atasan: %d | Pejabat: %d',
                $peg->id,
                $peg->nip,
                $peg->nama,
                $roles,
                $peg->atasan_id ?? 0,
                $peg->pejabat_berwenang_id ?? 0
            ));
        }
        
        return 0;
    }
}
