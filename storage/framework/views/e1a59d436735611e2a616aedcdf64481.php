<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Formulir Permintaan dan Pemberian Cuti - <?php echo e($cuti->nomor_permohonan); ?></title>
    <style>
        @page {
            margin: 8mm 8mm 8mm 8mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            line-height: 1.15;
            color: #000;
            padding: 20px;
        }

        .header-right {
            text-align: right;
            margin-bottom: 4px;
            font-size: 9px;
            line-height: 1.2;
        }

        .doc-title {
            text-align: center;
            margin: 2px 0 4px;
        }

        .doc-title .main {
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.2px;
        }

        .doc-title .number {
            margin-top: 2px;
            font-size: 9.5px;
        }

        .section {
            margin-top: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed;
        }

        .frm,
        .frm th,
        .frm td {
            border: 0.8px solid #000;
        }

        .frm th,
        .frm td {
            padding: 2px 3px;
            vertical-align: top;
            font-size: 9.5px;
            word-wrap: break-word;
        }

        .sec-head {
            width: 100%;
            font-weight: 700;
            text-transform: uppercase;
            background: #f0f0f0;
        }

        .label-col {
            width: 25%;
            white-space: nowrap;
        }

        .separator-col {
            width: 1px;
            text-align: center;
        }

        .checkbox-cell {
            width: 20%;
            text-align: center;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
        }

        .checkmark {
            display: inline-block;
            font-size: 15px;
            font-weight: 700;
            line-height: 1;
        }

        .tight {
            line-height: 1.15;
        }

        .signature-box {
            text-align: center;
            min-height: 60px;
            padding: 1px;
        }

        .signature-box img {
            width: 50px;
            height: 50px;
            display: block;
            margin: 0 auto 2px;
        }

        .signature-box strong {
            display: block;
            max-width: 100%;
            white-space: normal;
            word-break: break-word;
            font-size: 8.8px;
            line-height: 1.1;
        }

        .signature-placeholder {
            width: 50px;
            height: 50px;
            margin: 0 auto 2px;
            border: 0.8px solid #000;
        }

        .small {
            font-size: 8.5px;
            line-height: 1.1;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <?php
        $pegawai = $cuti->pegawai;
        $namaPemohon = $pegawai->nama_lengkap ?? $pegawai->nama;
        $masaKerja = trim(($pegawai->mk_tahun ?? 0) . ' Tahun ' . ($pegawai->mk_bulan ?? 0) . ' Bulan');
        $isAtasanApproved = !is_null($cuti->tgl_persetujuan_atasan);
        $isPejabatApproved = $cuti->status === 'DISETUJUI';
        $isRejectedByAtasan = $cuti->status === 'DITOLAK' && is_null($cuti->tgl_persetujuan_atasan);
        $isRejectedByPejabat = $cuti->status === 'DITOLAK' && !is_null($cuti->tgl_persetujuan_atasan);

        $atasanDecision = [
            'disetujui' => $isAtasanApproved,
            'perubahan' => false,
            'ditangguhkan' => in_array($cuti->status, ['MENUNGGU_ATASAN']),
            'tidak_disetujui' => $isRejectedByAtasan,
        ];

        $pejabatDecision = [
            'disetujui' => $isPejabatApproved,
            'perubahan' => false,
            'ditangguhkan' => in_array($cuti->status, ['MENUNGGU_PEJABAT']) || $isRejectedByAtasan,
            'tidak_disetujui' => $isRejectedByPejabat,
        ];

        $rowFields = [
            ['label' => 'Nama', 'value' => $namaPemohon],
            ['label' => 'NIP', 'value' => $pegawai->nip ?? null],
            ['label' => 'Jabatan', 'value' => $pegawai->jabatan_nama ?? null],
            ['label' => 'Masa Kerja', 'value' => $masaKerja],
            ['label' => 'Unit Kerja', 'value' => $pegawai->unitKerja->nama ?? null],
        ];
    ?>

    <div class="header-right">
        <div><?php echo e($tempatTanggal); ?></div>
        <div>Kepada Yth</div>
        <div>Kepala Badan Kepegawaian dan Pengembangan SDM</div>
        <div>di Padang</div>
    </div>

    <div class="doc-title">
        <div class="main">FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</div>
        <div class="number">Nomor: <?php echo e($cuti->nomor_permohonan); ?></div>
    </div>

    <div class="section">
        <table class="frm">
            <tr>
                <td colspan="2" class="sec-head">I. DATA PEGAWAI</td>
            </tr>
            <?php $__currentLoopData = $rowFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(!empty($field['value'])): ?>
                <tr>
                    <td class="label-col"><?php echo e($field['label']); ?></td>
                    <td><?php echo e($field['value']); ?></td>
                </tr>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
    </div>

    <div class="section">
        <table class="frm">
            <tr>
                <td colspan="2" class="sec-head">II. JENIS CUTI YANG DIAMBIL</td>
            </tr>
            <tr>
                <th>Jenis Cuti</th>
                <th class="checkbox-cell">Pilihan</th>
            </tr>
            <?php $__currentLoopData = $jenisCutis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($jenis->nama); ?></td>
                <td class="checkbox-cell"><?php echo e($cuti->jenis_cuti_id === $jenis->id ? '✓' : ''); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
    </div>

    <div class="section">
        <table class="frm">
            <tr>
                <td class="sec-head">III. ALASAN CUTI</td>
            </tr>
            <tr>
                <td><?php echo e($cuti->keperluan ?: '-'); ?></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <table class="frm">
            <tr>
                <td colspan="4" class="sec-head">IV. LAMANYA CUTI</td>
            </tr>
            <tr>
                <td style="width:22%;">Selama <?php echo e($cuti->jumlah_hari); ?> hari</td>
                <td style="width:30%;">Mulai tanggal <?php echo e($cuti->tanggal_mulai->format('d-m-Y')); ?></td>
                <td style="width:8%; text-align:center;">s/d</td>
                <td><?php echo e($cuti->tanggal_selesai->format('d-m-Y')); ?></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <table class="frm">
            <tr>
                <td colspan="3" class="sec-head">V. CATATAN CUTI</td>
            </tr>
            <tr>
                <th style="width:16%;">Tahun</th>
                <th style="width:16%;">Sisa</th>
                <th>Keterangan</th>
            </tr>
            <?php $__currentLoopData = $catatanCuti; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $catatan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="nowrap"><?php echo e($catatan['tahun']); ?></td>
                <td><?php echo e($catatan['sisa']); ?></td>
                <td><?php echo e($catatan['keterangan']); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
    </div>

    <div class="section">
        <table class="frm">
            <tr>
                <td colspan="2" class="sec-head">VI. ALAMAT SELAMA MENJALANKAN CUTI</td>
            </tr>
            <tr>
                <td style="width:56%;" class="tight">
                    <div>Alamat: <?php echo e($cuti->alamat_cuti ?: '-'); ?></div>
                    <div>Telp: <?php echo e($cuti->no_telp_cuti ?: '-'); ?></div>
                </td>
                <td>
                    <div class="small" style="text-align:center;">Hormat saya,</div>
                    <div class="signature-box">
                        <?php if($qrPemohon): ?>
                            <img src="data:image/svg+xml;base64,<?php echo e($qrPemohon); ?>" alt="QR Pemohon">
                        <?php else: ?>
                            <div class="signature-placeholder"></div>
                        <?php endif; ?>
                        <div><strong><?php echo e($namaPemohon); ?></strong></div>
                        <div class="small">NIP. <?php echo e($pegawai->nip); ?></div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <table class="frm">
            <tr>
                <td colspan="5" class="sec-head">VII. PERTIMBANGAN ATASAN LANGSUNG</td>
            </tr>
            <tr>
                <th style="width:15%;">Disetujui</th>
                <th style="width:15%;">Perubahan</th>
                <th style="width:15%;">Ditangguhkan</th>
                <th style="width:15%;">Tidak Disetujui</th>
                <th style="width:40%;">Paraf</th>
            </tr>
            <tr>
                <td class="checkbox-cell"><?php echo $atasanDecision['disetujui'] ? '<span class="checkmark">&#10003;</span>' : ''; ?></td>
                <td class="checkbox-cell"><?php echo $atasanDecision['perubahan'] ? '<span class="checkmark">&#10003;</span>' : ''; ?></td>
                <td class="checkbox-cell"><?php echo $atasanDecision['ditangguhkan'] ? '<span class="checkmark">&#10003;</span>' : ''; ?></td>
                <td class="checkbox-cell"><?php echo $atasanDecision['tidak_disetujui'] ? '<span class="checkmark">&#10003;</span>' : ''; ?></td>
                <td rowspan="2" class="signature-box">
                    <?php if($qrAtasan): ?>
                        <img src="data:image/svg+xml;base64,<?php echo e($qrAtasan); ?>" alt="QR Atasan">
                    <?php else: ?>
                        <div class="signature-placeholder"></div>
                    <?php endif; ?>
                    <div><strong><?php echo e($cuti->atasan->nama_lengkap ?? $cuti->atasan->nama ?? '-'); ?></strong></div>
                    <div class="small">NIP. <?php echo e($cuti->atasan->nip ?? '-'); ?></div>
                </td>
            </tr>
            <tr>
                <td colspan="4" class="small">Catatan: <?php echo e($cuti->catatan_atasan ?: ($isRejectedByAtasan ? ($cuti->catatan_penolakan ?: '-') : '-')); ?></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <table class="frm">
            <tr>
                <td colspan="5" class="sec-head">VIII. KEPUTUSAN PEJABAT BERWENANG MEMBERIKAN CUTI</td>
            </tr>
            <tr>
                <th style="width:15%;">Disetujui</th>
                <th style="width:15%;">Perubahan</th>
                <th style="width:15%;">Ditangguhkan</th>
                <th style="width:15%;">Tidak Disetujui</th>
                <th style="width:40%;">Paraf</th>
            </tr>
            <tr>
                <td class="checkbox-cell"><?php echo $pejabatDecision['disetujui'] ? '<span class="checkmark">&#10003;</span>' : ''; ?></td>
                <td class="checkbox-cell"><?php echo $pejabatDecision['perubahan'] ? '<span class="checkmark">&#10003;</span>' : ''; ?></td>
                <td class="checkbox-cell"><?php echo $pejabatDecision['ditangguhkan'] ? '<span class="checkmark">&#10003;</span>' : ''; ?></td>
                <td class="checkbox-cell"><?php echo $pejabatDecision['tidak_disetujui'] ? '<span class="checkmark">&#10003;</span>' : ''; ?></td>
                <td rowspan="2" class="signature-box">
                    <?php if($qrPejabat): ?>
                        <img src="data:image/svg+xml;base64,<?php echo e($qrPejabat); ?>" alt="QR Pejabat">
                    <?php else: ?>
                        <div class="signature-placeholder"></div>
                    <?php endif; ?>
                    <div><strong><?php echo e($cuti->pejabat->nama_lengkap ?? $cuti->pejabat->nama ?? '-'); ?></strong></div>
                    <div class="small">NIP. <?php echo e($cuti->pejabat->nip ?? '-'); ?></div>
                </td>
            </tr>
            <tr>
                <td colspan="4" class="small">Catatan: <?php echo e($cuti->catatan_pejabat ?: ($isRejectedByPejabat ? ($cuti->catatan_penolakan ?: '-') : '-')); ?></td>
            </tr>
        </table>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/laporan/pdf/surat-cuti.blade.php ENDPATH**/ ?>