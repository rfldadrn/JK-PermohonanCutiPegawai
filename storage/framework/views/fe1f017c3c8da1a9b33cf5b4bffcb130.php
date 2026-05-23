<?php
    $user = Auth::user();
    $role = $user->getRoleNames()->first();
?>

<!-- Mobile sidebar -->
<div x-data="{ open: false }" class="lg:hidden">
    <!-- Mobile menu button -->
    <button @click="open = !open" type="button" class="fixed top-4 left-4 z-50 inline-flex items-center justify-center rounded-md bg-white p-2 text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-600">
        <span class="sr-only">Open sidebar</span>
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>

    <!-- Mobile menu overlay -->
    <div x-show="open" @click="open = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-gray-900/80"></div>

    <!-- Mobile menu panel -->
    <div x-show="open" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-xl">
        <div class="flex h-16 items-center justify-between px-6 border-b border-gray-200">
            <span class="text-xl font-bold text-primary-600">Simpeg Cuti</span>
            <button @click="open = false" type="button" class="text-gray-400 hover:text-gray-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <nav class="flex-1 space-y-1 px-3 py-4">
            <?php echo $__env->make('components.sidebar-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </nav>
    </div>
</div>

<!-- Desktop sidebar -->
<div class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-64 lg:flex-col">
    <div class="flex flex-col flex-grow border-r border-gray-200 bg-white pt-5 overflow-y-auto">
        <div class="flex items-center flex-shrink-0 px-6">
            <svg class="h-8 w-8 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
            </svg>
            <span class="ml-3 text-xl font-bold text-gray-900">Simpeg Cuti</span>
        </div>
        <div class="mt-6 flex flex-grow flex-col">
            <nav class="flex-1 space-y-1 px-3 pb-4">
                <?php echo $__env->make('components.sidebar-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </nav>
        </div>
        
        <!-- User Profile Section -->
        <div class="flex flex-shrink-0 border-t border-gray-200 p-4">
            <div class="flex items-center w-full">
                <div class="flex-shrink-0">
                    <div class="h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center">
                        <span class="text-primary-700 font-semibold text-sm"><?php echo e(strtoupper(substr($user->nama, 0, 2))); ?></span>
                    </div>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-900 truncate"><?php echo e($user->nama); ?></p>
                    <p class="text-xs text-gray-500 capitalize"><?php echo e($role); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/components/sidebar.blade.php ENDPATH**/ ?>