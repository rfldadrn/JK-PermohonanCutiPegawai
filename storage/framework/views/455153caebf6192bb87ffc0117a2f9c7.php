

<?php $__env->startSection('page-title', 'Ajukan Permohonan Cuti'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6" x-data="cutiForm()">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Ajukan Permohonan Cuti</h2>
        <p class="mt-1 text-sm text-gray-500">Lengkapi formulir di bawah untuk mengajukan cuti</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="mb-6 rounded-lg border-l-4 border-red-500 bg-red-50 p-4">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-red-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Terdapat beberapa error:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Main Form -->
        <div class="lg:col-span-2">
            <div class="card">
                <form method="POST" action="<?php echo e(route('cuti.store')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    
                    <!-- Jenis Cuti -->
                    <div class="mb-6">
                        <label for="jenis_cuti_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Cuti <span class="text-red-500">*</span>
                        </label>
                        <select name="jenis_cuti_id" id="jenis_cuti_id" x-model="jenisCutiId" @change="updateJenisCuti()" class="form-input <?php $__errorArgs = ['jenis_cuti_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <option value="">Pilih Jenis Cuti</option>
                            <?php $__currentLoopData = $jenisCuti; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($jenis->id); ?>" data-max-hari="<?php echo e($jenis->max_hari); ?>" data-butuh-dokumen="<?php echo e($jenis->butuh_dokumen ? 1 : 0); ?>"><?php echo e($jenis->nama); ?> (Max: <?php echo e($jenis->max_hari); ?> hari)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['jenis_cuti_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <p x-show="selectedJenis" class="mt-2 text-sm text-gray-500" x-text="`Maksimal cuti: ${maxHari} hari`"></p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <!-- Tanggal Mulai -->
                        <div>
                            <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Mulai <span class="text-red-500">*</span>
                            </label>
                            <div class="calendar-legend mb-1">
                                <div class="legend-item">
                                    <div class="legend-box legend-holiday"></div>
                                    <span class="text-gray-600">Hari Libur</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-box legend-weekend"></div>
                                    <span class="text-gray-600">Weekend</span>
                                </div>
                            </div>
                            <input type="text" name="tanggal_mulai" id="tanggal_mulai" x-model="tanggalMulai" class="form-input <?php $__errorArgs = ['tanggal_mulai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Pilih tanggal" required readonly>
                            <?php $__errorArgs = ['tanggal_mulai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Tanggal Selesai -->
                        <div>
                            <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Selesai <span class="text-red-500">*</span>
                            </label>
                            <div class="calendar-legend mb-1">
                                <div class="legend-item">
                                    <div class="legend-box legend-holiday"></div>
                                    <span class="text-gray-600">Hari Libur</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-box legend-weekend"></div>
                                    <span class="text-gray-600">Weekend</span>
                                </div>
                            </div>
                            <input type="text" name="tanggal_selesai" id="tanggal_selesai" x-model="tanggalSelesai" class="form-input <?php $__errorArgs = ['tanggal_selesai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Pilih tanggal" required readonly>
                            <?php $__errorArgs = ['tanggal_selesai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <!-- Duration Info -->
                    <div x-show="duration > 0" class="mt-4 rounded-lg bg-blue-50 p-4 border border-blue-200">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            <p class="ml-3 text-sm font-medium text-blue-800">
                                <span x-text="`Durasi cuti: ${duration} hari kerja`"></span>
                            </p>
                        </div>
                        <p class="mt-2 text-xs text-blue-600">
                            <svg class="inline h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                            </svg>
                            Weekend dan hari libur tidak dihitung
                        </p>
                        <p x-show="duration > maxHari && maxHari > 0" class="mt-2 text-sm text-red-600 font-medium">⚠️ Durasi melebihi batas maksimal <span x-text="maxHari"></span> hari!</p>
                    </div>

                    <!-- Keperluan -->
                    <div class="mt-6">
                        <label for="keperluan" class="block text-sm font-medium text-gray-700 mb-2">
                            Keperluan/Alasan Cuti <span class="text-red-500">*</span>
                        </label>
                        <textarea name="keperluan" id="keperluan" rows="3" class="form-input <?php $__errorArgs = ['keperluan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Jelaskan alasan pengajuan cuti..." required><?php echo e(old('keperluan')); ?></textarea>
                        <?php $__errorArgs = ['keperluan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Alamat Selama Cuti -->
                    <div class="mt-6">
                        <label for="alamat_selama_cuti" class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Selama Cuti <span class="text-red-500">*</span>
                        </label>
                        <textarea name="alamat_selama_cuti" id="alamat_selama_cuti" rows="2" class="form-input <?php $__errorArgs = ['alamat_selama_cuti'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Masukkan alamat lengkap..." required><?php echo e(old('alamat_selama_cuti')); ?></textarea>
                        <?php $__errorArgs = ['alamat_selama_cuti'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- No Telepon -->
                    <div class="mt-6">
                        <label for="no_telp" class="block text-sm font-medium text-gray-700 mb-2">
                            No. Telepon Selama Cuti <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="no_telp" id="no_telp" class="form-input <?php $__errorArgs = ['no_telp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="08xxxxxxxxxx" pattern="[0-9]{10,15}" value="<?php echo e(old('no_telp')); ?>" required>
                        <?php $__errorArgs = ['no_telp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Dokumen Pendukung -->
                    <div class="mt-6" x-show="butuhDokumen">
                        <label for="dokumen_pendukung" class="block text-sm font-medium text-gray-700 mb-2">
                            Dokumen Pendukung <span x-show="butuhDokumen" class="text-red-500">*</span>
                        </label>
                        <div class="mt-2 flex justify-center rounded-lg border border-dashed border-gray-900/25 px-6 py-10">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-300" viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
                                </svg>
                                <div class="mt-4 flex text-sm leading-6 text-gray-600">
                                    <label for="dokumen_pendukung" class="relative cursor-pointer rounded-md bg-white font-semibold text-primary-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-primary-600 focus-within:ring-offset-2 hover:text-primary-500">
                                        <span>Upload file</span>
                                        <input id="dokumen_pendukung" name="dokumen_pendukung" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png" @change="fileName = $event.target.files[0]?.name">
                                    </label>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs leading-5 text-gray-600">PDF, JPG, PNG up to 2MB</p>
                                <p x-show="fileName" class="mt-2 text-sm font-medium text-gray-900" x-text="fileName"></p>
                            </div>
                        </div>
                        <?php $__errorArgs = ['dokumen_pendukung'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Actions -->
                    <div class="mt-8 flex items-center justify-end gap-x-4 border-t border-gray-200 pt-6">
                        <a href="<?php echo e(route('cuti.index')); ?>" class="btn-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn-primary">
                            <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Ajukan Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="lg:col-span-1">
            <div class="card sticky top-20">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Cuti Anda</h3>
                
                <div class="space-y-4">
                    <div class="rounded-lg bg-blue-50 p-4">
                        <p class="text-sm font-medium text-blue-900">Sisa Cuti Tahunan</p>
                        <p class="mt-1 text-2xl font-bold text-blue-700"><?php echo e($sisaCuti ?? 0); ?> hari</p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <h4 class="text-sm font-semibold text-gray-900 mb-2">📋 Persyaratan</h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-start">
                                <svg class="mr-2 h-5 w-5 flex-shrink-0 text-green-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Isi formulir dengan lengkap
                            </li>
                            <li class="flex items-start">
                                <svg class="mr-2 h-5 w-5 flex-shrink-0 text-green-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Upload dokumen pendukung jika diperlukan
                            </li>
                            <li class="flex items-start">
                                <svg class="mr-2 h-5 w-5 flex-shrink-0 text-green-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Ajukan minimal H-3 sebelum tanggal cuti
                            </li>
                        </ul>
                    </div>

                    <div class="rounded-lg bg-yellow-50 p-4">
                        <h4 class="text-sm font-semibold text-yellow-900 mb-2">⚠️ Perhatian</h4>
                        <ul class="text-sm text-yellow-700 list-disc list-inside space-y-1">
                            <li>Pastikan semua data terisi dengan benar</li>
                            <li>Tanggal merah menandakan hari libur (tidak dihitung)</li>
                            <li>Perhitungan otomatis exclude Sabtu, Minggu, dan hari libur</li>
                            <li>Permohonan yang tidak lengkap akan ditolak</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<!-- Flatpickr untuk date picker dengan custom styling -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

<style>
    /* Custom style untuk hari libur di Flatpickr */
    .flatpickr-day.holiday {
        background-color: #FEE2E2 !important;
        color: #DC2626 !important;
        font-weight: 600;
        border-color: #DC2626 !important;
    }
    
    .flatpickr-day.holiday:hover {
        background-color: #FCA5A5 !important;
        color: #991B1B !important;
    }
    
    .flatpickr-day.holiday.disabled {
        background-color: #FEE2E2 !important;
        color: #DC2626 !important;
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    /* Weekend styling */
    .flatpickr-day.flatpickr-disabled.weekend {
        background-color: #FEF3C7 !important;
        color: #D97706 !important;
    }
    
    .holiday-info {
        font-size: 0.75rem;
        color: #DC2626;
        font-weight: 500;
    }
    
    /* Calendar legend */
    .calendar-legend {
        display: flex;
        gap: 1rem;
        margin-bottom: 0.5rem;
        font-size: 0.75rem;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .legend-box {
        width: 1rem;
        height: 1rem;
        border-radius: 0.25rem;
        border: 1px solid;
    }
    
    .legend-holiday {
        background-color: #FEE2E2;
        border-color: #DC2626;
    }
    
    .legend-weekend {
        background-color: #FEF3C7;
        border-color: #D97706;
    }
</style>

<script>
const hariLibur = <?php echo json_encode($hariLibur ?? [], 15, 512) ?>;

function cutiForm() {
    return {
        jenisCutiId: '',
        tanggalMulai: '',
        tanggalSelesai: '',
        duration: 0,
        maxHari: 0,
        butuhDokumen: false,
        selectedJenis: false,
        fileName: '',
        hariLiburList: hariLibur,
        flatpickrMulai: null,
        flatpickrSelesai: null,
        
        init() {
            this.$nextTick(() => {
                this.initializeFlatpickr();
            });
        },
        
        initializeFlatpickr() {
            const self = this;
            
            // Flatpickr untuk Tanggal Mulai
            this.flatpickrMulai = flatpickr("#tanggal_mulai", {
                locale: "id",
                dateFormat: "Y-m-d",
                minDate: "today",
                onChange: function(selectedDates, dateStr) {
                    self.tanggalMulai = dateStr;
                    self.checkHoliday('mulai');
                    self.calculateDuration();
                    
                    // Update min date untuk tanggal selesai
                    if (self.flatpickrSelesai) {
                        self.flatpickrSelesai.set('minDate', dateStr);
                    }
                },
                onDayCreate: function(dObj, dStr, fp, dayElem) {
                    const date = dayElem.dateObj;
                    const dateStr = fp.formatDate(date, 'Y-m-d');
                    const dayOfWeek = date.getDay();
                    
                    // Mark hari libur
                    if (self.hariLiburList.includes(dateStr)) {
                        dayElem.classList.add('holiday');
                        dayElem.title = 'Hari Libur Nasional';
                    }
                    
                    // Mark weekend
                    if (dayOfWeek === 0 || dayOfWeek === 6) {
                        dayElem.classList.add('weekend');
                        if (!dayElem.classList.contains('holiday')) {
                            dayElem.title = dayOfWeek === 0 ? 'Minggu' : 'Sabtu';
                        }
                    }
                }
            });
            
            // Flatpickr untuk Tanggal Selesai
            this.flatpickrSelesai = flatpickr("#tanggal_selesai", {
                locale: "id",
                dateFormat: "Y-m-d",
                minDate: "today",
                onChange: function(selectedDates, dateStr) {
                    self.tanggalSelesai = dateStr;
                    self.checkHoliday('selesai');
                    self.calculateDuration();
                },
                onDayCreate: function(dObj, dStr, fp, dayElem) {
                    const date = dayElem.dateObj;
                    const dateStr = fp.formatDate(date, 'Y-m-d');
                    const dayOfWeek = date.getDay();
                    
                    // Mark hari libur
                    if (self.hariLiburList.includes(dateStr)) {
                        dayElem.classList.add('holiday');
                        dayElem.title = 'Hari Libur Nasional';
                    }
                    
                    // Mark weekend
                    if (dayOfWeek === 0 || dayOfWeek === 6) {
                        dayElem.classList.add('weekend');
                        if (!dayElem.classList.contains('holiday')) {
                            dayElem.title = dayOfWeek === 0 ? 'Minggu' : 'Sabtu';
                        }
                    }
                }
            });
        },
        
        checkHoliday(type) {
            const date = type === 'mulai' ? this.tanggalMulai : this.tanggalSelesai;
            if (!date) return;
            
            const d = new Date(date);
            const dayOfWeek = d.getDay();
            
            // Cek weekend
            if (dayOfWeek === 0 || dayOfWeek === 6) {
                const dayName = dayOfWeek === 0 ? 'Minggu' : 'Sabtu';
                this.showHolidayWarning(type, `${dayName} (Weekend, tidak dihitung)`);
                return;
            }
            
            // Cek hari libur nasional
            if (this.hariLiburList.includes(date)) {
                this.showHolidayWarning(type, 'Hari Libur Nasional (tidak dihitung)');
                return;
            }
            
            this.hideHolidayWarning(type);
        },
        
        showHolidayWarning(type, message) {
            const inputId = type === 'mulai' ? 'tanggal_mulai' : 'tanggal_selesai';
            const input = document.getElementById(inputId);
            const parent = input.parentElement;
            
            // Remove existing warning
            const existingWarning = parent.querySelector('.holiday-warning');
            if (existingWarning) {
                existingWarning.remove();
            }
            
            // Add new warning
            const warning = document.createElement('p');
            warning.className = 'holiday-warning mt-1 text-xs text-red-600 font-medium flex items-center';
            warning.innerHTML = `<svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg> ${message}`;
            parent.appendChild(warning);
        },
        
        hideHolidayWarning(type) {
            const inputId = type === 'mulai' ? 'tanggal_mulai' : 'tanggal_selesai';
            const input = document.getElementById(inputId);
            const parent = input.parentElement;
            
            const existingWarning = parent.querySelector('.holiday-warning');
            if (existingWarning) {
                existingWarning.remove();
            }
        },
        
        updateJenisCuti() {
            const select = document.getElementById('jenis_cuti_id');
            const option = select.options[select.selectedIndex];
            this.maxHari = parseInt(option.dataset.maxHari) || 0;
            this.butuhDokumen = option.dataset.butuhDokumen === '1';
            this.selectedJenis = this.jenisCutiId !== '';
            this.calculateDuration();
        },
        
        calculateDuration() {
            if (this.tanggalMulai && this.tanggalSelesai) {
                const start = new Date(this.tanggalMulai);
                const end = new Date(this.tanggalSelesai);
                
                // Hitung hari kerja (exclude weekend dan hari libur)
                let workDays = 0;
                let currentDate = new Date(start);
                
                while (currentDate <= end) {
                    const dayOfWeek = currentDate.getDay();
                    const dateStr = currentDate.toISOString().split('T')[0];
                    
                    // Skip weekend (Sabtu = 6, Minggu = 0)
                    if (dayOfWeek !== 0 && dayOfWeek !== 6) {
                        // Skip hari libur
                        if (!this.hariLiburList.includes(dateStr)) {
                            workDays++;
                        }
                    }
                    
                    // Next day
                    currentDate.setDate(currentDate.getDate() + 1);
                }
                
                this.duration = workDays;
                
                // Check holidays untuk kedua tanggal
                this.checkHoliday('mulai');
                this.checkHoliday('selesai');
            }
        },
        
        handleFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.fileName = file.name;
            } else {
                this.fileName = '';
            }
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aplikasi-cuti-pemkot-padang\resources\views/cuti/create.blade.php ENDPATH**/ ?>