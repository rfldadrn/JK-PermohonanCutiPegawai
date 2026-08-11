

<?php $__env->startSection('page-title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="px-6 py-8 max-w-screen-xl mx-auto">

    
    <div class="mb-8 rounded-xl overflow-hidden" style="background: linear-gradient(135deg, #185FA5 0%, #0C447C 100%);">
        <div class="p-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-medium text-white">Selamat datang, <?php echo e(Auth::user()->nama); ?>!</h1>
                <p class="mt-1 text-sm text-blue-200">
                    Kelola sistem cuti pegawai Pemkot Padang &mdash;
                    <?php echo e(\Carbon\Carbon::now()->translatedFormat('l, d F Y')); ?>

                </p>
            </div>
            <div class="hidden sm:flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-white/15">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-.75 3h1.5M9 13.5h1.5m3.75-6.75H15m-.75 3H15m-.75 3.75H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                </svg>
            </div>
        </div>
    </div>

    
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        
        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-blue-50">
                <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500">Total pegawai</p>
                <p class="mt-0.5 text-2xl font-medium text-gray-900"><?php echo e(number_format($totalPegawai)); ?></p>
                <p class="mt-0.5 text-xs text-gray-400">Aktif terdaftar</p>
            </div>
        </div>

        
        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-green-50">
                <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500">Total permohonan</p>
                <p class="mt-0.5 text-2xl font-medium text-gray-900"><?php echo e(number_format($totalPermohonan)); ?></p>
                <p class="mt-0.5 text-xs text-gray-400">Tahun ini</p>
            </div>
        </div>

        
        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-amber-50">
                <svg class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500">Permohonan baru</p>
                <p class="mt-0.5 text-2xl font-medium text-gray-900"><?php echo e(number_format($permohonanBaru)); ?></p>
                <p class="mt-0.5 text-xs text-gray-400">Menunggu persetujuan</p>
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

    </div>

    
    <div class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-2">

        
        <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            <h3 class="mb-5 text-sm font-medium text-gray-900">Permohonan berdasarkan status</h3>

            <?php
                $statusConfig = [
                    'menunggu' => ['label' => 'Menunggu',  'color' => '#EF9F27', 'bg' => '#FAEEDA', 'text' => '#854F0B'],
                    'disetujui' => ['label' => 'Disetujui', 'color' => '#639922', 'bg' => '#EAF3DE', 'text' => '#3B6D11'],
                    'ditolak'   => ['label' => 'Ditolak',  'color' => '#E24B4A', 'bg' => '#FCEBEB', 'text' => '#A32D2D'],
                ];
                $totalStatus = $permohonanByStatus->sum();
            ?>

            <div class="space-y-4">
                <?php $__currentLoopData = $statusConfig; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $cfg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $count = $permohonanByStatus->get($key, 0);
                        $pct   = $totalStatus > 0 ? round(($count / $totalStatus) * 100, 1) : 0;
                    ?>
                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <span class="flex items-center gap-2 text-xs font-medium text-gray-600">
                                <span class="inline-block h-2 w-2 rounded-full" style="background:<?php echo e($cfg['color']); ?>"></span>
                                <?php echo e($cfg['label']); ?>

                            </span>
                            <span class="text-xs font-medium text-gray-800"><?php echo e($count); ?> (<?php echo e($pct); ?>%)</span>
                        </div>
                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full transition-all duration-500"
                                 style="width:<?php echo e($pct); ?>%; background:<?php echo e($cfg['color']); ?>"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            <h3 class="mb-5 text-sm font-medium text-gray-900">Cuti berdasarkan jenis</h3>

            <?php
                $totalCuti  = $cutiByJenis->sum('total');
                $chartColors = ['#378ADD', '#7F77DD', '#1D9E75', '#D4537E', '#EF9F27'];
            ?>

            <?php if($cutiByJenis->isEmpty()): ?>
                <p class="py-8 text-center text-xs text-gray-400">Belum ada data cuti disetujui tahun ini.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php $__currentLoopData = $cutiByJenis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $pct   = $totalCuti > 0 ? round(($item->total / $totalCuti) * 100, 1) : 0;
                            $color = $chartColors[$i % count($chartColors)];
                        ?>
                        <div>
                            <div class="mb-1.5 flex items-center justify-between">
                                <span class="flex items-center gap-2 text-xs font-medium text-gray-600">
                                    <span class="inline-block h-2 w-2 rounded-full" style="background:<?php echo e($color); ?>"></span>
                                    <?php echo e($item->jenisCuti->nama ?? 'N/A'); ?>

                                </span>
                                <span class="text-xs font-medium text-gray-800"><?php echo e($item->total); ?> (<?php echo e($pct); ?>%)</span>
                            </div>
                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full transition-all duration-500"
                                     style="width:<?php echo e($pct); ?>%; background:<?php echo e($color); ?>"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">

        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h3 class="text-sm font-medium text-gray-900">Permohonan terbaru</h3>
            <a href="<?php echo e(route('admin.pegawai.index')); ?>"
               class="text-xs font-medium text-blue-600 hover:text-blue-700 transition-colors">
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
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    <?php $__empty_1 = true; $__currentLoopData = $recentPermohonan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="transition-colors hover:bg-gray-50">
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <p class="text-sm font-medium text-gray-900"><?php echo e($p->pegawai->nama); ?></p>
                                <p class="text-xs text-gray-400"><?php echo e($p->pegawai->nip); ?></p>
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
                                <?php if(in_array($p->status, ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT'])): ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                          style="background:#FAEEDA; color:#854F0B">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background:#854F0B"></span>
                                        <?php echo e($p->status === 'MENUNGGU_ATASAN' ? 'Menunggu Atasan' : 'Menunggu Pejabat'); ?>

                                    </span>
                                <?php elseif($p->status === 'DISETUJUI'): ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                          style="background:#EAF3DE; color:#3B6D11">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background:#3B6D11"></span>
                                        Disetujui
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                          style="background:#FCEBEB; color:#A32D2D">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background:#A32D2D"></span>
                                        Ditolak
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">
                                Belum ada permohonan cuti.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Projects\aplikasi-cuti-pemkot-padang\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>