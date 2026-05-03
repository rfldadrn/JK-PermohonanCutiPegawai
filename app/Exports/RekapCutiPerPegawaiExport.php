<?php

namespace App\Exports;

use App\Services\LaporanService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapCutiPerPegawaiExport implements FromCollection, WithHeadings
{
    protected $tahun;
    protected $nip;
    protected $nama;

    public function __construct($tahun = null, $nip = null, $nama = null)
    {
        $this->tahun = $tahun ?? date('Y');
        $this->nip = $nip;
        $this->nama = $nama;
    }

    public function collection()
    {
        $service = new LaporanService();
        $data = $service->rekapCutiPerPegawai($this->tahun, $this->nip, $this->nama);
        
        // Convert to indexed array for Excel export
        return collect($data)->map(function ($item) {
            return [
                $item['nip'],
                $item['nama_lengkap'],
                $item['opd_nama'],
                $item['unit_kerja_nama'],
                $item['kuota_cuti'],
                $item['jumlah_cuti'],
                $item['sisa_cuti'],
            ];
        });
    }

    public function headings(): array
    {
        return [
            'NIP',
            'Nama Lengkap',
            'OPD',
            'Unit Kerja',
            'Kuota Cuti',
            'Cuti Diambil',
            'Sisa Cuti',
        ];
    }
}
