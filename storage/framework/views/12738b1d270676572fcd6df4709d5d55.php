

<?php $__env->startSection('page-title', 'Tambah Pegawai'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Tambah Pegawai Baru</h2>
            <p class="mt-1 text-sm text-gray-500">Lengkapi formulir untuk menambahkan pegawai</p>
        </div>
        <a href="<?php echo e(route('admin.pegawai.index')); ?>" class="btn-secondary inline-flex items-center">
            <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Kembali
        </a>
    </div>

    <?php if($errors->any()): ?>
        <div class="mb-6 rounded-lg border-l-4 border-red-500 bg-red-50 p-4">
            <p class="text-sm font-medium text-red-800">Terdapat kesalahan:</p>
            <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.pegawai.store')); ?>">
        <?php echo csrf_field(); ?>
        
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Main Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Data Identitas -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Identitas</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">NIP <span class="text-red-500">*</span></label>
                            <input type="text" name="nip" value="<?php echo e(old('nip')); ?>" required maxlength="18" 
                                   class="form-input" placeholder="18 digit NIP">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gelar Depan</label>
                            <input type="text" name="gelar_depan" value="<?php echo e(old('gelar_depan')); ?>" 
                                   class="form-input" placeholder="Dr., Prof.">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" value="<?php echo e(old('nama')); ?>" required class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gelar Belakang</label>
                            <input type="text" name="gelar_belakang" value="<?php echo e(old('gelar_belakang')); ?>" 
                                   class="form-input" placeholder="S.T., M.M.">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" value="<?php echo e(old('tempat_lahir')); ?>" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="<?php echo e(old('tanggal_lahir')); ?>" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select name="jenis_kelamin" required class="form-input">
                                <option value="">Pilih...</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Agama</label>
                            <select name="agama" class="form-input">
                                <option value="">Pilih...</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Kawin</label>
                            <select name="status_kawin" class="form-input">
                                <option value="">Pilih...</option>
                                <option value="Belum Kawin">Belum Kawin</option>
                                <option value="Kawin">Kawin</option>
                                <option value="Cerai Hidup">Cerai Hidup</option>
                                <option value="Cerai Mati">Cerai Mati</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Anak</label>
                            <input type="number" name="jumlah_anak" value="<?php echo e(old('jumlah_anak', 0)); ?>" min="0" class="form-input">
                        </div>
                    </div>
                </div>

                <!-- Data Kontak -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Kontak</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No. HP</label>
                            <input type="text" name="no_hp" value="<?php echo e(old('no_hp')); ?>" class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                            <textarea name="alamat" rows="2" class="form-input"><?php echo e(old('alamat')); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Data Kepegawaian & Jabatan -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Kepegawaian & Jabatan</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kepegawaian <span class="text-red-500">*</span></label>
                            <select name="jenis_kepegawaian" required class="form-input">
                                <option value="">Pilih...</option>
                                <option value="PNS">PNS</option>
                                <option value="PPPK">PPPK</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">TMT PNS</label>
                            <input type="date" id="tmt_pns" name="tmt_pns" value="<?php echo e(old('tmt_pns')); ?>" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">MK Tahun</label>
                            <input type="number" id="mk_tahun" name="mk_tahun" value="<?php echo e(old('mk_tahun', 0)); ?>" min="0" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">MK Bulan</label>
                            <input type="number" id="mk_bulan" name="mk_bulan" value="<?php echo e(old('mk_bulan', 0)); ?>" min="0" max="11" class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Golongan</label>
                            <input type="text" name="golongan" value="<?php echo e(old('golongan')); ?>" class="form-input" placeholder="III/d">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Jabatan</label>
                            <input type="text" name="jabatan_nama" value="<?php echo e(old('jabatan_nama')); ?>" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Jabatan</label>
                            <select name="jenis_jabatan" class="form-input">
                                <option value="">Pilih...</option>
                                <option value="STRUKTURAL">Struktural</option>
                                <option value="FUNGSIONAL">Fungsional</option>
                                <option value="PELAKSANA">Pelaksana</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Eselon</label>
                            <select name="eselon_level" class="form-input">
                                <option value="">Pilih...</option>
                                <option value="I">I</option>
                                <option value="II">II</option>
                                <option value="III">III</option>
                                <option value="IV">IV</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">OPD</label>
                            <select name="opd_id" class="form-input">
                                <option value="">Pilih...</option>
                                <?php $__currentLoopData = $opd; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($o->kode); ?>"><?php echo e($o->nama); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Unit Kerja</label>
                            <select name="unit_kerja_id" class="form-input">
                                <option value="">Pilih...</option>
                                <?php $__currentLoopData = $unitKerja; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($uk->kode); ?>"><?php echo e($uk->nama); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Atasan Langsung</label>
                            <select name="atasan_id" class="form-input">
                                <option value="">Pilih...</option>
                                <?php $__currentLoopData = $pegawai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id); ?>"><?php echo e($p->nama); ?> (<?php echo e($p->nip); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pejabat Berwenang</label>
                            <select name="pejabat_berwenang_id" class="form-input">
                                <option value="">Pilih...</option>
                                <?php $__currentLoopData = $pegawai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id); ?>"><?php echo e($p->nama); ?> (<?php echo e($p->nip); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Data Akun -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Akun</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Role/Hak Akses <span class="text-red-500">*</span></label>
                            <select name="role" required class="form-input">
                                <option value="">Pilih Role...</option>
                                <option value="pegawai">Pegawai</option>
                                <option value="atasan">Atasan/Kepala Unit</option>
                                <option value="pejabat">Pejabat Berwenang</option>
                                <option value="admin">Admin</option>
                                <option value="super-admin">Super Admin</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Tentukan hak akses sesuai jabatan pegawai</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required class="form-input pr-10" placeholder="Min 8 karakter">
                                <button type="button" id="toggle_password" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700" aria-label="Tampilkan password">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation" required class="form-input pr-10">
                                <button type="button" id="toggle_password_confirmation" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700" aria-label="Tampilkan konfirmasi password">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="col-span-2 space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-700">Akun aktif</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="force_change_password" value="1" checked class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-700">Wajib ganti password saat login pertama</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="card sticky top-20">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi</h3>
                    <div class="rounded-lg bg-blue-50 p-4 mb-4">
                        <p class="text-sm text-blue-800 font-medium mb-2">Petunjuk</p>
                        <ul class="space-y-1 text-sm text-blue-700">
                            <li>• NIP wajib 18 digit</li>
                            <li>• Email untuk notifikasi</li>
                            <li>• Password minimal 8 karakter</li>
                            <li>• Pastikan atasan sesuai</li>
                        </ul>
                    </div>
                    <div class="rounded-lg bg-yellow-50 p-4 mb-6">
                        <p class="text-sm text-yellow-800">
                            Data bertanda <span class="text-red-500">*</span> wajib diisi
                        </p>
                    </div>
                    <div class="flex flex-col gap-3">
                        <button type="submit" class="btn-primary w-full">
                            <svg class="mr-2 h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Simpan Pegawai
                        </button>
                        <a href="<?php echo e(route('admin.pegawai.index')); ?>" class="btn-secondary w-full text-center">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tmtPnsInput = document.getElementById('tmt_pns');
        const mkTahunInput = document.getElementById('mk_tahun');
        const mkBulanInput = document.getElementById('mk_bulan');

        const parseDateInput = function (value) {
            if (!value) {
                return null;
            }

            const parts = value.split('-');
            if (parts.length !== 3) {
                return null;
            }

            const year = Number(parts[0]);
            const month = Number(parts[1]);
            const day = Number(parts[2]);

            if (!Number.isInteger(year) || !Number.isInteger(month) || !Number.isInteger(day)) {
                return null;
            }

            return new Date(year, month - 1, day);
        };

        const calculateMasaKerja = function () {
            if (!tmtPnsInput || !mkTahunInput || !mkBulanInput || !tmtPnsInput.value) {
                return;
            }

            const tmtDate = parseDateInput(tmtPnsInput.value);
            if (!tmtDate || Number.isNaN(tmtDate.getTime())) {
                return;
            }

            const today = new Date();
            let years = today.getFullYear() - tmtDate.getFullYear();
            let months = today.getMonth() - tmtDate.getMonth();

            if (today.getDate() < tmtDate.getDate()) {
                months -= 1;
            }

            if (months < 0) {
                years -= 1;
                months += 12;
            }

            if (years < 0) {
                years = 0;
                months = 0;
            }

            mkTahunInput.value = years;
            mkBulanInput.value = months;
        };

        if (tmtPnsInput) {
            tmtPnsInput.addEventListener('input', calculateMasaKerja);
            tmtPnsInput.addEventListener('change', calculateMasaKerja);
            calculateMasaKerja();
        }

        const togglePasswordVisibility = function (inputId, buttonId) {
            const input = document.getElementById(inputId);
            const button = document.getElementById(buttonId);

            if (!input || !button) {
                return;
            }

            button.addEventListener('click', function () {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                button.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        };

        togglePasswordVisibility('password', 'toggle_password');
        togglePasswordVisibility('password_confirmation', 'toggle_password_confirmation');
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Projects\aplikasi-cuti-pemkot-padang\resources\views/admin/pegawai/create.blade.php ENDPATH**/ ?>