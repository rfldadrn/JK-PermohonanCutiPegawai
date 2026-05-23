<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Cuti Per Unit Kerja - {{ $tahun }}</title>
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
        .sub-table {
            width: 100%;
            margin: 5px 0;
        }
        .sub-table td {
            border: none;
            padding: 2px;
            font-size: 9px;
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
        <h3 style="margin-top: 15px; font-size: 13px;">LAPORAN REKAP CUTI PER UNIT KERJA</h3>
        <p>Tahun: {{ $tahun }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Unit Kerja</th>
                <th style="width: 25%;">OPD</th>
                <th style="width: 12%;">Total Permohonan</th>
                <th style="width: 12%;">Total Hari</th>
                <th style="width: 21%;">Rincian Per Jenis</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item['unit_kerja'] }}</td>
                <td>{{ $item['opd'] }}</td>
                <td class="text-center">{{ $item['total_permohonan'] }}</td>
                <td class="text-center">{{ $item['total_hari'] }} hari</td>
                <td style="padding: 2px;">
                    @foreach($item['per_jenis_cuti'] as $jenis)
                    <div style="font-size: 8px; margin: 1px 0;">
                        • {{ $jenis['jenis_cuti'] }}: {{ $jenis['jumlah'] }} ({{ $jenis['total_hari'] }} hari)
                    </div>
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total:</th>
                <th class="text-center">{{ $data->sum('total_permohonan') }}</th>
                <th class="text-center">{{ $data->sum('total_hari') }} hari</th>
                <th></th>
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
