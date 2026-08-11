<?php
    $user = Auth::user();
    $role = $user->getRoleNames()->first();
    $currentRoute = Route::currentRouteName();
?>


<a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->is('/') || request()->is('dashboard') ? 'bg-primary-50 border-primary-600 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?> group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
    <svg class="<?php echo e(request()->is('/') || request()->is('dashboard') ? 'text-primary-600' : 'text-gray-400 group-hover:text-gray-500'); ?> mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
    </svg>
    Dashboard
</a>


<?php if(in_array($role, ['pegawai', 'atasan', 'pejabat'])): ?>
    <a href="<?php echo e(route('cuti.index')); ?>" class="<?php echo e(request()->is('cuti*') ? 'bg-primary-50 border-primary-600 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?> group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
        <svg class="<?php echo e(request()->is('cuti*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-gray-500'); ?> mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
        </svg>
        Permohonan Cuti
    </a>
<?php endif; ?>


<?php if(in_array($role, ['atasan', 'pejabat'])): ?>
    <a href="<?php echo e(route('approval.index')); ?>" class="<?php echo e(request()->is('approval*') ? 'bg-primary-50 border-primary-600 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?> group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
        <svg class="<?php echo e(request()->is('approval*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-gray-500'); ?> mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
        </svg>
        Persetujuan
    </a>
<?php endif; ?>


<?php if(in_array($role, ['admin', 'super-admin'])): ?>
    <div class="mt-6">
        <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
            Administrasi
        </h3>
        <div class="mt-2 space-y-1">
            <a href="<?php echo e(route('admin.pegawai.index')); ?>" class="<?php echo e(request()->is('admin/pegawai*') ? 'bg-primary-50 border-primary-600 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?> group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
                <svg class="<?php echo e(request()->is('admin/pegawai*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-gray-500'); ?> mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                Data Pegawai
            </a>
            
            <a href="<?php echo e(route('admin.jenis-cuti.index')); ?>" class="<?php echo e(request()->is('admin/jenis-cuti*') ? 'bg-primary-50 border-primary-600 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?> group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
                <svg class="<?php echo e(request()->is('admin/jenis-cuti*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-gray-500'); ?> mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
                Jenis Cuti
            </a>
            
            <a href="<?php echo e(route('admin.hari-libur.index')); ?>" class="<?php echo e(request()->is('admin/hari-libur*') ? 'bg-primary-50 border-primary-600 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?> group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
                <svg class="<?php echo e(request()->is('admin/hari-libur*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-gray-500'); ?> mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
                Hari Libur
            </a>
            
            <a href="<?php echo e(route('admin.quota-cuti.index')); ?>" class="<?php echo e(request()->is('admin/quota-cuti*') ? 'bg-primary-50 border-primary-600 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?> group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
                <svg class="<?php echo e(request()->is('admin/quota-cuti*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-gray-500'); ?> mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Pengaturan Quota
            </a>
        </div>
    </div>
<?php endif; ?>


<?php if(in_array($role, ['admin', 'super-admin'])): ?>
    <div class="mt-6">
        <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
            Laporan
        </h3>
        <div class="mt-2 space-y-1">
            <a href="<?php echo e(route('laporan.index')); ?>" class="<?php echo e(request()->is('laporan*') ? 'bg-primary-50 border-primary-600 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?> group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
                <svg class="<?php echo e(request()->is('laporan*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-gray-500'); ?> mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                Laporan Cuti
            </a>
        </div>
    </div>
<?php endif; ?>


<div class="mt-6">
    <a href="<?php echo e(route('notifikasi.index')); ?>" class="<?php echo e(request()->is('notifikasi*') ? 'bg-primary-50 border-primary-600 text-primary-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?> group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
        <svg class="<?php echo e(request()->is('notifikasi*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-gray-500'); ?> mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
        </svg>
        Notifikasi
        <?php if($user->notifikasi()->where('is_read', false)->count() > 0): ?>
            <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-red-100 text-red-800">
                <?php echo e($user->notifikasi()->where('is_read', false)->count()); ?>

            </span>
        <?php endif; ?>
    </a>
</div>


<div class="border-t border-gray-200 my-4"></div>


<form method="POST" action="<?php echo e(route('logout')); ?>">
    <?php echo csrf_field(); ?>
    <button type="submit" class="w-full border-transparent text-gray-600 hover:bg-gray-50 hover:text-red-600 group flex items-center px-3 py-2 text-sm font-medium border-l-4 transition-colors duration-150">
        <svg class="text-gray-400 group-hover:text-red-500 mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
        </svg>
        Keluar
    </button>
</form>
<?php /**PATH C:\laragon\www\Projects\aplikasi-cuti-pemkot-padang\resources\views/components/sidebar-menu.blade.php ENDPATH**/ ?>