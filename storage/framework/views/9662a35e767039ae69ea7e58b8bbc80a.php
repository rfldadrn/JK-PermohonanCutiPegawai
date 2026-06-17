

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Permohonan Cuti</h1>
            <p class="mt-1 text-sm text-gray-500">Informasi lengkap permohonan cuti Anda</p>
        </div>
        <a href="<?php echo e(route('cuti.index')); ?>" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Kembali
        </a>
    </div>

    <!-- Status Badge -->
    <div class="mb-6">
        <?php
            $statusConfig = [
                'MENUNGGU_ATASAN' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'label' => 'Menunggu Persetujuan Atasan'],
                'MENUNGGU_PEJABAT' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'label' => 'Menunggu Persetujuan Pejabat'],
                'DISETUJUI' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'label' => 'Disetujui'],
                'DITOLAK' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => 'Ditolak'],
                'DIBATALKAN' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => 'Dibatalkan'],
            ];
            $status = $statusConfig[$cuti->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => $cuti->status];
        ?>
        <div class="inline-flex items-center rounded-full <?php echo e($status['bg']); ?> px-4 py-2 text-sm font-semibold <?php echo e($status['text']); ?>">
            <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                <circle cx="10" cy="10" r="4"/>
            </svg>
            <?php echo e($status['label']); ?>

        </div>

        <?php if($cuti->status === 'DITOLAK' && $cuti->catatan_penolakan): ?>
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                <p class="text-sm font-semibold text-red-800">Keterangan Ditolak</p>
                <p class="mt-1 text-sm text-red-700"><?php echo e($cuti->catatan_penolakan); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <div class="space-y-6">
        <!-- Informasi Permohonan Card -->
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Informasi Permohonan</h3>
            </div>
            <div class="px-6 py-6">
                <dl class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                    <!-- Nomor Permohonan -->
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Nomor Permohonan</dt>
                        <dd class="mt-1 text-base font-semibold text-gray-900"><?php echo e($cuti->nomor_permohonan); ?></dd>
                    </div>

                    <!-- Jenis Cuti -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Jenis Cuti</dt>
                        <dd class="mt-1 text-base text-gray-900"><?php echo e($cuti->jenisCuti->nama ?? '-'); ?></dd>
                    </div>

                    <!-- Jumlah Hari -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Jumlah Hari</dt>
                        <dd class="mt-1 text-base text-gray-900"><?php echo e($cuti->jumlah_hari); ?> hari kerja</dd>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Mulai</dt>
                        <dd class="mt-1 text-base text-gray-900"><?php echo e(\Carbon\Carbon::parse($cuti->tanggal_mulai)->locale('id')->isoFormat('dddd, D MMMM YYYY')); ?></dd>
                    </div>

                    <!-- Tanggal Selesai -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Selesai</dt>
                        <dd class="mt-1 text-base text-gray-900"><?php echo e(\Carbon\Carbon::parse($cuti->tanggal_selesai)->locale('id')->isoFormat('dddd, D MMMM YYYY')); ?></dd>
                    </div>

                    <!-- Alamat Cuti -->
                    <?php if($cuti->alamat_cuti): ?>
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Alamat Selama Cuti</dt>
                        <dd class="mt-1 text-base text-gray-900"><?php echo e($cuti->alamat_cuti); ?></dd>
                    </div>
                    <?php endif; ?>

                    <!-- Alasan -->
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Keperluan/Alasan Cuti</dt>
                        <dd class="mt-1 text-base text-gray-900"><?php echo e($cuti->keperluan ?? '-'); ?></dd>
                    </div>

                    <!-- No. Telepon Selama Cuti -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">No. Telepon Selama Cuti</dt>
                        <dd class="mt-1 text-base text-gray-900"><?php echo e($cuti->no_telp_cuti ?? '-'); ?></dd>
                    </div>

                    <!-- Dokumen Pendukung -->
                    <?php if($dokumenUrl): ?>
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Dokumen Pendukung</dt>
                        <dd class="mt-2">
                            <a href="<?php echo e(asset('storage/' . $cuti->dokumen_pendukung)); ?>" target="_blank" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                Lihat Dokumen
                            </a>
                        </dd>
                    </div>
                    <?php endif; ?>

                    <!-- Tanggal Pengajuan -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Pengajuan</dt>
                        <dd class="mt-1 text-base text-gray-900"><?php echo e(\Carbon\Carbon::parse($cuti->created_at)->locale('id')->isoFormat('D MMMM YYYY, HH:mm')); ?></dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Timeline Approval Card -->
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Timeline Persetujuan</h3>
            </div>
            <div class="px-6 py-6">
                <div class="flow-root">
                    <ul role="list" class="-mb-8">
                        <!-- Pengajuan -->
                        <li>
                            <div class="relative pb-8">
                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-500 ring-8 ring-white">
                                            <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Permohonan Diajukan</p>
                                            <p class="text-sm text-gray-500">oleh <?php echo e($cuti->pegawai->nama ?? 'Pegawai'); ?></p>
                                        </div>
                                        <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                            <?php echo e(\Carbon\Carbon::parse($cuti->created_at)->locale('id')->diffForHumans()); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <!-- Persetujuan Atasan -->
                        <li>
                            <div class="relative pb-8">
                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <?php if($cuti->status == 'MENUNGGU_ATASAN'): ?>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-500 ring-8 ring-white">
                                                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </span>
                                        <?php elseif($cuti->tgl_persetujuan_atasan): ?>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-500 ring-8 ring-white">
                                                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            </span>
                                        <?php else: ?>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-300 ring-8 ring-white">
                                                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <circle cx="10" cy="10" r="3"/>
                                                </svg>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Persetujuan Atasan</p>
                                            <p class="text-sm text-gray-500"><?php echo e($cuti->atasan->nama ?? 'Belum ditentukan'); ?></p>
                                            <?php if($cuti->catatan_atasan): ?>
                                                <p class="mt-1 text-sm text-gray-600"><em>"<?php echo e($cuti->catatan_atasan); ?>"</em></p>
                                            <?php endif; ?>
                                            <?php if($cuti->status == 'DITOLAK' && !$cuti->tgl_persetujuan_atasan && $cuti->catatan_penolakan): ?>
                                                <p class="mt-1 text-sm text-red-700"><strong>Keterangan Ditolak:</strong> <?php echo e($cuti->catatan_penolakan); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <?php if($cuti->tgl_persetujuan_atasan): ?>
                                            <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                                <?php echo e(\Carbon\Carbon::parse($cuti->tgl_persetujuan_atasan)->locale('id')->diffForHumans()); ?>

                                            </div>
                                        <?php else: ?>
                                            <div class="whitespace-nowrap text-right text-sm text-yellow-600">
                                                Menunggu
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <!-- Persetujuan Pejabat -->
                        <li>
                            <div class="relative pb-8">
                                <div class="relative flex space-x-3">
                                    <div>
                                        <?php if($cuti->status == 'MENUNGGU_PEJABAT'): ?>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-500 ring-8 ring-white">
                                                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </span>
                                        <?php elseif($cuti->status == 'DISETUJUI'): ?>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-500 ring-8 ring-white">
                                                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            </span>
                                        <?php elseif($cuti->status == 'DITOLAK'): ?>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-red-500 ring-8 ring-white">
                                                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                            </span>
                                        <?php else: ?>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-300 ring-8 ring-white">
                                                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <circle cx="10" cy="10" r="3"/>
                                                </svg>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Persetujuan Pejabat Berwenang</p>
                                            <p class="text-sm text-gray-500"><?php echo e($cuti->pejabat->nama ?? 'Belum ditentukan'); ?></p>
                                            <?php if($cuti->catatan_pejabat): ?>
                                                <p class="mt-1 text-sm text-gray-600"><em>"<?php echo e($cuti->catatan_pejabat); ?>"</em></p>
                                            <?php endif; ?>
                                            <?php if($cuti->status == 'DITOLAK' && $cuti->tgl_persetujuan_atasan && $cuti->catatan_penolakan): ?>
                                                <p class="mt-1 text-sm text-red-700"><strong>Keterangan Ditolak:</strong> <?php echo e($cuti->catatan_penolakan); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <?php if($cuti->tgl_persetujuan_pejabat): ?>
                                            <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                                <?php echo e(\Carbon\Carbon::parse($cuti->tgl_persetujuan_pejabat)->locale('id')->diffForHumans()); ?>

                                            </div>
                                        <?php elseif($cuti->status == 'MENUNGGU_PEJABAT'): ?>
                                            <div class="whitespace-nowrap text-right text-sm text-blue-600">
                                                Menunggu
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between">
            <a href="<?php echo e(route('cuti.index')); ?>" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>

            <div class="flex items-center gap-3">
                <?php if($cuti->status === 'DISETUJUI'): ?>
                    <a href="<?php echo e(route('cuti.surat-pdf', $cuti->id)); ?>" target="_blank" class="inline-flex items-center rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700 shadow-sm hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        Cetak Surat Cuti
                    </a>
                <?php endif; ?>

                <?php if(in_array($cuti->status, ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT'])): ?>
                    <form action="<?php echo e(route('cuti.cancel', $cuti->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan permohonan cuti ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <button type="submit" class="inline-flex items-center rounded-lg border border-red-300 bg-white px-4 py-2 text-sm font-medium text-red-700 shadow-sm hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Batalkan Permohonan
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/cuti/show.blade.php ENDPATH**/ ?>