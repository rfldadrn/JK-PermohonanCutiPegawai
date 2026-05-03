<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Cuti Per Pegawai - {{ $tahun }}</title>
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
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 40px;
            font-size: 10px;
            text-align: right;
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
        <h3 style="margin-top: 20px;">LAPORAN REKAP CUTI PER PEGAWAI</h3>
        <p>Tahun: {{ $tahun }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">NIP</th>
                <th style="width: 20%;">Nama Pegawai</th>
                <th style="width: 20%;">OPD</th>
                <th style="width: 15%;">Unit Kerja</th>
                <th style="width: 8%;">Kuota</th>
                <th style="width: 8%;">Terpakai</th>
                <th style="width: 9%;">Sisa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item['nip'] }}</td>
                <td>{{ $item['nama_lengkap'] }}</td>
                <td>{{ $item['opd_nama'] }}</td>
                <td>{{ $item['unit_kerja_nama'] }}</td>
                <td class="text-center">{{ $item['kuota_cuti'] }}</td>
                <td class="text-center">{{ $item['jumlah_cuti'] }}</td>
                <td class="text-center">{{ $item['sisa_cuti'] }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right">Total:</th>
                <th class="text-center">{{ array_sum(array_column($data, 'kuota_cuti')) }}</th>
                <th class="text-center">{{ array_sum(array_column($data, 'jumlah_cuti')) }}</th>
                <th class="text-center">{{ array_sum(array_column($data, 'sisa_cuti')) }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
        <p>Badan Kepegawaian Daerah Kota Padang</p>
    </div>
</body>
</html>
