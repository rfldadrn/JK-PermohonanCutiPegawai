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
        <?php echo $__env->make('laporan.pdf.partials.kopsurat', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <hr style="margin-top: 10px; border: 1px solid #000;">
        <h3 style="margin-top: 15px; font-size: 13px;">LAPORAN DATA PEGAWAI</h3>
        <p>Tanggal Cetak: <?php echo e(date('d F Y')); ?></p>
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
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pegawai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="text-center"><?php echo e($index + 1); ?></td>
                <td><?php echo e($pegawai->nip); ?></td>
                <td><?php echo e($pegawai->nama_lengkap); ?></td>
                <td style="font-size: 7px;"><?php echo e($pegawai->opd->nama ?? '-'); ?></td>
                <td style="font-size: 7px;"><?php echo e($pegawai->unitKerja->nama ?? '-'); ?></td>
                <td class="text-center"><?php echo e($pegawai->golongan ?? '-'); ?></td>
                <td style="font-size: 7px;"><?php echo e($pegawai->jabatan_nama ?? '-'); ?></td>
                <td class="text-center"><?php echo e($pegawai->jenis_kepegawaian); ?></td>
                <td class="text-center"><?php echo e($pegawai->tmt_pns ? $pegawai->tmt_pns->format('d/m/Y') : '-'); ?></td>
                <td class="text-center"><?php echo e($pegawai->mk_tahun); ?>th <?php echo e($pegawai->mk_bulan); ?>bl</td>
                <td class="text-center"><?php echo e($pegawai->is_active ? 'Aktif' : 'Non-Aktif'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <p><strong>Total Pegawai:</strong> <?php echo e($data->count()); ?> orang</p>
        <p><strong>Pegawai Aktif:</strong> <?php echo e($data->where('is_active', true)->count()); ?> orang</p>
        <p><strong>Pegawai Non-Aktif:</strong> <?php echo e($data->where('is_active', false)->count()); ?> orang</p>
    </div>

    <div style="margin-top: 30px; float: right; text-align: center;">
        <p style="margin: 0;">Padang, <?php echo e(date('d F Y')); ?></p>
        <p style="margin: 0;">Kepala Badan Kepegawaian Daerah</p>
        <div style="height: 50px;"></div>
        <p style="margin: 0; text-decoration: underline; font-weight: bold;">_____________________</p>
        <p style="margin: 0;">NIP. _____________________</p>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/laporan/pdf/lap-09.blade.php ENDPATH**/ ?>