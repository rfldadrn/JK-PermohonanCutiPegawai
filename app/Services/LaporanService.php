<?php

namespace App\Services;

use App\Models\PermohonanCuti;
use App\Models\Pegawai;
use App\Models\RiwayatCuti;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanService
{
    /**
     * LAP-01: Rekap Cuti Per Pegawai
     */
    public function rekapCutiPerPegawai(int $tahun, ?string $nip = null, ?string $nama = null)
    {
        $query = RiwayatCuti::with(['pegawai.opd', 'pegawai.unitKerja', 'jenisCuti'])
            ->where('tahun', $tahun);

        if ($nip) {
            $query->whereHas('pegawai', function ($q) use ($nip) {
                $q->where('nip', 'like', "%{$nip}%");
            });
        }

        if ($nama) {
            $query->whereHas('pegawai', function ($q) use ($nama) {
                $q->where('nama', 'like', "%{$nama}%");
            });
        }

        $riwayat = $query->get();

        // Format data untuk laporan
        return $riwayat->map(function ($item) {
            return [
                'nip' => $item->pegawai->nip ?? '-',
                'nama_lengkap' => $item->pegawai->nama ?? '-',
                'opd_nama' => $item->pegawai->opd->nama ?? '-',
                'unit_kerja_nama' => $item->pegawai->unitKerja->nama ?? '-',
                'kuota_cuti' => $item->hak_cuti ?? 0,
                'jumlah_cuti' => $item->terpakai ?? 0,
                'sisa_cuti' => ($item->hak_cuti ?? 0) - ($item->terpakai ?? 0),
            ];
        })->toArray();
    }

    /**
     * LAP-02: Rekap Cuti Per Unit Kerja
     */
    public function rekapCutiPerUnitKerja(int $tahun, ?string $opdKode = null, ?string $unitKerjaKode = null)
    {
        $query = PermohonanCuti::with(['pegawai.unitKerja', 'pegawai.opd', 'jenisCuti'])
            ->where('status', PermohonanCuti::STATUS_DISETUJUI)
            ->whereYear('tanggal_mulai', $tahun);

        if ($opdKode) {
            $query->whereHas('pegawai', function ($q) use ($opdKode) {
                $q->where('opd_id', $opdKode);
            });
        }

        if ($unitKerjaKode) {
            $query->whereHas('pegawai', function ($q) use ($unitKerjaKode) {
                $q->where('unit_kerja_id', $unitKerjaKode);
            });
        }

        $data = $query->get();

        // Group by unit kerja
        return $data->groupBy(function ($item) {
            return $item->pegawai->unit_kerja_id ?? 'Tanpa Unit Kerja';
        })->map(function ($items, $unitKerjaId) {
            $unitKerja = $items->first()->pegawai->unitKerja;
            return [
                'unit_kerja' => $unitKerja ? $unitKerja->nama : 'Tanpa Unit Kerja',
                'opd' => $unitKerja && $unitKerja->opd ? $unitKerja->opd->nama : '-',
                'total_permohonan' => $items->count(),
                'total_hari' => $items->sum('jumlah_hari'),
                'per_jenis_cuti' => $items->groupBy('jenis_cuti_id')->map(function ($jenisItems) {
                    return [
                        'jenis_cuti' => $jenisItems->first()->jenisCuti->nama,
                        'jumlah' => $jenisItems->count(),
                        'total_hari' => $jenisItems->sum('jumlah_hari'),
                    ];
                })->values(),
            ];
        })->values();
    }

    /**
     * LAP-03: Rekap Cuti Per Jenis Cuti
     */
    public function rekapCutiPerJenis(int $tahun, ?int $jenisCutiId = null)
    {
        $query = PermohonanCuti::with(['jenisCuti', 'pegawai'])
            ->where('status', PermohonanCuti::STATUS_DISETUJUI)
            ->whereYear('tanggal_mulai', $tahun);

        if ($jenisCutiId) {
            $query->where('jenis_cuti_id', $jenisCutiId);
        }

        $data = $query->get();

        return $data->groupBy('jenis_cuti_id')->map(function ($items) {
            $jenisCuti = $items->first()->jenisCuti;
            return [
                'jenis_cuti' => $jenisCuti->nama,
                'kode' => $jenisCuti->kode,
                'total_permohonan' => $items->count(),
                'total_hari' => $items->sum('jumlah_hari'),
                'total_pegawai' => $items->unique('pegawai_id')->count(),
            ];
        })->values();
    }

    /**
     * LAP-04: Rekap Cuti Per OPD
     */
    public function rekapCutiPerOpd(int $tahun, ?string $opdKode = null)
    {
        $query = PermohonanCuti::with(['pegawai.opd', 'jenisCuti'])
            ->where('status', PermohonanCuti::STATUS_DISETUJUI)
            ->whereYear('tanggal_mulai', $tahun);

        if ($opdKode) {
            $query->whereHas('pegawai', function ($q) use ($opdKode) {
                $q->where('opd_id', $opdKode);
            });
        }

        $data = $query->get();

        return $data->groupBy(function ($item) {
            return $item->pegawai->opd_id ?? 'Tanpa OPD';
        })->map(function ($items, $opdId) {
            $opd = $items->first()->pegawai->opd;
            return [
                'opd' => $opd ? $opd->nama : 'Tanpa OPD',
                'kode_opd' => $opdId,
                'total_permohonan' => $items->count(),
                'total_hari' => $items->sum('jumlah_hari'),
                'total_pegawai' => $items->unique('pegawai_id')->count(),
                'per_jenis_cuti' => $items->groupBy('jenis_cuti_id')->map(function ($jenisItems) {
                    return [
                        'jenis_cuti' => $jenisItems->first()->jenisCuti->nama,
                        'jumlah' => $jenisItems->count(),
                        'total_hari' => $jenisItems->sum('jumlah_hari'),
                    ];
                })->values(),
            ];
        })->values();
    }

    /**
     * LAP-05: Pegawai Sedang Cuti Hari Ini
     */
    public function pegawaiSedangCutiHariIni(?string $opdKode = null, ?string $unitKerjaKode = null)
    {
        $today = Carbon::today();

        $query = PermohonanCuti::with(['pegawai.unitKerja', 'pegawai.opd', 'jenisCuti'])
            ->where('status', PermohonanCuti::STATUS_DISETUJUI)
            ->where('tanggal_mulai', '<=', $today)
            ->where('tanggal_selesai', '>=', $today);

        if ($opdKode) {
            $query->whereHas('pegawai', function ($q) use ($opdKode) {
                $q->where('opd_id', $opdKode);
            });
        }

        if ($unitKerjaKode) {
            $query->whereHas('pegawai', function ($q) use ($unitKerjaKode) {
                $q->where('unit_kerja_id', $unitKerjaKode);
            });
        }

        return $query->get();
    }

    /**
     * LAP-06: Sisa Hak Cuti Seluruh Pegawai
     */
    public function sisaHakCutiPegawai(int $tahun, ?string $opdKode = null)
    {
        $query = RiwayatCuti::with(['pegawai.opd', 'pegawai.unitKerja', 'jenisCuti'])
            ->where('tahun', $tahun);

        if ($opdKode) {
            $query->whereHas('pegawai', function ($q) use ($opdKode) {
                $q->where('opd_id', $opdKode);
            });
        }

        return $query->get()->map(function ($riwayat) {
            return [
                'nip' => $riwayat->pegawai->nip,
                'nama' => $riwayat->pegawai->nama_lengkap,
                'opd' => $riwayat->pegawai->opd->nama ?? '-',
                'unit_kerja' => $riwayat->pegawai->unitKerja->nama ?? '-',
                'jenis_cuti' => $riwayat->jenisCuti->nama,
                'hak_cuti' => $riwayat->hak_cuti,
                'terpakai' => $riwayat->terpakai,
                'sisa' => $riwayat->sisa,
            ];
        });
    }

    /**
     * LAP-07: Histori Permohonan Cuti
     */
    public function historiPermohonan(?string $tanggalMulai = null, ?string $tanggalSelesai = null, ?string $status = null, ?int $jenisCutiId = null)
    {
        $query = PermohonanCuti::with(['pegawai', 'jenisCuti', 'atasan', 'pejabat']);

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('created_at', [$tanggalMulai, $tanggalSelesai]);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($jenisCutiId) {
            $query->where('jenis_cuti_id', $jenisCutiId);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * LAP-08: Master Data Pegawai
     */
    public function laporanDataPegawai(?string $opdKode = null, ?string $unitKerjaKode = null, ?string $statusAktif = null)
    {
        $query = Pegawai::with(['opd', 'unitKerja']);

        if ($opdKode) {
            $query->where('opd_id', $opdKode);
        }

        if ($unitKerjaKode) {
            $query->where('unit_kerja_id', $unitKerjaKode);
        }

        if ($statusAktif !== null) {
            $query->where('is_active', $statusAktif);
        }

        return $query->orderBy('nama')->get();
    }

    /**
     * Get statistik dashboard untuk admin
     */
    public function getStatistikDashboard()
    {
        $today = Carbon::today();
        $bulanIni = Carbon::now()->startOfMonth();
        $tahunIni = Carbon::now()->startOfYear();

        return [
            'cuti_hari_ini' => PermohonanCuti::where('status', PermohonanCuti::STATUS_DISETUJUI)
                ->where('tanggal_mulai', '<=', $today)
                ->where('tanggal_selesai', '>=', $today)
                ->count(),
            
            'permohonan_bulan_ini' => PermohonanCuti::whereBetween('created_at', [$bulanIni, now()])
                ->count(),
            
            'permohonan_tahun_ini' => PermohonanCuti::whereBetween('created_at', [$tahunIni, now()])
                ->count(),
            
            'menunggu_approval' => PermohonanCuti::whereIn('status', [
                PermohonanCuti::STATUS_MENUNGGU_ATASAN,
                PermohonanCuti::STATUS_MENUNGGU_PEJABAT,
            ])->count(),
            
            'disetujui_bulan_ini' => PermohonanCuti::where('status', PermohonanCuti::STATUS_DISETUJUI)
                ->whereBetween('tgl_persetujuan_pejabat', [$bulanIni, now()])
                ->count(),
            
            'ditolak_bulan_ini' => PermohonanCuti::where('status', PermohonanCuti::STATUS_DITOLAK)
                ->whereBetween('updated_at', [$bulanIni, now()])
                ->count(),
        ];
    }
}
