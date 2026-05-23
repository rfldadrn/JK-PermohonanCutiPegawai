

<?php $__env->startSection('page-title', 'Notifikasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Notifikasi</h2>
            <p class="mt-1 text-sm text-gray-500">
                <?php if($unreadCount > 0): ?>
                    Anda memiliki <span class="font-semibold text-primary-600"><?php echo e($unreadCount); ?></span> notifikasi belum dibaca
                <?php else: ?>
                    Semua notifikasi sudah dibaca
                <?php endif; ?>
            </p>
        </div>
        <?php if($unreadCount > 0): ?>
        <form method="POST" action="<?php echo e(route('notifikasi.markAllAsRead')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn-primary inline-flex items-center">
                <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Tandai Semua Dibaca
            </button>
        </form>
        <?php endif; ?>
    </div>

    <!-- Success Message -->
    <?php if(session('status')): ?>
        <div class="mb-6 rounded-lg border-l-4 border-green-500 bg-green-50 p-4">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="ml-3 text-sm font-medium text-green-800"><?php echo e(session('status')); ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Notifications List -->
    <div class="space-y-3">
        <?php $__empty_1 = true; $__currentLoopData = $notifikasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card <?php echo e($n->is_read ? 'bg-white' : 'bg-primary-50 border-l-4 border-primary-500'); ?> hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between">
                    <div class="flex items-start flex-1">
                        <!-- Icon -->
                        <div class="flex-shrink-0">
                            <?php if($n->is_read): ?>
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100">
                                    <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            <?php else: ?>
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-100">
                                    <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Content -->
                        <div class="ml-4 flex-1">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-sm font-semibold <?php echo e($n->is_read ? 'text-gray-900' : 'text-primary-900'); ?>">
                                        <?php echo e($n->judul); ?>

                                    </h3>
                                    <p class="mt-1 text-sm <?php echo e($n->is_read ? 'text-gray-600' : 'text-gray-900'); ?>">
                                        <?php echo e($n->pesan); ?>

                                    </p>
                                    <div class="mt-2 flex items-center gap-4">
                                        <span class="text-xs text-gray-500">
                                            <svg class="inline h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <?php echo e($n->created_at->diffForHumans()); ?>

                                        </span>
                                        <?php if($n->permohonan_id): ?>
                                            <a href="<?php echo e(route('cuti.show', $n->permohonan_id)); ?>" class="text-xs text-primary-600 hover:text-primary-900 font-medium inline-flex items-center">
                                                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                                </svg>
                                                Lihat Detail
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="ml-4 flex-shrink-0">
                        <?php if(!$n->is_read): ?>
                            <form method="POST" action="<?php echo e(route('notifikasi.markAsRead', $n->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="text-primary-600 hover:text-primary-900 p-2 rounded-lg hover:bg-primary-100 transition-colors" title="Tandai sebagai dibaca">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600">
                                Dibaca
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <!-- Empty State -->
            <div class="card text-center py-12">
                <div class="mx-auto h-24 w-24 text-gray-400">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0M3.124 7.5A8.969 8.969 0 015.292 3m13.416 0a8.969 8.969 0 012.168 4.5" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">Belum ada notifikasi</h3>
                <p class="mt-2 text-sm text-gray-500">Notifikasi akan muncul di sini ketika ada aktivitas terkait cuti Anda</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/notifikasi/index.blade.php ENDPATH**/ ?>