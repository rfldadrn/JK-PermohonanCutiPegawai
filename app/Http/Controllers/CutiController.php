<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\PermohonanCuti;
use App\Services\CutiService;

class CutiController extends Controller
{
    protected $cutiService;

    public function __construct(CutiService $cutiService)
    {
        $this->cutiService = $cutiService;
    }

    public function index()
    {
        /** @var \App\Models\Pegawai $user */
        $user = Auth::user();
        
        // Debug: Log untuk tracking
        Log::info('CutiController@index', [
            'user_id' => $user->id,
            'user_nip' => $user->nip,
            'user_nama' => $user->nama
        ]);
        
        $cuti = PermohonanCuti::where('pegawai_id', $user->id)
            ->with(['jenisCuti', 'atasan', 'pejabat'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        Log::info('CutiController@index result', [
            'count' => $cuti->count()
        ]);
        
        return view('cuti.index', compact('cuti'));
    }

    public function create()
    {
        /** @var \App\Models\Pegawai $user */
        $user = Auth::user();
        $jenisCuti = \App\Models\JenisCuti::where('hak_' . strtolower($user->jenis_kepegawaian), true)->get();
        
        // Calculate total sisa cuti for current year
        $tahunIni = date('Y');
        /** @var \App\Models\Pegawai $user */
        $totalHakCuti = $user->riwayatCuti()->where('tahun', $tahunIni)->sum('hak_cuti');
        $totalTerpakai = $user->riwayatCuti()->where('tahun', $tahunIni)->sum('terpakai');
        $sisaCuti = $totalHakCuti - $totalTerpakai;
        
        // Get hari libur untuk calendar
        $hariLibur = \App\Models\HariLibur::whereYear('tanggal', '>=', date('Y'))
            ->get()
            ->pluck('tanggal')
            ->map(fn($date) => \Carbon\Carbon::parse($date)->format('Y-m-d'))
            ->toArray();
        
        return view('cuti.create', compact('jenisCuti', 'sisaCuti', 'hariLibur'));
    }

    public function store(Request $request)
    {
        // Normalisasi nama field agar kompatibel dengan form lama/baru
        $request->merge([
            'keperluan' => $request->input('keperluan', $request->input('alasan')),
            'alamat_cuti' => $request->input('alamat_cuti', $request->input('alamat_selama_cuti')),
            'no_telp_cuti' => $request->input('no_telp_cuti', $request->input('no_telp', $request->input('telepon_darurat'))),
        ]);

        $request->validate([
            'jenis_cuti_id' => 'required|exists:jenis_cuti,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keperluan' => 'required|string|max:1000',
            'alamat_cuti' => 'required|string|max:500',
            'no_telp_cuti' => 'required|string|max:15',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();
        
        // Validasi: Jika hanya 1 hari dan hari itu libur, tidak boleh diajukan
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        
        if ($tanggalMulai === $tanggalSelesai) {
            $checkLibur = $this->cutiService->isHariLibur($tanggalMulai);
            if ($checkLibur['is_libur']) {
                return redirect()->back()
                    ->with('error', 'Tidak dapat mengajukan cuti pada hari libur: ' . $checkLibur['keterangan'])
                    ->withInput();
            }
        }
        
        // Hitung jumlah hari kerja
        $data['jumlah_hari'] = $this->cutiService->hitungHariKerja(
            $request->tanggal_mulai,
            $request->tanggal_selesai
        );

        if ($data['jumlah_hari'] <= 0) {
            return redirect()->back()
                ->with('error', 'Tidak ada hari kerja dalam rentang tanggal yang dipilih. Pastikan tidak memilih hanya hari libur/weekend.')
                ->withInput();
        }
        
        // Handle file upload
        if ($request->hasFile('dokumen_pendukung')) {
            $file = $request->file('dokumen_pendukung');
            $path = $file->store('dokumen_cuti', 'public');
            $data['dokumen_pendukung'] = $path;
        }
        
        $result = $this->cutiService->ajukanCuti($data, Auth::user());
        
        if ($result['success']) {
            return redirect()->route('cuti.index')->with('success', $result['message']);
        }
        
        return redirect()->back()->with('error', $result['message'])->withInput();
    }

    public function show($id)
    {
        $cuti = PermohonanCuti::findOrFail($id);
        $dokumenUrl = null;
        if ($cuti->dokumen_pendukung) {
            $dokumenUrl = route('cuti.downloadDokumen', $cuti->id);
        }
        return view('cuti.show', compact('cuti', 'dokumenUrl'));
    }

    public function cancel($id)
    {
        /** @var \App\Models\Pegawai $user */
        $user = Auth::user();
        $cuti = PermohonanCuti::findOrFail($id);

        // Cek apakah user adalah pemilik permohonan
        if ($cuti->pegawai_id !== $user->id) {
            return redirect()->route('cuti.index')
                ->with('error', 'Anda tidak memiliki akses untuk membatalkan permohonan ini.');
        }

        // Cek apakah status masih bisa dibatalkan
        if (!in_array($cuti->status, ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT'])) {
            return redirect()->route('cuti.show', $cuti->id)
                ->with('error', 'Permohonan cuti ini tidak dapat dibatalkan karena sudah ' . strtolower(str_replace('_', ' ', $cuti->status)) . '.');
        }

        $statusSebelumDibatalkan = $cuti->status;

        // Update status menjadi DIBATALKAN
        $cuti->update([
            'status' => 'DIBATALKAN'
        ]);

        // Buat notifikasi untuk atasan (jika ada)
        if ($cuti->atasan_id) {
            \App\Models\Notifikasi::create([
                'user_id' => $cuti->atasan_id,
                'permohonan_id' => $cuti->id,
                'judul' => 'Permohonan Cuti Dibatalkan',
                'pesan' => "Permohonan cuti dari {$user->nama} dengan nomor {$cuti->nomor_permohonan} telah dibatalkan oleh pemohon.",
                'is_read' => false,
                'created_at' => now(),
            ]);
        }

        // Buat notifikasi untuk pejabat (jika status sudah sampai pejabat)
        if ($statusSebelumDibatalkan == 'MENUNGGU_PEJABAT' && $cuti->pejabat_id) {
            \App\Models\Notifikasi::create([
                'user_id' => $cuti->pejabat_id,
                'permohonan_id' => $cuti->id,
                'judul' => 'Permohonan Cuti Dibatalkan',
                'pesan' => "Permohonan cuti dari {$user->nama} dengan nomor {$cuti->nomor_permohonan} telah dibatalkan oleh pemohon.",
                'is_read' => false,
                'created_at' => now(),
            ]);
        }

        Log::info('Permohonan cuti dibatalkan', [
            'permohonan_id' => $cuti->id,
            'nomor' => $cuti->nomor_permohonan,
            'pegawai_id' => $user->id,
            'pegawai_nama' => $user->nama
        ]);

        return redirect()->route('cuti.index')
            ->with('success', 'Permohonan cuti berhasil dibatalkan.');
    }

    public function downloadDokumen($id)
    {
        $cuti = PermohonanCuti::findOrFail($id);
        if (!$cuti->dokumen_pendukung || !Storage::disk('dokumen_cuti')->exists($cuti->dokumen_pendukung)) {
            abort(404);
        }
        
        $filePath = Storage::disk('dokumen_cuti')->path($cuti->dokumen_pendukung);
        return response()->download($filePath);
    }
}
