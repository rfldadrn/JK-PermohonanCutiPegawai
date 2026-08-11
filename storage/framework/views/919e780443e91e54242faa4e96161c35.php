<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Cuti Per Pegawai - <?php echo e($tahun); ?></title>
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
        <?php echo $__env->make('laporan.pdf.partials.kopsurat', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <hr style="margin-top: 10px; border: 1px solid #000;">
        <h3 style="margin-top: 20px;">LAPORAN REKAP CUTI PER PEGAWAI</h3>
        <p>Tahun: <?php echo e($tahun); ?></p>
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
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="text-center"><?php echo e($index + 1); ?></td>
                <td><?php echo e($item['nip']); ?></td>
                <td><?php echo e($item['nama_lengkap']); ?></td>
                <td><?php echo e($item['opd_nama']); ?></td>
                <td><?php echo e($item['unit_kerja_nama']); ?></td>
                <td class="text-center"><?php echo e($item['kuota_cuti']); ?></td>
                <td class="text-center"><?php echo e($item['jumlah_cuti']); ?></td>
                <td class="text-center"><?php echo e($item['sisa_cuti']); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right">Total:</th>
                <th class="text-center"><?php echo e(array_sum(array_column($data, 'kuota_cuti'))); ?></th>
                <th class="text-center"><?php echo e(array_sum(array_column($data, 'jumlah_cuti'))); ?></th>
                <th class="text-center"><?php echo e(array_sum(array_column($data, 'sisa_cuti'))); ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?php echo e(date('d/m/Y H:i:s')); ?></p>
        <p>Badan Kepegawaian Daerah Kota Padang</p>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/laporan/pdf/lap-01.blade.php ENDPATH**/ ?>