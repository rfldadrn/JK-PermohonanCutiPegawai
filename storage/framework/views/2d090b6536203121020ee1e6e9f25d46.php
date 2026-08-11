

<?php $__env->startSection('page-title', 'Daftar Permohonan Cuti'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6" x-data="cutiIndex()">
    <!-- Header & Actions -->
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Daftar Permohonan Cuti</h2>
            <p class="mt-1 text-sm text-gray-500">Kelola semua permohonan cuti Anda</p>
        </div>
        <a href="<?php echo e(route('cuti.create')); ?>" class="btn-primary inline-flex items-center">
            <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Ajukan Cuti Baru
        </a>
    </div>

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

    <!-- Filters & Search -->
    <div class="card mb-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <!-- Search -->
            <div class="md:col-span-1">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <input type="text" x-model="search" placeholder="Cari jenis cuti..." class="form-input pl-10">
                </div>
            </div>

            <!-- Status Filter -->
            <div>
                <label for="statusFilter" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select x-model="statusFilter" class="form-input">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>

            <!-- Year Filter -->
            <div>
                <label for="yearFilter" class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                <select x-model="yearFilter" class="form-input">
                    <option value="">Semua Tahun</option>
                    <?php for($year = date('Y'); $year >= date('Y') - 3; $year--): ?>
                        <option value="<?php echo e($year); ?>"><?php echo e($year); ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Jenis Cuti</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Tanggal Mulai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Tanggal Selesai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Durasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <?php $__empty_1 = true; $__currentLoopData = $cuti; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $statusMap = [
                                'MENUNGGU_ATASAN' => 'menunggu',
                                'MENUNGGU_PEJABAT' => 'menunggu',
                                'DISETUJUI' => 'disetujui',
                                'DITOLAK' => 'ditolak',
                                'DIBATALKAN' => 'dibatalkan'
                            ];
                            $statusFilter = $statusMap[$c->status] ?? strtolower($c->status);
                        ?>
                        <tr x-show="filterRow(<?php echo e(json_encode([
                            'jenis' => $c->jenisCuti->nama ?? '',
                            'status' => $statusFilter,
                            'year' => date('Y', strtotime($c->tanggal_mulai))
                        ])); ?>)" class="hover:bg-gray-50 transition-colors">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900"><?php echo e($index + 1); ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0 rounded-full bg-primary-100 flex items-center justify-center">
                                        <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900"><?php echo e($c->jenisCuti->nama ?? 'N/A'); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo e($c->jenisCuti->kode ?? ''); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                <?php echo e(\Carbon\Carbon::parse($c->tanggal_mulai)->format('d M Y')); ?>

                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                <?php echo e(\Carbon\Carbon::parse($c->tanggal_selesai)->format('d M Y')); ?>

                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                    <?php echo e($c->jumlah_hari); ?> hari
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <?php if(in_array($c->status, ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT'])): ?>
                                    <span class="badge badge-warning">
                                        <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <?php echo e($c->status === 'MENUNGGU_ATASAN' ? 'Menunggu Atasan' : 'Menunggu Pejabat'); ?>

                                    </span>
                                <?php elseif($c->status === 'DISETUJUI'): ?>
                                    <span class="badge badge-success">
                                        <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Disetujui
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-danger">
                                        <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Ditolak
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium">
                                <a href="<?php echo e(route('cuti.show', $c->id)); ?>" class="text-primary-600 hover:text-primary-900 inline-flex items-center">
                                    <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada permohonan cuti</h3>
                                <p class="mt-1 text-sm text-gray-500">Mulai dengan mengajukan permohonan cuti baru.</p>
                                <div class="mt-6">
                                    <a href="<?php echo e(route('cuti.create')); ?>" class="btn-primary inline-flex items-center">
                                        <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                        Ajukan Cuti
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function cutiIndex() {
    return {
        search: '',
        statusFilter: '',
        yearFilter: '',
        
        filterRow(row) {
            // Search filter
            if (this.search && !row.jenis.toLowerCase().includes(this.search.toLowerCase())) {
                return false;
            }
            
            // Status filter
            if (this.statusFilter) {
                if (row.status !== this.statusFilter) {
                    return false;
                }
            }
            
            // Year filter
            if (this.yearFilter && row.year != this.yearFilter) {
                return false;
            }
            
            return true;
        }
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Projects\aplikasi-cuti-pemkot-padang\resources\views/cuti/index.blade.php ENDPATH**/ ?>