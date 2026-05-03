<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PermohonanCuti;
use App\Services\CutiService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class ApprovalController extends Controller
{
    protected $cutiService;

    public function __construct(CutiService $cutiService)
    {
        $this->cutiService = $cutiService;
    }

    public function index()
    {
        $user = Auth::user();
        
        // Get permohonan based on user's role
        if ($user->hasRole('atasan')) {
            // Atasan melihat permohonan yang menunggu approval atasan
            $permohonan = PermohonanCuti::needAtasanApproval($user->id)
                ->with(['pegawai', 'jenisCuti'])
                ->latest()
                ->get();
        } elseif ($user->hasRole('pejabat')) {
            // Pejabat melihat permohonan yang menunggu approval pejabat
            $permohonan = PermohonanCuti::needPejabatApproval($user->id)
                ->with(['pegawai', 'jenisCuti'])
                ->latest()
                ->get();
        } else {
            // Fallback - tidak ada permohonan
            $permohonan = collect();
        }
        
        return view('approval.index', compact('permohonan'));
    }

    public function show($id)
    {
        $cuti = PermohonanCuti::findOrFail($id);
        return view('approval.show', compact('cuti'));
    }

    public function approve(Request $request, $id)
    {
        $result = $this->cutiService->setujuiPermohonan($id, Auth::user());
        
        if ($result['success']) {
            return redirect()->route('approval.index')->with('success', $result['message']);
        }
        
        return redirect()->back()->with('error', $result['message']);
    }

    public function reject(Request $request, $id)
    {
        $result = $this->cutiService->tolakPermohonan($id, Auth::user(), $request->alasan);
        
        if ($result['success']) {
            return redirect()->route('approval.index')->with('success', $result['message']);
        }
        
        return redirect()->back()->with('error', $result['message']);
    }
}
