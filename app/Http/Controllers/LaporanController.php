<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LaporanService;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapCutiPerPegawaiExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\PermohonanCuti;
use App\Models\Opd;
use App\Models\UnitKerja;
use App\Models\JenisCuti;
use App\Models\RiwayatCuti;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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

    public function exportLap02Pdf(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $opdKode = $request->input('opd_kode');
        $unitKerjaKode = $request->input('unit_kerja_kode');
        
        $data = $this->laporanService->rekapCutiPerUnitKerja($tahun, $opdKode, $unitKerjaKode);
        $pdf = Pdf::loadView('laporan.pdf.lap-02', compact('data', 'tahun'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('rekap_cuti_unit_kerja_' . $tahun . '.pdf');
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

    public function exportLap03Pdf(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $jenisCutiId = $request->input('jenis_cuti_id');
        
        $data = $this->laporanService->rekapCutiPerJenis($tahun, $jenisCutiId);
        $pdf = Pdf::loadView('laporan.pdf.lap-03', compact('data', 'tahun'));
        return $pdf->download('rekap_cuti_per_jenis_' . $tahun . '.pdf');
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

    public function exportLap04Pdf(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $opdKode = $request->input('opd_kode');
        
        $data = $this->laporanService->rekapCutiPerOpd($tahun, $opdKode);
        $pdf = Pdf::loadView('laporan.pdf.lap-04', compact('data', 'tahun'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('rekap_cuti_per_opd_' . $tahun . '.pdf');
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

    public function exportLap05Pdf(Request $request)
    {
        $opdKode = $request->input('opd_kode');
        $unitKerjaKode = $request->input('unit_kerja_kode');
        
        $data = $this->laporanService->pegawaiSedangCutiHariIni($opdKode, $unitKerjaKode);
        $pdf = Pdf::loadView('laporan.pdf.lap-05', compact('data'));
        return $pdf->download('pegawai_cuti_hari_ini_' . date('Y-m-d') . '.pdf');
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

    public function exportLap06Pdf(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $opdKode = $request->input('opd_kode');
        
        $data = $this->laporanService->sisaHakCutiPegawai($tahun, $opdKode);
        $pdf = Pdf::loadView('laporan.pdf.lap-06', compact('data', 'tahun'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('sisa_hak_cuti_pegawai_' . $tahun . '.pdf');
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

    public function exportLap07Pdf(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $status = $request->input('status');
        $jenisCutiId = $request->input('jenis_cuti_id');
        
        $data = $this->laporanService->historiPermohonan($tanggalMulai, $tanggalSelesai, $status, $jenisCutiId);
        $pdf = Pdf::loadView('laporan.pdf.lap-07', compact('data', 'tanggalMulai', 'tanggalSelesai'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('histori_permohonan_cuti_' . date('Y-m-d') . '.pdf');
    }

    // LAP-08: Surat Keputusan Cuti (PDF)
    public function exportSuratCutiPdf($id)
    {
        /** @var \App\Models\Pegawai $user */
        $user = Auth::user();

        $cuti = PermohonanCuti::with(['pegawai.opd', 'pegawai.unitKerja', 'jenisCuti', 'atasan', 'pejabat'])
            ->findOrFail($id);

        if ($cuti->status !== PermohonanCuti::STATUS_DISETUJUI) {
            abort(403, 'Surat cuti hanya tersedia untuk permohonan yang sudah disetujui penuh.');
        }

        $isPemohon = $cuti->pegawai_id === $user->id;
        $isAtasan = $cuti->atasan_id === $user->id;
        $isPejabat = $cuti->pejabat_id === $user->id;
        $isAdmin = $user->hasAnyRole(['admin', 'super-admin']);

        if (!($isPemohon || $isAtasan || $isPejabat || $isAdmin)) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak surat cuti ini.');
        }

        $jenisCutis = JenisCuti::orderBy('id')->get();
        $tahunN = (int) $cuti->tanggal_mulai->format('Y');
        $tahunList = [$tahunN - 2, $tahunN - 1, $tahunN];

        $catatanCuti = collect($tahunList)->map(function (int $tahun) use ($cuti) {
            $riwayat = RiwayatCuti::where('pegawai_id', $cuti->pegawai_id)
                ->where('jenis_cuti_id', $cuti->jenis_cuti_id)
                ->where('tahun', $tahun)
                ->first();

            if (!$riwayat) {
                return [
                    'tahun' => $tahun,
                    'sisa' => '-',
                    'keterangan' => '-',
                ];
            }

            return [
                'tahun' => $tahun,
                'sisa' => $riwayat->hak_cuti - $riwayat->terpakai,
                'keterangan' => 'Hak ' . $riwayat->hak_cuti . ' / Terpakai ' . $riwayat->terpakai,
            ];
        });

        $tempatTanggal = 'Padang, ' . Carbon::now()->locale('id')->translatedFormat('d F Y');

        $qrPemohon = base64_encode(QrCode::format('svg')->size(60)->margin(0)->generate('PEMOHON|' . $cuti->pegawai->nip . '|' . $cuti->nomor_permohonan));
        $qrAtasan = $cuti->atasan ? base64_encode(QrCode::format('svg')->size(60)->margin(0)->generate('ATASAN|' . $cuti->atasan->nip . '|' . $cuti->nomor_permohonan)) : null;
        $qrPejabat = $cuti->pejabat ? base64_encode(QrCode::format('svg')->size(60)->margin(0)->generate('PEJABAT|' . $cuti->pejabat->nip . '|' . $cuti->nomor_permohonan)) : null;

        $pdf = Pdf::loadView('laporan.pdf.surat-cuti', compact(
            'cuti',
            'jenisCutis',
            'catatanCuti',
            'tahunN',
            'tempatTanggal',
            'qrPemohon',
            'qrAtasan',
            'qrPejabat'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('surat_cuti_' . $cuti->pegawai->nip . '.pdf');
    }

    // LAP-09: Master Data Pegawai
    public function laporanDataPegawai(Request $request)
    {
        $opdKode = $request->input('opd_kode');
        $unitKerjaKode = $request->input('unit_kerja_kode');
        $statusAktif = $request->input('status_aktif');
        
        $data = $this->laporanService->laporanDataPegawai($opdKode, $unitKerjaKode, $statusAktif);
        $opds = Opd::all();
        $unitKerjas = UnitKerja::all();
        
        return view('laporan.lap-09', compact('data', 'opds', 'unitKerjas'));
    }

    public function exportLap09Pdf(Request $request)
    {
        $opdKode = $request->input('opd_kode');
        $unitKerjaKode = $request->input('unit_kerja_kode');
        $statusAktif = $request->input('status_aktif');
        
        $data = $this->laporanService->laporanDataPegawai($opdKode, $unitKerjaKode, $statusAktif);
        $pdf = Pdf::loadView('laporan.pdf.lap-09', compact('data'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan_data_pegawai_' . date('Y-m-d') . '.pdf');
    }

    // LAP-10: Laporan Pengajuan Cuti (dengan filter lengkap)
    public function laporanPengajuanCuti(Request $request)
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
        
        return view('laporan.lap-10', compact('data', 'jenisCutis', 'statuses'));
    }

    public function exportLap10Pdf(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $status = $request->input('status');
        $jenisCutiId = $request->input('jenis_cuti_id');
        
        $data = $this->laporanService->historiPermohonan($tanggalMulai, $tanggalSelesai, $status, $jenisCutiId);
        $pdf = Pdf::loadView('laporan.pdf.lap-10', compact('data', 'tanggalMulai', 'tanggalSelesai'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan_pengajuan_cuti_' . date('Y-m-d') . '.pdf');
    }
}
