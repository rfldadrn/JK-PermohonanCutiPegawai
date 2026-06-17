

<?php $__env->startSection('page-title', 'Detail Permohonan untuk Persetujuan'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6" x-data="{ showApproveModal: <?php echo \Illuminate\Support\Js::from($errors->has('catatan'))->toHtml() ?>, showRejectModal: <?php echo \Illuminate\Support\Js::from($errors->has('alasan'))->toHtml() ?>, catatanPersetujuan: <?php echo \Illuminate\Support\Js::from(old('catatan', ''))->toHtml() ?>, alasanPenolakan: <?php echo \Illuminate\Support\Js::from(old('alasan', ''))->toHtml() ?> }">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Detail Permohonan Cuti</h2>
            <p class="mt-1 text-sm text-gray-500">Tinjau dan berikan keputusan persetujuan</p>
        </div>
        <a href="<?php echo e(route('approval.index')); ?>" class="btn-secondary inline-flex items-center">
            <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Detail Information -->
            <div class="card">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Informasi Permohonan</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Pemohon</dt>
                        <dd class="mt-2 flex items-center">
                            <div class="h-12 w-12 rounded-full bg-primary-100 flex items-center justify-center">
                                <span class="text-primary-700 font-semibold text-lg"><?php echo e(strtoupper(substr($cuti->pegawai->nama ?? 'U', 0, 2))); ?></span>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900"><?php echo e($cuti->pegawai->nama ?? 'N/A'); ?></p>
                                <p class="text-sm text-gray-500">NIP: <?php echo e($cuti->pegawai->nip ?? 'N/A'); ?></p>
                            </div>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Unit Kerja</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo e($cuti->pegawai->unitKerja->nama ?? 'N/A'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">OPD</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo e($cuti->pegawai->opd->nama ?? 'N/A'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Jenis Cuti</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center rounded-full bg-primary-100 px-3 py-1 text-sm font-medium text-primary-800">
                                <?php echo e($cuti->jenisCuti->nama ?? 'N/A'); ?>

                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Durasi</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800">
                                <?php echo e($cuti->jumlah_hari); ?> hari
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Mulai</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo e(\Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d F Y')); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Selesai</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo e(\Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d F Y')); ?></dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Keperluan/Alasan</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo e($cuti->keperluan ?? '-'); ?></dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Alamat Selama Cuti</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo e($cuti->alamat_cuti ?? '-'); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">No. Telepon</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?php echo e($cuti->no_telp_cuti ?? '-'); ?></dd>
                    </div>
                    <?php if($cuti->dokumen_pendukung): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Dokumen Pendukung</dt>
                        <dd class="mt-1">
                            <a href="<?php echo e(asset('storage/' . $cuti->dokumen_pendukung)); ?>" target="_blank" class="inline-flex items-center text-sm font-medium text-primary-600 hover:text-primary-700">
                                <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                Download Dokumen
                            </a>
                        </dd>
                    </div>
                    <?php endif; ?>
                </dl>
            </div>

            <!-- Approval Actions -->
            <?php
                $user = Auth::user();
                $canApprove = false;
                
                // Cek apakah user adalah atasan yang berwenang dan status MENUNGGU_ATASAN
                if ($cuti->status === 'MENUNGGU_ATASAN' && $cuti->atasan_id == $user->id) {
                    $canApprove = true;
                }
                
                // Cek apakah user adalah pejabat yang berwenang dan status MENUNGGU_PEJABAT
                if ($cuti->status === 'MENUNGGU_PEJABAT' && $cuti->pejabat_id == $user->id) {
                    $canApprove = true;
                }
            ?>
            
            <?php if($canApprove): ?>
            <div class="card">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Keputusan Persetujuan</h3>
                
                <div class="flex items-center gap-4">
                    <!-- Approve Button -->
                    <button @click="showApproveModal = true" type="button" class="flex-1 inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                        <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Setujui Permohonan
                    </button>

                    <!-- Reject Button -->
                    <button @click="showRejectModal = true" type="button" class="flex-1 inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                        <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Tolak Permohonan
                    </button>
                </div>
            </div>
            <?php else: ?>
            <div class="card">
                <div class="rounded-lg <?php echo e($cuti->status === 'DISETUJUI' ? 'bg-green-50' : 'bg-red-50'); ?> p-4">
                    <p class="text-sm font-medium <?php echo e($cuti->status === 'DISETUJUI' ? 'text-green-800' : 'text-red-800'); ?>">
                        <?php echo e($cuti->status === 'DISETUJUI' ? '✓ Permohonan telah disetujui' : '✗ Permohonan telah ditolak'); ?>

                    </p>
                    <?php if($cuti->catatan_penolakan): ?>
                        <p class="mt-2 text-sm text-gray-700"><strong>Keterangan Ditolak:</strong> <?php echo e($cuti->catatan_penolakan); ?></p>
                    <?php endif; ?>

                    <?php if($cuti->catatan_atasan): ?>
                        <p class="mt-2 text-sm text-gray-700"><strong>Keterangan Disetujui Atasan:</strong> <?php echo e($cuti->catatan_atasan); ?></p>
                    <?php endif; ?>

                    <?php if($cuti->catatan_pejabat): ?>
                        <p class="mt-2 text-sm text-gray-700"><strong>Keterangan Disetujui Pejabat:</strong> <?php echo e($cuti->catatan_pejabat); ?></p>
                    <?php endif; ?>

                    <?php if($cuti->status === 'DISETUJUI'): ?>
                        <div class="mt-4">
                            <a href="<?php echo e(route('cuti.surat-pdf', $cuti->id)); ?>" target="_blank" class="inline-flex items-center rounded-lg border border-emerald-300 bg-emerald-100 px-4 py-2 text-sm font-medium text-emerald-700 hover:bg-emerald-200">
                                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                Cetak Surat Cuti
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar Info -->
        <div class="lg:col-span-1">
            <div class="card sticky top-20">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Persetujuan</h3>
                
                <!-- Timeline -->
                <div class="relative space-y-4">
                    <div class="absolute left-4 top-0 h-full w-0.5 bg-gray-200"></div>
                    
                    <!-- Submitted -->
                    <div class="relative flex items-start">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-green-100">
                            <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-900">Diajukan</p>
                            <p class="text-xs text-gray-500"><?php echo e($cuti->created_at->format('d M Y')); ?></p>
                        </div>
                    </div>

                    <!-- Current Status -->
                    <div class="relative flex items-start">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full <?php echo e(in_array($cuti->status, ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT']) ? 'bg-yellow-100' : ($cuti->status === 'DISETUJUI' ? 'bg-green-100' : 'bg-red-100')); ?>">
                            <?php if(in_array($cuti->status, ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT'])): ?>
                                <svg class="h-5 w-5 text-yellow-600 animate-pulse" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            <?php elseif($cuti->status === 'DISETUJUI'): ?>
                                <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            <?php else: ?>
                                <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-900">
                                <?php if($cuti->status === 'MENUNGGU_ATASAN'): ?>
                                    Menunggu Atasan
                                <?php elseif($cuti->status === 'MENUNGGU_PEJABAT'): ?>
                                    Menunggu Pejabat
                                <?php elseif($cuti->status === 'DISETUJUI'): ?>
                                    Disetujui
                                <?php elseif($cuti->status === 'DITOLAK'): ?>
                                    Ditolak
                                <?php else: ?>
                                    <?php echo e($cuti->status); ?>

                                <?php endif; ?>
                            </p>
                            <p class="text-xs text-gray-500">Status saat ini</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-lg bg-blue-50 p-4">
                    <h4 class="text-sm font-semibold text-blue-900 mb-2">ℹ️ Informasi</h4>
                    <ul class="space-y-2 text-sm text-blue-700">
                        <li>• Tinjau detail permohonan dengan seksama</li>
                        <li>• Pastikan dokumen pendukung lengkap</li>
                        <li>• Berikan alasan jika menolak</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div x-show="showApproveModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex min-h-screen items-center justify-center px-4">
            <div @click="showApproveModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:w-full sm:max-w-lg">
                <form method="POST" action="<?php echo e(route('approval.approve', $cuti->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="bg-white px-6 py-5">
                        <div class="flex items-center mb-4">
                            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-green-100">
                                <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Setujui Permohonan</h3>
                                <p class="text-sm text-gray-500">Berikan keterangan persetujuan</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan Disetujui *</label>
                            <textarea name="catatan" id="catatan" x-model="catatanPersetujuan" rows="4" class="form-input" placeholder="Jelaskan keterangan persetujuan..." required><?php echo e(old('catatan')); ?></textarea>
                            <?php $__errorArgs = ['catatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex items-center justify-end gap-3">
                        <button type="button" @click="showApproveModal = false" class="btn-secondary">
                            Batal
                        </button>
                        <button type="submit" class="btn-primary bg-green-600 hover:bg-green-700">
                            Setujui Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div x-show="showRejectModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex min-h-screen items-center justify-center px-4">
            <div @click="showRejectModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            
            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:w-full sm:max-w-lg">
                <form method="POST" action="<?php echo e(route('approval.reject', $cuti->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="bg-white px-6 py-5">
                        <div class="flex items-center mb-4">
                            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Tolak Permohonan</h3>
                                <p class="text-sm text-gray-500">Berikan keterangan penolakan</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="alasan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan Ditolak *</label>
                            <textarea name="alasan" id="alasan" x-model="alasanPenolakan" rows="4" class="form-input" placeholder="Jelaskan keterangan penolakan..." required><?php echo e(old('alasan')); ?></textarea>
                            <?php $__errorArgs = ['alasan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex items-center justify-end gap-3">
                        <button type="button" @click="showRejectModal = false" class="btn-secondary">
                            Batal
                        </button>
                        <button type="submit" class="btn-primary bg-red-600 hover:bg-red-700">
                            Tolak Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
[x-cloak] { display: none !important; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/approval/show.blade.php ENDPATH**/ ?>