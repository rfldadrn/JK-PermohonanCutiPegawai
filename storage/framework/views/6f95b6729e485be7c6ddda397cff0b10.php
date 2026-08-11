<?php
    $user = Auth::user();
?>

<div class="sticky top-0 z-10 flex h-16 flex-shrink-0 border-b border-gray-200 bg-white shadow-sm">
    <div class="flex flex-1 justify-between px-4 sm:px-6 lg:px-8">
        <!-- Left side - Page title or breadcrumb -->
        <div class="flex flex-1 items-center">
            <h1 class="text-2xl font-semibold text-gray-900">
                <?php echo $__env->yieldContent('page-title', 'Dashboard'); ?>
            </h1>
        </div>

        <!-- Right side - User menu and notifications -->
        <div class="flex items-center space-x-4">
            <!-- Notifications Dropdown -->
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" type="button" class="relative rounded-full bg-white p-1.5 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    <span class="sr-only">View notifications</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    <?php if($user->notifikasi()->where('is_read', false)->count() > 0): ?>
                        <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                    <?php endif; ?>
                </button>

                <!-- Notifications Dropdown Panel -->
                <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 z-10 mt-2.5 w-80 origin-top-right rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-semibold text-gray-900">Notifikasi</h3>
                            <?php if($user->notifikasi()->where('is_read', false)->count() > 0): ?>
                                <form method="POST" action="<?php echo e(route('notifikasi.markAllAsRead')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="text-xs text-primary-600 hover:text-primary-700">Tandai semua terbaca</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <div class="space-y-2 max-h-96 overflow-y-auto">
                            <?php $__empty_1 = true; $__currentLoopData = $user->notifikasi()->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div x-data="{ submitting: false }" class="block p-3 rounded-lg <?php echo e($notif->is_read ? 'bg-gray-50' : 'bg-blue-50'); ?> hover:bg-gray-100 transition-colors">
                                    <form method="POST" action="<?php echo e(route('notifikasi.markAsRead', $notif->id)); ?>" @submit="submitting = true">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="w-full text-left" :disabled="submitting">
                                            <p class="text-sm font-medium text-gray-900"><?php echo e($notif->judul); ?></p>
                                            <p class="text-xs text-gray-600 mt-1"><?php echo e(Str::limit($notif->pesan, 60)); ?></p>
                                            <p class="text-xs text-gray-400 mt-1"><?php echo e($notif->created_at->diffForHumans()); ?></p>
                                            <?php if(!$notif->is_read): ?>
                                                <span class="inline-flex items-center mt-1 text-xs text-primary-600">
                                                    <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Klik untuk tandai sudah baca
                                                </span>
                                            <?php endif; ?>
                                        </button>
                                    </form>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-sm text-gray-500 text-center py-4">Tidak ada notifikasi</p>
                            <?php endif; ?>
                        </div>
                        <?php if($user->notifikasi()->count() > 5): ?>
                            <div class="mt-3 pt-3 border-t border-gray-200">
                                <a href="<?php echo e(route('notifikasi.index')); ?>" class="block text-center text-sm font-medium text-primary-600 hover:text-primary-700">
                                    Lihat semua notifikasi
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Profile Dropdown -->
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" type="button" class="flex items-center space-x-3 rounded-full bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    <span class="sr-only">Open user menu</span>
                    <div class="h-8 w-8 rounded-full bg-primary-100 flex items-center justify-center">
                        <span class="text-primary-700 font-semibold text-sm"><?php echo e(strtoupper(substr($user->nama, 0, 2))); ?></span>
                    </div>
                    <span class="hidden lg:flex lg:items-center">
                        <span class="text-sm font-semibold text-gray-700"><?php echo e($user->nama); ?></span>
                        <svg class="ml-2 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </button>

                <!-- Profile Dropdown Panel -->
                <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 z-10 mt-2.5 w-56 origin-top-right rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                    <div class="p-1">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-medium text-gray-900"><?php echo e($user->nama); ?></p>
                            <p class="text-xs text-gray-500 mt-1"><?php echo e($user->email); ?></p>
                            <p class="text-xs text-gray-500">NIP: <?php echo e($user->nip); ?></p>
                        </div>
                        <a href="<?php echo e(route('change-password')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">
                            <div class="flex items-center">
                                <svg class="mr-3 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                                </svg>
                                Ubah Password
                            </div>
                        </a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-700 hover:bg-red-50 rounded-md">
                                <div class="flex items-center">
                                    <svg class="mr-3 h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                    </svg>
                                    Keluar
                                </div>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\Projects\aplikasi-cuti-pemkot-padang\resources\views/components/navbar.blade.php ENDPATH**/ ?>