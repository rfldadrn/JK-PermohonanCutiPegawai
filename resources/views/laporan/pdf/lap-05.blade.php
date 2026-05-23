<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pegawai Sedang Cuti Hari Ini</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
        }
        .header p {
            margin: 3px 0;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .info-box {
            background-color: #e3f2fd;
            padding: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #2196f3;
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
        <h3 style="margin-top: 20px;">LAPORAN PEGAWAI SEDANG CUTI HARI INI</h3>
        <p>Tanggal: {{ date('d F Y') }}</p>
    </div>

    <div class="info-box">
        <strong>Total Pegawai Cuti:</strong> {{ $data->count() }} orang
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">NIP</th>
                <th style="width: 20%;">Nama</th>
                <th style="width: 20%;">OPD</th>
                <th style="width: 15%;">Jenis Cuti</th>
                <th style="width: 10%;">Tanggal Mulai</th>
                <th style="width: 10%;">Tanggal Selesai</th>
                <th style="width: 5%;">Hari</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $cuti)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $cuti->pegawai->nip }}</td>
                <td>{{ $cuti->pegawai->nama_lengkap }}</td>
                <td>{{ $cuti->pegawai->opd->nama ?? '-' }}</td>
                <td>{{ $cuti->jenisCuti->nama }}</td>
                <td class="text-center">{{ $cuti->tanggal_mulai->format('d/m/Y') }}</td>
                <td class="text-center">{{ $cuti->tanggal_selesai->format('d/m/Y') }}</td>
                <td class="text-center">{{ $cuti->jumlah_hari }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada pegawai yang sedang cuti hari ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center;">
        <p style="margin: 0;">Padang, {{ date('d F Y') }}</p>
        <p style="margin: 0;">Kepala Badan Kepegawaian Daerah</p>
        <div style="height: 60px;"></div>
        <p style="margin: 0; text-decoration: underline; font-weight: bold;">_____________________</p>
        <p style="margin: 0;">NIP. _____________________</p>
    </div>
</body>
</html>
