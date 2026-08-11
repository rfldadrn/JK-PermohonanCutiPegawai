

<?php $__env->startSection('page-title', 'Dashboard Pejabat Berwenang'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <!-- Welcome Banner -->
    <div class="mb-8 rounded-lg bg-gradient-to-r from-purple-600 to-purple-700 p-6 text-white shadow-lg">
        <h1 class="text-2xl font-bold">Selamat Datang, <?php echo e(Auth::user()->nama); ?>! 👋</h1>
        <p class="mt-2 text-purple-100">Persetujuan Akhir Permohonan Cuti</p>
    </div>

    <!-- Statistics Cards -->
    <div class="mb-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Menunggu Persetujuan -->
        <div class="stat-card group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Menunggu Persetujuan</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900"><?php echo e($permohonanMenunggu); ?></p>
                    <p class="mt-1 text-xs text-gray-500">Perlu ditindaklanjuti</p>
                </div>
                <div class="rounded-full bg-yellow-100 p-3 transition-transform group-hover:scale-110">
                    <svg class="h-8 w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Disetujui -->
        <div class="stat-card group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Disetujui</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900"><?php echo e($permohonanDisetujui); ?></p>
                    <p class="mt-1 text-xs text-gray-500">Tahun ini</p>
                </div>
                <div class="rounded-full bg-green-100 p-3 transition-transform group-hover:scale-110">
                    <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Ditolak -->
        <div class="stat-card group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Ditolak</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900"><?php echo e($permohonanDitolak); ?></p>
                    <p class="mt-1 text-xs text-gray-500">Tahun ini</p>
                </div>
                <div class="rounded-full bg-red-100 p-3 transition-transform group-hover:scale-110">
                    <svg class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Permohonan -->
        <div class="stat-card group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Permohonan</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900"><?php echo e($totalPermohonan); ?></p>
                    <p class="mt-1 text-xs text-gray-500">Tahun ini</p>
                </div>
                <div class="rounded-full bg-blue-100 p-3 transition-transform group-hover:scale-110">
                    <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <?php if($permohonanMenunggu > 0): ?>
    <div class="mb-8">
        <div class="rounded-lg border-l-4 border-yellow-500 bg-yellow-50 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-yellow-800">
                        Anda memiliki <?php echo e($permohonanMenunggu); ?> permohonan cuti yang menunggu persetujuan akhir Anda.
                    </p>
                </div>
                <div class="ml-auto pl-3">
                    <a href="<?php echo e(route('approval.index')); ?>" class="btn-primary btn-sm">
                        Lihat Permohonan
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Permohonan Table -->
    <div class="card">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Permohonan Cuti</h3>
            <a href="<?php echo e(route('approval.index')); ?>" class="text-sm font-medium text-primary-600 hover:text-primary-700">
                Lihat semua →
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Pegawai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Atasan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Jenis Cuti</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Durasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <?php $__empty_1 = true; $__currentLoopData = $recentPermohonan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permohonan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <div class="h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center">
                                            <span class="text-primary-700 font-semibold text-sm"><?php echo e(strtoupper(substr($permohonan->pegawai->nama, 0, 2))); ?></span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900"><?php echo e($permohonan->pegawai->nama); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo e($permohonan->pegawai->nip); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-sm text-gray-900"><?php echo e($permohonan->atasan->nama ?? 'N/A'); ?></div>
                                <?php if($permohonan->tgl_persetujuan_atasan): ?>
                                    <span class="inline-flex items-center text-xs text-green-600">
                                        <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Disetujui
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                <?php echo e($permohonan->jenisCuti->nama); ?>

                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                <?php echo e(\Carbon\Carbon::parse($permohonan->tanggal_mulai)->format('d M Y')); ?> -
                                <?php echo e(\Carbon\Carbon::parse($permohonan->tanggal_selesai)->format('d M Y')); ?>

                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                <?php echo e($permohonan->jumlah_hari); ?> hari
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <?php if($permohonan->status === 'MENUNGGU_PEJABAT'): ?>
                                    <span class="badge badge-warning">Menunggu Anda</span>
                                <?php elseif($permohonan->status === 'MENUNGGU_ATASAN'): ?>
                                    <span class="badge badge-info">Menunggu Atasan</span>
                                <?php elseif($permohonan->status === 'DISETUJUI'): ?>
                                    <span class="badge badge-success">Disetujui</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm">
                                <a href="<?php echo e(route('approval.show', $permohonan->id)); ?>" class="text-primary-600 hover:text-primary-900 font-medium">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">
                                Belum ada permohonan cuti
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Projects\aplikasi-cuti-pemkot-padang\resources\views/dashboard/pejabat.blade.php ENDPATH**/ ?>