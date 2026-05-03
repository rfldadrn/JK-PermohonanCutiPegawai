<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Cuti Resmi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12pt; }
        .header { text-align: center; margin-bottom: 20px; }
        .content { margin: 0 40px; }
        .signature { margin-top: 60px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h3>PEMERINTAH KOTA PADANG</h3>
        <h4>SURAT IZIN CUTI</h4>
        <hr>
    </div>
    <div class="content">
        <p>Yang bertanda tangan di bawah ini, memberikan izin cuti kepada:</p>
        <table>
            <tr><td>Nama</td><td>: {{ $cuti->pegawai->nama_lengkap }}</td></tr>
            <tr><td>NIP</td><td>: {{ $cuti->pegawai->nip }}</td></tr>
            <tr><td>Jabatan</td><td>: {{ $cuti->pegawai->jabatan }}</td></tr>
            <tr><td>Unit Kerja</td><td>: {{ $cuti->pegawai->unitKerja->nama ?? '-' }}</td></tr>
        </table>
        <p>
            Untuk keperluan: <strong>{{ $cuti->jenis_cuti }}</strong><br>
            Selama: <strong>{{ $cuti->lama_hari }} hari</strong><br>
            Tanggal: <strong>{{ $cuti->tanggal_mulai }} s/d {{ $cuti->tanggal_selesai }}</strong>
        </p>
        <p>Demikian surat izin cuti ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
    </div>
    <div class="signature">
        <p>Padang, {{ now()->translatedFormat('d F Y') }}</p>
        <p>Pejabat Berwenang,</p>
        <br><br><br>
        <p><strong>{{ $cuti->pegawai->pejabatBerwenang->nama_lengkap ?? '..................' }}</strong></p>
    </div>
</body>
</html>
