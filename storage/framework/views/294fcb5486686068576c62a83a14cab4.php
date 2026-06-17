

<?php $__env->startSection('page-title', 'Dashboard Pegawai'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fadeIn">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl shadow-lg p-6 text-white mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Selamat Datang, <?php echo e(Auth::user()->nama); ?>!</h2>
                <p class="mt-1 text-primary-100">NIP: <?php echo e(Auth::user()->nip); ?> | <?php echo e(Auth::user()->unitKerja->nama ?? '-'); ?></p>
            </div>
            <div class="hidden md:block">
                <svg class="h-16 w-16 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <?php
            $tahunIni = date('Y');
            $riwayatCutiTahunan = Auth::user()->riwayatCuti()->where('tahun', $tahunIni)->where('jenis_cuti_id', 1)->first();
            $totalPermohonan = Auth::user()->permohonanCuti()->count();
            $permohonanMenunggu = Auth::user()->permohonanCuti()->whereIn('status', ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT'])->count();
            $permohonanDisetujui = Auth::user()->permohonanCuti()->where('status', 'DISETUJUI')->count();
        ?>

        <!-- Saldo Cuti Tahunan -->
        <div class="stat-card">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-12 w-12 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </div>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Sisa Cuti Tahunan</p>
                    <div class="flex items-baseline">
                        <p class="text-2xl font-bold text-gray-900"><?php echo e($riwayatCutiTahunan->sisa ?? 12); ?></p>
                        <p class="ml-2 text-sm text-gray-500">dari <?php echo e($riwayatCutiTahunan->hak_cuti ?? 12); ?> hari</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Permohonan -->
        <div class="stat-card">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-12 w-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Total Permohonan</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($totalPermohonan); ?></p>
                </div>
            </div>
        </div>

        <!-- Menunggu Persetujuan -->
        <div class="stat-card">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-12 w-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                        <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Menunggu Persetujuan</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($permohonanMenunggu); ?></p>
                </div>
            </div>
        </div>

        <!-- Disetujui -->
        <div class="stat-card">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-12 w-12 rounded-lg bg-primary-100 flex items-center justify-center">
                        <svg class="h-6 w-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Disetujui</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($permohonanDisetujui); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Quick Actions Card -->
        <div class="card">
            <h3 class="card-header">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="<?php echo e(route('cuti.create')); ?>" class="flex items-center justify-between p-3 rounded-lg border border-gray-200 hover:bg-primary-50 hover:border-primary-300 transition-all group">
                    <div class="flex items-center">
                        <div class="h-10 w-10 rounded-lg bg-primary-100 flex items-center justify-center group-hover:bg-primary-200">
                            <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-900">Ajukan Cuti Baru</span>
                    </div>
                    <svg class="h-5 w-5 text-gray-400 group-hover:text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </a>

                <a href="<?php echo e(route('cuti.index')); ?>" class="flex items-center justify-between p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-all group">
                    <div class="flex items-center">
                        <div class="h-10 w-10 rounded-lg bg-gray-100 flex items-center justify-center">
                            <svg class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-900">Lihat Riwayat Cuti</span>
                    </div>
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Riwayat Cuti Terbaru -->
        <div class="card lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Permohonan Terbaru</h3>
                <a href="<?php echo e(route('cuti.index')); ?>" class="text-sm font-medium text-primary-600 hover:text-primary-700">
                    Lihat Semua →
                </a>
            </div>
            <div class="overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-3 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor</th>
                                <th class="px-3 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Cuti</th>
                                <th class="px-3 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-3 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__empty_1 = true; $__currentLoopData = Auth::user()->permohonanCuti()->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cuti): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <a href="<?php echo e(route('cuti.show', $cuti->id)); ?>" class="text-primary-600 hover:text-primary-900">
                                            <?php echo e($cuti->nomor_permohonan); ?>

                                        </a>
                                    </td>
                                    <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo e($cuti->jenisCuti->nama ?? '-'); ?></td>
                                    <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?php echo e($cuti->tanggal_mulai->format('d M Y')); ?> - <?php echo e($cuti->tanggal_selesai->format('d M Y')); ?>

                                    </td>
                                    <td class="px-3 py-4 whitespace-nowrap">
                                        <?php if($cuti->status == 'DISETUJUI'): ?>
                                            <span class="badge badge-success">Disetujui</span>
                                        <?php elseif($cuti->status == 'DITOLAK'): ?>
                                            <span class="badge badge-danger">Ditolak</span>
                                        <?php elseif($cuti->status == 'MENUNGGU_ATASAN'): ?>
                                            <span class="badge badge-warning">Menunggu Atasan</span>
                                        <?php elseif($cuti->status == 'MENUNGGU_PEJABAT'): ?>
                                            <span class="badge badge-info">Menunggu Pejabat</span>
                                        <?php else: ?>
                                            <span class="badge bg-gray-100 text-gray-800"><?php echo e($cuti->status); ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-3 py-8 text-center text-sm text-gray-500">
                                        Belum ada permohonan cuti
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/dashboard/pegawai.blade.php ENDPATH**/ ?>