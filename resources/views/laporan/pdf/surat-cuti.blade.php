<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keputusan Cuti - {{ $cuti->nomor_permohonan }}</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12px;
            line-height: 1.6;
            margin: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 14px;
        }
        .content {
            margin-top: 20px;
        }
        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            margin: 20px 0;
        }
        table td {
            padding: 5px;
            vertical-align: top;
        }
        .ttd {
            margin-top: 50px;
            float: right;
            text-align: center;
            width: 250px;
        }
        .ttd-space {
            height: 80px;
        }
    </style>
</head>
<body>
    <div class="kop-surat">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 15%; text-align: center;">
                    <img src="{{ public_path('images/logo-padang.png') }}" alt="Logo" style="width: 60px;" onerror="this.style.display='none'">
                </td>
                <td style="width: 85%; text-align: center;">
                    <h2 style="margin: 0; font-size: 16px;">PEMERINTAH KOTA PADANG</h2>
                    <h2 style="margin: 0; font-size: 16px;">{{ strtoupper($cuti->pegawai->opd->nama ?? 'BADAN KEPEGAWAIAN DAERAH') }}</h2>
                    <p style="margin: 5px 0; font-size: 11px;">Jl. Bagindo Azis Chan No. 4 Padang | Telepon: (0751) 123456</p>
                    <p style="margin: 5px 0; font-size: 11px;">Email: {{ $cuti->pegawai->opd->email ?? 'bkd@padang.go.id' }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <div style="text-align: center; margin-bottom: 20px;">
            <h3 style="text-decoration: underline; margin: 10px 0;">SURAT KEPUTUSAN CUTI</h3>
            <p style="margin: 5px 0;">Nomor: {{ $cuti->nomor_permohonan }}</p>
        </div>

        <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>

        <table style="border: none; margin-left: 30px;">
            <tr>
                <td style="width: 30%;">Nama</td>
                <td style="width: 5%;">:</td>
                <td>{{ $cuti->pegawai->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>:</td>
                <td>{{ $cuti->pegawai->nip }}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>{{ $cuti->pegawai->jabatan_nama ?? '-' }}</td>
            </tr>
            <tr>
                <td>Unit Kerja</td>
                <td>:</td>
                <td>{{ $cuti->pegawai->unitKerja->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td>Masa Kerja</td>
                <td>:</td>
                <td>{{ $cuti->pegawai->mk_tahun }} Tahun {{ $cuti->pegawai->mk_bulan }} Bulan</td>
            </tr>
        </table>

        <p style="margin-top: 20px;">Telah diberikan izin {{ $cuti->jenisCuti->nama }} dengan keterangan sebagai berikut:</p>

        <table style="border: none; margin-left: 30px;">
            <tr>
                <td style="width: 30%;">Jenis Cuti</td>
                <td style="width: 5%;">:</td>
                <td>{{ $cuti->jenisCuti->nama }}</td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td>:</td>
                <td>{{ $cuti->keperluan }}</td>
            </tr>
            <tr>
                <td>Tanggal Mulai</td>
                <td>:</td>
                <td>{{ $cuti->tanggal_mulai->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>Tanggal Selesai</td>
                <td>:</td>
                <td>{{ $cuti->tanggal_selesai->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>Jumlah Hari</td>
                <td>:</td>
                <td>{{ $cuti->jumlah_hari }} hari kerja</td>
            </tr>
            <tr>
                <td>Alamat Selama Cuti</td>
                <td>:</td>
                <td>{{ $cuti->alamat_cuti ?? '-' }}</td>
            </tr>
            <tr>
                <td>Telepon</td>
                <td>:</td>
                <td>{{ $cuti->no_telp_cuti ?? '-' }}</td>
            </tr>
        </table>

        <p style="margin-top: 20px;">Demikian surat keputusan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>

        <div class="ttd">
            <p>Padang, {{ now()->format('d F Y') }}</p>
            <p><strong>Kepala {{ $cuti->pegawai->opd->nama ?? 'Badan Kepegawaian Daerah' }}</strong></p>
            <div class="ttd-space"></div>
            <p><strong><u>{{ $cuti->pejabat->nama_lengkap ?? '________________________' }}</u></strong></p>
            <p>NIP. {{ $cuti->pejabat->nip ?? '________________________' }}</p>
        </div>

        <div style="clear: both;"></div>

        @if($cuti->atasan)
        <div style="margin-top: 50px; border-top: 1px solid #ccc; padding-top: 10px;">
            <p style="font-size: 10px; font-style: italic;">
                Disetujui oleh:<br>
                Atasan Langsung: {{ $cuti->atasan->nama_lengkap }} ({{ $cuti->tgl_persetujuan_atasan?->format('d/m/Y') }})<br>
                @if($cuti->pejabat)
                Pejabat Berwenang: {{ $cuti->pejabat->nama_lengkap }} ({{ $cuti->tgl_persetujuan_pejabat?->format('d/m/Y') }})
                @endif
            </p>
        </div>
        @endif
    </div>
</body>
</html>
