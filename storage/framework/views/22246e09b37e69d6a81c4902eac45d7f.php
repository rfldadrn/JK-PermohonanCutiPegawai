
<?php $__env->startSection('page-title', 'Laporan Data Pegawai'); ?>
<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('laporan.index')); ?>" class="text-gray-400 hover:text-gray-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Laporan Data Pegawai</h2>
                <p class="mt-1 text-sm text-gray-500">Master data pegawai</p>
            </div>
        </div>
        <a href="<?php echo e(route('laporan.lap-09.export-pdf', request()->query())); ?>" target="_blank" class="btn-primary">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Export PDF
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-6">
        <form method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">OPD</label>
                <select name="opd_kode" class="form-input">
                    <option value="">Semua OPD</option>
                    <?php $__currentLoopData = $opds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($opd->kode); ?>" <?php echo e(request('opd_kode') == $opd->kode ? 'selected' : ''); ?>>
                            <?php echo e($opd->nama); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Unit Kerja</label>
                <select name="unit_kerja_kode" class="form-input">
                    <option value="">Semua Unit Kerja</option>
                    <?php $__currentLoopData = $unitKerjas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($uk->kode); ?>" <?php echo e(request('unit_kerja_kode') == $uk->kode ? 'selected' : ''); ?>>
                            <?php echo e($uk->nama); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status_aktif" class="form-input">
                    <option value="">Semua Status</option>
                    <option value="1" <?php echo e(request('status_aktif') == '1' ? 'selected' : ''); ?>>Aktif</option>
                    <option value="0" <?php echo e(request('status_aktif') == '0' ? 'selected' : ''); ?>>Non-Aktif</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full">Filter</button>
            </div>
        </form>
    </div>

    <!-- Alert Box -->
    <div class="alert alert-info mb-6">
        <svg class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
        </svg>
        <span>Menampilkan <?php echo e($data->count()); ?> pegawai</span>
    </div>

    <!-- Data Table -->
    <div class="card overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIP</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">OPD</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit Kerja</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Golongan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jenis Kepegawaian</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pegawai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm"><?php echo e($pegawai->nip); ?></td>
                    <td class="px-4 py-3 text-sm"><?php echo e($pegawai->nama_lengkap); ?></td>
                    <td class="px-4 py-3 text-sm text-gray-600"><?php echo e($pegawai->opd->nama ?? '-'); ?></td>
                    <td class="px-4 py-3 text-sm text-gray-600"><?php echo e($pegawai->unitKerja->nama ?? '-'); ?></td>
                    <td class="px-4 py-3 text-sm text-center"><?php echo e($pegawai->golongan ?? '-'); ?></td>
                    <td class="px-4 py-3 text-sm text-gray-600"><?php echo e($pegawai->jabatan_nama ?? '-'); ?></td>
                    <td class="px-4 py-3 text-sm text-center">
                        <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo e($pegawai->jenis_kepegawaian == 'PNS' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'); ?>">
                            <?php echo e($pegawai->jenis_kepegawaian); ?>

                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <?php if($pegawai->is_active): ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                Aktif
                            </span>
                        <?php else: ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                Non-Aktif
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">Tidak ada data pegawai</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/laporan/lap-09.blade.php ENDPATH**/ ?>