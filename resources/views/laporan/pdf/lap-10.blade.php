<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengajuan Cuti</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            margin: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 3px 0;
            font-size: 14px;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: left;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
            font-size: 8px;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            display: inline-block;
            padding: 2px 5px;
            font-size: 7px;
            border-radius: 3px;
        }
        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }
        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }
        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        .badge-secondary {
            background-color: #e2e3e5;
            color: #383d41;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>PEMERINTAH KOTA PADANG</h2>
        <h2>BADAN KEPEGAWAIAN DAERAH</h2>
        <p>Jl. Bagindo Azis Chan No. 4 Padang</p>
        <p>Telepon: (0751) 123456 | Email: bkd@padang.go.id</p>
        <hr style="margin-top: 10px; border: 1px solid #000;">
        <h3 style="margin-top: 15px; font-size: 13px;">LAPORAN PENGAJUAN CUTI</h3>
        @if($tanggalMulai && $tanggalSelesai)
        <p>Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}</p>
        @else
        <p>Semua Periode</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 11%;">No. Permohonan</th>
                <th style="width: 10%;">NIP</th>
                <th style="width: 13%;">Nama</th>
                <th style="width: 14%;">OPD</th>
                <th style="width: 10%;">Jenis Cuti</th>
                <th style="width: 8%;">Tgl Mulai</th>
                <th style="width: 8%;">Tgl Selesai</th>
                <th style="width: 5%;">Hari</th>
                <th style="width: 9%;">Status</th>
                <th style="width: 9%;">Tgl Pengajuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $cuti)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td style="font-size: 7px;">{{ $cuti->nomor_permohonan }}</td>
                <td>{{ $cuti->pegawai->nip }}</td>
                <td>{{ $cuti->pegawai->nama }}</td>
                <td style="font-size: 7px;">{{ $cuti->pegawai->opd->nama ?? '-' }}</td>
                <td>{{ $cuti->jenisCuti->nama }}</td>
                <td class="text-center">{{ $cuti->tanggal_mulai->format('d/m/Y') }}</td>
                <td class="text-center">{{ $cuti->tanggal_selesai->format('d/m/Y') }}</td>
                <td class="text-center">{{ $cuti->jumlah_hari }}</td>
                <td class="text-center">
                    @if($cuti->status == 'DISETUJUI')
                        <span class="badge badge-success">Disetujui</span>
                    @elseif($cuti->status == 'DITOLAK')
                        <span class="badge badge-danger">Ditolak</span>
                    @elseif($cuti->status == 'MENUNGGU_ATASAN' || $cuti->status == 'MENUNGGU_PEJABAT')
                        <span class="badge badge-warning">Menunggu</span>
                    @elseif($cuti->status == 'DIBATALKAN')
                        <span class="badge badge-secondary">Dibatalkan</span>
                    @else
                        <span class="badge badge-secondary">Draft</span>
                    @endif
                </td>
                <td class="text-center">{{ $cuti->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <p><strong>Total Pengajuan:</strong> {{ $data->count() }}</p>
        <p><strong>Disetujui:</strong> {{ $data->where('status', 'DISETUJUI')->count() }} | 
        <strong>Ditolak:</strong> {{ $data->where('status', 'DITOLAK')->count() }} | 
        <strong>Menunggu:</strong> {{ $data->whereIn('status', ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT'])->count() }}</p>
    </div>

    <div style="margin-top: 30px; float: right; text-align: center;">
        <p style="margin: 0;">Padang, {{ date('d F Y') }}</p>
        <p style="margin: 0;">Kepala Badan Kepegawaian Daerah</p>
        <div style="height: 50px;"></div>
        <p style="margin: 0; text-decoration: underline; font-weight: bold;">_____________________</p>
        <p style="margin: 0;">NIP. _____________________</p>
    </div>
</body>
</html>
