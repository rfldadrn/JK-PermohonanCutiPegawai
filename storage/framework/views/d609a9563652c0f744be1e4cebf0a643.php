

<?php $__env->startSection('page-title', 'Dashboard Atasan'); ?>

<?php $__env->startSection('content'); ?>
<div class="px-6 py-8 max-w-screen-xl mx-auto">

    
    <div class="mb-8 rounded-xl overflow-hidden" style="background: linear-gradient(135deg, #534AB7 0%, #3C3489 100%);">
        <div class="p-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-medium text-white">Selamat datang, <?php echo e(Auth::user()->nama); ?>!</h1>
                <p class="mt-1 text-sm" style="color: rgba(255,255,255,0.7);">
                    Kelola persetujuan cuti tim Anda &mdash;
                    <?php echo e(\Carbon\Carbon::now()->translatedFormat('l, d F Y')); ?>

                </p>
            </div>
            <div class="hidden sm:flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full" style="background: rgba(255,255,255,0.15);">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                </svg>
            </div>
        </div>
    </div>

    
    <?php if($permohonanMenunggu > 0): ?>
    <div class="mb-6 flex items-center justify-between gap-4 rounded-xl p-4"
         style="background:#FAEEDA; border: 0.5px solid #EF9F27;">
        <div class="flex items-center gap-3">
            <svg class="h-5 w-5 flex-shrink-0" style="color:#854F0B" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
            <p class="text-sm font-medium" style="color:#854F0B">
                Terdapat <strong><?php echo e($permohonanMenunggu); ?> permohonan</strong> yang menunggu persetujuan Anda.
            </p>
        </div>
        <a href="<?php echo e(route('approval.index')); ?>"
           class="flex-shrink-0 rounded-lg px-4 py-2 text-xs font-medium text-white transition-opacity hover:opacity-90"
           style="background:#854F0B">
            Tinjau sekarang
        </a>
    </div>
    <?php endif; ?>

    
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        
        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-amber-50">
                <svg class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500">Menunggu persetujuan</p>
                <p class="mt-0.5 text-2xl font-medium text-gray-900"><?php echo e(number_format($permohonanMenunggu)); ?></p>
                <p class="mt-0.5 text-xs text-gray-400">Perlu ditindaklanjuti</p>
            </div>
        </div>

        
        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-green-50">
                <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500">Disetujui</p>
                <p class="mt-0.5 text-2xl font-medium text-gray-900"><?php echo e(number_format($permohonanDisetujui)); ?></p>
                <p class="mt-0.5 text-xs text-gray-400">Tahun ini</p>
            </div>
        </div>

        
        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-red-50">
                <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500">Ditolak</p>
                <p class="mt-0.5 text-2xl font-medium text-gray-900"><?php echo e(number_format($permohonanDitolak)); ?></p>
                <p class="mt-0.5 text-xs text-gray-400">Tahun ini</p>
            </div>
        </div>

        
        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-blue-50">
                <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500">Total bawahan</p>
                <p class="mt-0.5 text-2xl font-medium text-gray-900"><?php echo e(number_format($totalBawahan)); ?></p>
                <p class="mt-0.5 text-xs text-gray-400">Pegawai</p>
            </div>
        </div>

    </div>

    
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">

        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h3 class="text-sm font-medium text-gray-900">Permohonan cuti tim</h3>
            <a href="<?php echo e(route('approval.index')); ?>"
               class="text-xs font-medium text-indigo-600 hover:text-indigo-700 transition-colors">
                Lihat semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-400">Pegawai</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-400">Jenis cuti</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-400">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-400">Durasi</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-400">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    <?php $__empty_1 = true; $__currentLoopData = $recentPermohonan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="transition-colors hover:bg-gray-50">

                            
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full text-xs font-medium"
                                         style="background:#EEEDFE; color:#3C3489;">
                                        <?php echo e(strtoupper(substr($p->pegawai->nama, 0, 2))); ?>

                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900"><?php echo e($p->pegawai->nama); ?></p>
                                        <p class="text-xs text-gray-400"><?php echo e($p->pegawai->nip); ?></p>
                                    </div>
                                </div>
                            </td>

                            
                            <td class="whitespace-nowrap px-5 py-3.5 text-sm text-gray-700">
                                <?php echo e($p->jenisCuti->nama); ?>

                            </td>

                            
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-gray-500">
                                <?php echo e(\Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d M Y')); ?>

                                &ndash;
                                <?php echo e(\Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M Y')); ?>

                            </td>

                            
                            <td class="whitespace-nowrap px-5 py-3.5 text-sm text-gray-700">
                                <?php echo e($p->jumlah_hari); ?> hari
                            </td>

                            
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <?php if($p->status === 'MENUNGGU_ATASAN'): ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                          style="background:#FAEEDA; color:#854F0B;">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background:#854F0B;"></span>
                                        Menunggu Anda
                                    </span>
                                <?php elseif($p->status === 'MENUNGGU_PEJABAT'): ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                          style="background:#E6F1FB; color:#185FA5;">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background:#185FA5;"></span>
                                        Menunggu Pejabat
                                    </span>
                                <?php elseif($p->status === 'DISETUJUI'): ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                          style="background:#EAF3DE; color:#3B6D11;">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background:#3B6D11;"></span>
                                        Disetujui
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                          style="background:#FCEBEB; color:#A32D2D;">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background:#A32D2D;"></span>
                                        Ditolak
                                    </span>
                                <?php endif; ?>
                            </td>

                            
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <a href="<?php echo e(route('approval.show', $p->id)); ?>"
                                   class="text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
                                    Detail &rarr;
                                </a>
                            </td>

                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-400">
                                Belum ada permohonan cuti dari tim Anda.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/dashboard/atasan.blade.php ENDPATH**/ ?>