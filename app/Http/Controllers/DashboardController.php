<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\PermohonanCuti;
use App\Models\JenisCuti;
use App\Models\RiwayatCuti;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\Pegawai $user */
        $user = Auth::user();
        $role = $user->getRoleNames()->first();
        
        // Redirect or show dashboard view based on role
        switch ($role) {
            case 'super-admin':
            case 'admin':
                return $this->adminDashboard($user);
            case 'atasan':
                return $this->atasanDashboard($user);
            case 'pejabat':
                return $this->pejabatDashboard($user);
            default:
                return $this->pegawaiDashboard($user);
        }
    }
    
    private function pegawaiDashboard($user)
    {
        /** @var \App\Models\Pegawai $user */
        // Get cuti statistics - total sisa cuti dari semua jenis cuti tahun ini
        $tahunIni = date('Y');
        $totalHakCuti = $user->riwayatCuti()
            ->where('tahun', $tahunIni)
            ->sum('hak_cuti');
        
        $totalTerpakai = $user->riwayatCuti()
            ->where('tahun', $tahunIni)
            ->sum('terpakai');
        
        $sisaCuti = $totalHakCuti - $totalTerpakai;
        
        $totalCutiDiambil = $user->riwayatCuti()
            ->where('tahun', $tahunIni)
            ->sum('terpakai');
        
        $permohonanMenunggu = $user->permohonanCuti()
            ->whereIn('status', ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT'])
            ->count();
        
        $permohonanDisetujui = $user->permohonanCuti()
            ->where('status', 'DISETUJUI')
            ->whereYear('created_at', date('Y'))
            ->count();
        
        // Recent permohonan
        $recentPermohonan = $user->permohonanCuti()
            ->with(['jenisCuti'])
            ->latest()
            ->take(5)
            ->get();
        
        return view('dashboard.pegawai', compact(
            'sisaCuti', 
            'totalCutiDiambil', 
            'permohonanMenunggu', 
            'permohonanDisetujui',
            'recentPermohonan'
        ));
    }
    
    private function adminDashboard($user)
    {
        // Statistics
        $totalPegawai = Pegawai::count();
        $totalPermohonan = PermohonanCuti::whereYear('created_at', date('Y'))->count();
        $permohonanBaru = PermohonanCuti::whereIn('status', ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT'])->count();
        $permohonanDisetujui = PermohonanCuti::where('status', 'DISETUJUI')
            ->whereYear('created_at', date('Y'))
            ->count();
        
        // Recent permohonan
        $recentPermohonan = PermohonanCuti::with(['pegawai', 'jenisCuti'])
            ->latest()
            ->take(10)
            ->get();
        
        // Permohonan by status (for chart)
        $permohonanByStatus = PermohonanCuti::select('status', DB::raw('count(*) as total'))
            ->whereYear('created_at', date('Y'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');
        
        // Cuti by jenis (for chart)
        $cutiByJenis = PermohonanCuti::select('jenis_cuti_id', DB::raw('count(*) as total'))
            ->with('jenisCuti:id,nama')
            ->whereYear('created_at', date('Y'))
            ->where('status', 'DISETUJUI')
            ->groupBy('jenis_cuti_id')
            ->get();
        
        return view('dashboard.admin', compact(
            'totalPegawai',
            'totalPermohonan',
            'permohonanBaru',
            'permohonanDisetujui',
            'recentPermohonan',
            'permohonanByStatus',
            'cutiByJenis'
        ));
    }
    
    private function atasanDashboard($user)
    {
        // Permohonan yang perlu disetujui atasan
        $permohonanMenunggu = PermohonanCuti::where('atasan_id', $user->id)
            ->where('status', 'MENUNGGU_ATASAN')
            ->count();
        
        $permohonanDisetujui = PermohonanCuti::where('atasan_id', $user->id)
            ->whereIn('status', ['MENUNGGU_PEJABAT', 'DISETUJUI'])
            ->whereYear('created_at', date('Y'))
            ->count();
        
        $permohonanDitolak = PermohonanCuti::where('atasan_id', $user->id)
            ->where('status', 'DITOLAK')
            ->whereYear('created_at', date('Y'))
            ->count();
        
        // Total bawahan
        $totalBawahan = Pegawai::where('atasan_id', $user->id)->count();
        
        // Recent permohonan yang perlu disetujui
        $recentPermohonan = PermohonanCuti::where('atasan_id', $user->id)
            ->with(['pegawai', 'jenisCuti'])
            ->latest()
            ->take(10)
            ->get();
        
        return view('dashboard.atasan', compact(
            'permohonanMenunggu',
            'permohonanDisetujui',
            'permohonanDitolak',
            'totalBawahan',
            'recentPermohonan'
        ));
    }
    
    private function pejabatDashboard($user)
    {
        // Permohonan yang perlu disetujui pejabat (tahap akhir)
        $permohonanMenunggu = PermohonanCuti::where('pejabat_id', $user->id)
            ->where('status', 'MENUNGGU_PEJABAT')
            ->count();
        
        $permohonanDisetujui = PermohonanCuti::where('pejabat_id', $user->id)
            ->where('status', 'DISETUJUI')
            ->whereYear('created_at', date('Y'))
            ->count();
        
        $permohonanDitolak = PermohonanCuti::where('pejabat_id', $user->id)
            ->where('status', 'DITOLAK')
            ->whereYear('created_at', date('Y'))
            ->count();
        
        $totalPermohonan = PermohonanCuti::where('pejabat_id', $user->id)
            ->whereYear('created_at', date('Y'))
            ->count();
        
        // Recent permohonan yang perlu disetujui
        $recentPermohonan = PermohonanCuti::where('pejabat_id', $user->id)
            ->with(['pegawai', 'jenisCuti', 'atasan'])
            ->latest()
            ->take(10)
            ->get();
        
        return view('dashboard.pejabat', compact(
            'permohonanMenunggu',
            'permohonanDisetujui',
            'permohonanDitolak',
            'totalPermohonan',
            'recentPermohonan'
        ));
    }
}
