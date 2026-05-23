<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sisa Hak Cuti Pegawai - {{ $tahun }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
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
            padding: 5px;
            text-align: left;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
            font-size: 9px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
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
        <h3 style="margin-top: 15px; font-size: 13px;">LAPORAN SISA HAK CUTI PEGAWAI</h3>
        <p>Tahun: {{ $tahun }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">NIP</th>
                <th style="width: 18%;">Nama</th>
                <th style="width: 17%;">OPD</th>
                <th style="width: 15%;">Unit Kerja</th>
                <th style="width: 13%;">Jenis Cuti</th>
                <th style="width: 7%;">Hak</th>
                <th style="width: 7%;">Terpakai</th>
                <th style="width: 6%;">Sisa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item['nip'] }}</td>
                <td>{{ $item['nama'] }}</td>
                <td style="font-size: 8px;">{{ $item['opd'] }}</td>
                <td style="font-size: 8px;">{{ $item['unit_kerja'] }}</td>
                <td>{{ $item['jenis_cuti'] }}</td>
                <td class="text-center">{{ $item['hak_cuti'] }}</td>
                <td class="text-center">{{ $item['terpakai'] }}</td>
                <td class="text-center">{{ $item['sisa'] }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Total:</th>
                <th class="text-center">{{ $data->sum('hak_cuti') }}</th>
                <th class="text-center">{{ $data->sum('terpakai') }}</th>
                <th class="text-center">{{ $data->sum('sisa') }}</th>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 30px; float: right; text-align: center;">
        <p style="margin: 0;">Padang, {{ date('d F Y') }}</p>
        <p style="margin: 0;">Kepala Badan Kepegawaian Daerah</p>
        <div style="height: 50px;"></div>
        <p style="margin: 0; text-decoration: underline; font-weight: bold;">_____________________</p>
        <p style="margin: 0;">NIP. _____________________</p>
    </div>
</body>
</html>
