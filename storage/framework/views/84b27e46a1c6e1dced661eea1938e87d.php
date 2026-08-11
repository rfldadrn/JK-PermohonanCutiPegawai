

<?php $__env->startSection('page-title', 'Rekap Cuti Per Pegawai'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6" x-data="laporanRekap()">
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('laporan.index')); ?>" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Rekap Cuti Per Pegawai</h2>
                    <p class="mt-1 text-sm text-gray-500">Ringkasan penggunaan cuti semua pegawai</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button @click="window.print()" class="btn-secondary inline-flex items-center">
                <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                Print
            </button>
            <a href="<?php echo e(route('laporan.lap-01.export-pdf', ['tahun' => request('tahun', date('Y')), 'nip' => request('nip'), 'nama' => request('nama')])); ?>" class="btn-secondary inline-flex items-center">
                <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Export PDF
            </a>
            <a href="<?php echo e(route('laporan.lap-01.export-excel', ['tahun' => request('tahun', date('Y')), 'nip' => request('nip'), 'nama' => request('nama')])); ?>" class="btn-primary inline-flex items-center">
                <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Export Excel
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-6 print:hidden">
        <form method="GET" action="<?php echo e(route('laporan.lap-01')); ?>" class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari Pegawai (Client-side)</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <input type="text" x-model="search" placeholder="Nama atau NIP..." class="form-input pl-10">
                </div>
            </div>

            <!-- OPD Filter -->
            <div>
                <label for="opdFilter" class="block text-sm font-medium text-gray-700 mb-2">OPD (Client-side)</label>
                <select x-model="opdFilter" class="form-input">
                    <option value="">Semua OPD</option>
                    <?php $__currentLoopData = \App\Models\Opd::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($opd->nama); ?>"><?php echo e($opd->nama); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Year Filter -->
            <div>
                <label for="tahun" class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                <div class="flex gap-2">
                    <select name="tahun" id="tahun" class="form-input flex-1">
                        <?php for($year = date('Y'); $year >= date('Y') - 5; $year--): ?>
                            <option value="<?php echo e($year); ?>" <?php echo e(request('tahun', date('Y')) == $year ? 'selected' : ''); ?>><?php echo e($year); ?></option>
                        <?php endfor; ?>
                    </select>
                    <button type="submit" class="btn-primary px-4">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="mb-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 print:hidden">
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Pegawai</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900"><?php echo e(count($data)); ?></p>
                </div>
                <div class="rounded-full bg-blue-100 p-3">
                    <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Cuti Diambil</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900"><?php echo e(collect($data)->sum('jumlah_cuti')); ?></p>
                </div>
                <div class="rounded-full bg-green-100 p-3">
                    <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Rata-rata Cuti</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900"><?php echo e(count($data) > 0 ? round(collect($data)->sum('jumlah_cuti') / count($data), 1) : 0); ?></p>
                </div>
                <div class="rounded-full bg-yellow-100 p-3">
                    <svg class="h-8 w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Sisa Cuti Rata-rata</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900"><?php echo e(count($data) > 0 ? round(collect($data)->avg('sisa_cuti') ?? 0, 1) : 0); ?></p>
                </div>
                <div class="rounded-full bg-purple-100 p-3">
                    <svg class="h-8 w-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                    </svg>
                </div>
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
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">NIP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nama Pegawai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">OPD</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Unit Kerja</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Kuota Cuti</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Cuti Diambil</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Sisa Cuti</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">%</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr x-show="filterRow(<?php echo e(json_encode([
                            'nama' => $row['nama_lengkap'] ?? '',
                            'nip' => $row['nip'] ?? '',
                            'opd' => $row['opd_nama'] ?? ''
                        ])); ?>)" class="hover:bg-gray-50 transition-colors">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900"><?php echo e($index + 1); ?></td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($row['nip'] ?? '-'); ?></td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900"><?php echo e($row['nama_lengkap'] ?? '-'); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?php echo e(Str::limit($row['opd_nama'] ?? '-', 30)); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?php echo e(Str::limit($row['unit_kerja_nama'] ?? '-', 30)); ?></td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-right text-gray-900"><?php echo e($row['kuota_cuti'] ?? 12); ?></td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-right font-medium text-blue-600"><?php echo e($row['jumlah_cuti'] ?? 0); ?></td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-right">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium <?php echo e(($row['sisa_cuti'] ?? 0) > 5 ? 'bg-green-100 text-green-800' : (($row['sisa_cuti'] ?? 0) > 2 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')); ?>">
                                    <?php echo e($row['sisa_cuti'] ?? 0); ?>

                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-center text-gray-500">
                                <?php echo e(($row['kuota_cuti'] ?? 12) > 0 ? round((($row['jumlah_cuti'] ?? 0) / ($row['kuota_cuti'] ?? 12)) * 100, 1) : 0); ?>%
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-sm text-gray-500">
                                Tidak ada data pegawai
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="bg-gray-50 print:bg-gray-100">
                    <tr class="font-semibold">
                        <td colspan="6" class="px-6 py-4 text-sm text-gray-900 text-right">Total:</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-right text-blue-600"><?php echo e(collect($data)->sum('jumlah_cuti')); ?></td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-right text-gray-900"><?php echo e(collect($data)->sum('sisa_cuti')); ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Print Footer -->
    <div class="mt-6 hidden print:block text-center text-xs text-gray-500">
        <p>Dicetak pada: <?php echo e(date('d F Y H:i')); ?></p>
        <p>Sistem Informasi Manajemen Cuti - Pemkot Padang</p>
    </div>
</div>

<script>
function laporanRekap() {
    return {
        search: '',
        opdFilter: '',
        yearFilter: '',
        
        filterRow(row) {
            // Search filter
            if (this.search) {
                const searchLower = this.search.toLowerCase();
                if (!row.nama.toLowerCase().includes(searchLower) && 
                    !row.nip.toLowerCase().includes(searchLower)) {
                    return false;
                }
            }
            
            // OPD filter
            if (this.opdFilter && row.opd !== this.opdFilter) {
                return false;
            }
            
            return true;
        }
    }
}
</script>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .py-6, .py-6 * {
        visibility: visible;
    }
    .py-6 {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .print\\:hidden {
        display: none !important;
    }
    .print\\:block {
        display: block !important;
    }
    .print\\:bg-gray-100 {
        background-color: #f3f4f6 !important;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/laporan/lap-01.blade.php ENDPATH**/ ?>