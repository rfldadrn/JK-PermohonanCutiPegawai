<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LaporanService;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapCutiPerPegawaiExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PermohonanCuti;
use App\Models\Opd;
use App\Models\UnitKerja;
use App\Models\JenisCuti;

class LaporanController extends Controller
{
    protected $laporanService;

    public function __construct(LaporanService $laporanService)
    {
        $this->laporanService = $laporanService;
    }

    public function index()
    {
        return view('laporan.index');
    }

    // LAP-01: Rekap Cuti Per Pegawai
    public function rekapCutiPerPegawai(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $nip = $request->input('nip');
        $nama = $request->input('nama');
        
        $data = $this->laporanService->rekapCutiPerPegawai($tahun, $nip, $nama);
        return view('laporan.lap-01', compact('data', 'tahun'));
    }

    public function exportLap01Excel(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $nip = $request->input('nip');
        $nama = $request->input('nama');
        
        return Excel::download(
            new RekapCutiPerPegawaiExport($tahun, $nip, $nama), 
            'rekap_cuti_pegawai_' . $tahun . '.xlsx'
        );
    }

    public function exportLap01Pdf(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $nip = $request->input('nip');
        $nama = $request->input('nama');
        
        $data = $this->laporanService->rekapCutiPerPegawai($tahun, $nip, $nama);
        $pdf = Pdf::loadView('laporan.pdf.lap-01', compact('data', 'tahun'));
        return $pdf->download('rekap_cuti_pegawai_' . $tahun . '.pdf');
    }

    // LAP-02: Rekap Cuti Per Unit Kerja
    public function rekapCutiPerUnitKerja(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $opdKode = $request->input('opd_kode');
        $unitKerjaKode = $request->input('unit_kerja_kode');
        
        $data = $this->laporanService->rekapCutiPerUnitKerja($tahun, $opdKode, $unitKerjaKode);
        $opds = Opd::all();
        $unitKerjas = UnitKerja::all();
        
        return view('laporan.lap-02', compact('data', 'tahun', 'opds', 'unitKerjas'));
    }

    // LAP-03: Rekap Cuti Per Jenis Cuti
    public function rekapCutiPerJenis(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $jenisCutiId = $request->input('jenis_cuti_id');
        
        $data = $this->laporanService->rekapCutiPerJenis($tahun, $jenisCutiId);
        $jenisCutis = JenisCuti::all();
        
        return view('laporan.lap-03', compact('data', 'tahun', 'jenisCutis'));
    }

    // LAP-04: Rekap Cuti Per OPD
    public function rekapCutiPerOpd(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $opdKode = $request->input('opd_kode');
        
        $data = $this->laporanService->rekapCutiPerOpd($tahun, $opdKode);
        $opds = Opd::all();
        
        return view('laporan.lap-04', compact('data', 'tahun', 'opds'));
    }

    // LAP-05: Pegawai Sedang Cuti Hari Ini
    public function pegawaiSedangCutiHariIni(Request $request)
    {
        $opdKode = $request->input('opd_kode');
        $unitKerjaKode = $request->input('unit_kerja_kode');
        
        $data = $this->laporanService->pegawaiSedangCutiHariIni($opdKode, $unitKerjaKode);
        $opds = Opd::all();
        $unitKerjas = UnitKerja::all();
        
        return view('laporan.lap-05', compact('data', 'opds', 'unitKerjas'));
    }

    // LAP-06: Sisa Hak Cuti Seluruh Pegawai
    public function sisaHakCutiPegawai(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $opdKode = $request->input('opd_kode');
        
        $data = $this->laporanService->sisaHakCutiPegawai($tahun, $opdKode);
        $opds = Opd::all();
        
        return view('laporan.lap-06', compact('data', 'tahun', 'opds'));
    }

    // LAP-07: Histori Permohonan Cuti
    public function historiPermohonan(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $status = $request->input('status');
        $jenisCutiId = $request->input('jenis_cuti_id');
        
        $data = $this->laporanService->historiPermohonan($tanggalMulai, $tanggalSelesai, $status, $jenisCutiId);
        $jenisCutis = JenisCuti::all();
        $statuses = [
            'DRAFT' => 'Draft',
            'MENUNGGU_ATASAN' => 'Menunggu Atasan',
            'MENUNGGU_PEJABAT' => 'Menunggu Pejabat',
            'DISETUJUI' => 'Disetujui',
            'DITOLAK' => 'Ditolak',
            'DIBATALKAN' => 'Dibatalkan',
        ];
        
        return view('laporan.lap-07', compact('data', 'jenisCutis', 'statuses'));
    }

    // LAP-08: Surat Keputusan Cuti (PDF)
    public function exportSuratCutiPdf($id)
    {
        $cuti = PermohonanCuti::with(['pegawai.opd', 'pegawai.unitKerja', 'jenisCuti', 'atasan', 'pejabat'])
            ->findOrFail($id);
        $pdf = Pdf::loadView('laporan.pdf.surat-cuti', compact('cuti'));
        return $pdf->download('surat_cuti_'.$cuti->pegawai->nip.'.pdf');
    }
}
