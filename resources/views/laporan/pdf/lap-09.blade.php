<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Pegawai</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h2>PEMERINTAH KOTA PADANG</h2>
        <h2>BADAN KEPEGAWAIAN DAERAH</h2>
        <p>Jl. Bagindo Azis Chan No. 4 Padang</p>
        <p>Telepon: (0751) 123456 | Email: bkd@padang.go.id</p>
        <hr style="margin-top: 10px; border: 1px solid #000;">
        <h3 style="margin-top: 15px; font-size: 13px;">LAPORAN DATA PEGAWAI</h3>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 10%;">NIP</th>
                <th style="width: 15%;">Nama Lengkap</th>
                <th style="width: 14%;">OPD</th>
                <th style="width: 12%;">Unit Kerja</th>
                <th style="width: 8%;">Golongan</th>
                <th style="width: 12%;">Jabatan</th>
                <th style="width: 8%;">Jenis Kepegawaian</th>
                <th style="width: 8%;">TMT PNS</th>
                <th style="width: 5%;">MK</th>
                <th style="width: 5%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $pegawai)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $pegawai->nip }}</td>
                <td>{{ $pegawai->nama_lengkap }}</td>
                <td style="font-size: 7px;">{{ $pegawai->opd->nama ?? '-' }}</td>
                <td style="font-size: 7px;">{{ $pegawai->unitKerja->nama ?? '-' }}</td>
                <td class="text-center">{{ $pegawai->golongan ?? '-' }}</td>
                <td style="font-size: 7px;">{{ $pegawai->jabatan_nama ?? '-' }}</td>
                <td class="text-center">{{ $pegawai->jenis_kepegawaian }}</td>
                <td class="text-center">{{ $pegawai->tmt_pns ? $pegawai->tmt_pns->format('d/m/Y') : '-' }}</td>
                <td class="text-center">{{ $pegawai->mk_tahun }}th {{ $pegawai->mk_bulan }}bl</td>
                <td class="text-center">{{ $pegawai->is_active ? 'Aktif' : 'Non-Aktif' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <p><strong>Total Pegawai:</strong> {{ $data->count() }} orang</p>
        <p><strong>Pegawai Aktif:</strong> {{ $data->where('is_active', true)->count() }} orang</p>
        <p><strong>Pegawai Non-Aktif:</strong> {{ $data->where('is_active', false)->count() }} orang</p>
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
