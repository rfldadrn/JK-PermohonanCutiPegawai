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
        $validated = $request->validate([
            'catatan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'catatan.required' => 'Keterangan disetujui wajib diisi.',
            'catatan.min' => 'Keterangan disetujui minimal 5 karakter.',
            'catatan.max' => 'Keterangan disetujui maksimal 1000 karakter.',
        ]);

        $result = $this->cutiService->setujuiPermohonan($id, Auth::user(), $validated['catatan']);
        
        if ($result['success']) {
            return redirect()->route('approval.index')->with('success', $result['message']);
        }
        
        return redirect()->back()->with('error', $result['message']);
    }

    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'alasan.required' => 'Keterangan ditolak wajib diisi.',
            'alasan.min' => 'Keterangan ditolak minimal 5 karakter.',
            'alasan.max' => 'Keterangan ditolak maksimal 1000 karakter.',
        ]);

        $result = $this->cutiService->tolakPermohonan($id, Auth::user(), $validated['alasan']);
        
        if ($result['success']) {
            return redirect()->route('approval.index')->with('success', $result['message']);
        }
        
        return redirect()->back()->with('error', $result['message']);
    }
}
