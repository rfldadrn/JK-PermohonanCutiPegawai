@extends('layouts.app')

@section('page-title', 'Edit Pegawai')

@section('content')
<div class="py-6">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Edit Pegawai</h2>
            <p class="mt-1 text-sm text-gray-500">Update data pegawai {{ $pegawai->nama }}</p>
        </div>
        <a href="{{ route('admin.pegawai.index') }}" class="btn-secondary inline-flex items-center">
            <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-lg border-l-4 border-red-500 bg-red-50 p-4">
            <p class="text-sm font-medium text-red-800">Terdapat kesalahan:</p>
            <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.pegawai.update', $pegawai->nip) }}">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Main Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Data Identitas -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Identitas</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">NIP <span class="text-red-500">*</span></label>
                            <input type="text" name="nip" value="{{ old('nip', $pegawai->nip) }}" readonly 
                                   class="form-input bg-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gelar Depan</label>
                            <input type="text" name="gelar_depan" value="{{ old('gelar_depan', $pegawai->gelar_depan) }}" 
                                   class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama', $pegawai->nama) }}" required class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gelar Belakang</label>
                            <input type="text" name="gelar_belakang" value="{{ old('gelar_belakang', $pegawai->gelar_belakang) }}" 
                                   class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $pegawai->tempat_lahir) }}" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir?->format('Y-m-d')) }}" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select name="jenis_kelamin" required class="form-input">
                                <option value="">Pilih...</option>
                                <option value="L" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Agama</label>
                            <select name="agama" class="form-input">
                                <option value="">Pilih...</option>
                                @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                    <option value="{{ $agama }}" {{ old('agama', $pegawai->agama) == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Kawin</label>
                            <select name="status_kawin" class="form-input">
                                <option value="">Pilih...</option>
                                @foreach(['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $status)
                                    <option value="{{ $status }}" {{ old('status_kawin', $pegawai->status_kawin) == $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Anak</label>
                            <input type="number" name="jumlah_anak" value="{{ old('jumlah_anak', $pegawai->jumlah_anak) }}" min="0" class="form-input">
                        </div>
                    </div>
                </div>

                <!-- Data Kontak -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Kontak</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $pegawai->email) }}" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No. HP</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp', $pegawai->no_hp) }}" class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                            <textarea name="alamat" rows="2" class="form-input">{{ old('alamat', $pegawai->alamat) }}</textarea>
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
                                <option value="PNS" {{ old('jenis_kepegawaian', $pegawai->jenis_kepegawaian) == 'PNS' ? 'selected' : '' }}>PNS</option>
                                <option value="PPPK" {{ old('jenis_kepegawaian', $pegawai->jenis_kepegawaian) == 'PPPK' ? 'selected' : '' }}>PPPK</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">TMT PNS</label>
                            <input type="date" name="tmt_pns" value="{{ old('tmt_pns', $pegawai->tmt_pns?->format('Y-m-d')) }}" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">MK Tahun</label>
                            <input type="number" name="mk_tahun" value="{{ old('mk_tahun', $pegawai->mk_tahun) }}" min="0" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">MK Bulan</label>
                            <input type="number" name="mk_bulan" value="{{ old('mk_bulan', $pegawai->mk_bulan) }}" min="0" max="11" class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Golongan</label>
                            <input type="text" name="golongan" value="{{ old('golongan', $pegawai->golongan) }}" class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Jabatan</label>
                            <input type="text" name="jabatan_nama" value="{{ old('jabatan_nama', $pegawai->jabatan_nama) }}" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Jabatan</label>
                            <select name="jenis_jabatan" class="form-input">
                                <option value="">Pilih...</option>
                                @foreach(['STRUKTURAL', 'FUNGSIONAL', 'PELAKSANA'] as $jenis)
                                    <option value="{{ $jenis }}" {{ old('jenis_jabatan', $pegawai->jenis_jabatan) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Eselon</label>
                            <select name="eselon_level" class="form-input">
                                <option value="">Pilih...</option>
                                @foreach(['I', 'II', 'III', 'IV'] as $eselon)
                                    <option value="{{ $eselon }}" {{ old('eselon_level', $pegawai->eselon_level) == $eselon ? 'selected' : '' }}>{{ $eselon }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">OPD</label>
                            <select name="opd_id" class="form-input">
                                <option value="">Pilih...</option>
                                @foreach($opd as $o)
                                    <option value="{{ $o->kode }}" {{ old('opd_id', $pegawai->opd_id) == $o->kode ? 'selected' : '' }}>{{ $o->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Unit Kerja</label>
                            <select name="unit_kerja_id" class="form-input">
                                <option value="">Pilih...</option>
                                @foreach($unitKerja as $uk)
                                    <option value="{{ $uk->kode }}" {{ old('unit_kerja_id', $pegawai->unit_kerja_id) == $uk->kode ? 'selected' : '' }}>{{ $uk->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Atasan Langsung</label>
                            <select name="atasan_id" class="form-input">
                                <option value="">Pilih...</option>
                                @foreach($allPegawai as $p)
                                    <option value="{{ $p->id }}" {{ old('atasan_id', $pegawai->atasan_id) == $p->id ? 'selected' : '' }}>{{ $p->nama }} ({{ $p->nip }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pejabat Berwenang</label>
                            <select name="pejabat_berwenang_id" class="form-input">
                                <option value="">Pilih...</option>
                                @foreach($allPegawai as $p)
                                    <option value="{{ $p->id }}" {{ old('pejabat_berwenang_id', $pegawai->pejabat_berwenang_id) == $p->id ? 'selected' : '' }}>{{ $p->nama }} ({{ $p->nip }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Role/Hak Akses -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Role/Hak Akses</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Role <span class="text-red-500">*</span></label>
                            <select name="role" required class="form-input">
                                <option value="">Pilih Role...</option>
                                <option value="pegawai" {{ $pegawai->hasRole('pegawai') ? 'selected' : '' }}>Pegawai</option>
                                <option value="atasan" {{ $pegawai->hasRole('atasan') ? 'selected' : '' }}>Atasan/Kepala Unit</option>
                                <option value="pejabat" {{ $pegawai->hasRole('pejabat') ? 'selected' : '' }}>Pejabat Berwenang</option>
                                <option value="admin" {{ $pegawai->hasRole('admin') ? 'selected' : '' }}>Admin</option>
                                <option value="super-admin" {{ $pegawai->hasRole('super-admin') ? 'selected' : '' }}>Super Admin</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Role saat ini: <strong>{{ $pegawai->getRoleNames()->first() ?? 'Tidak ada' }}</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Update Password (Optional) -->
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Password (Opsional)</h3>
                    <p class="text-sm text-gray-500 mb-4">Kosongkan jika tidak ingin mengubah password</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                            <input type="password" name="password" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-input">
                        </div>
                        <div class="col-span-2 space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pegawai->is_active) ? 'checked' : '' }} 
                                       class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-700">Akun aktif</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="force_change_password" value="1" {{ old('force_change_password', $pegawai->force_change_password) ? 'checked' : '' }} 
                                       class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-700">Wajib ganti password saat login berikutnya</span>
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
                        <p class="text-sm text-blue-800 font-medium mb-2">Data Pegawai</p>
                        <ul class="space-y-1 text-sm text-blue-700">
                            <li>• NIP: {{ $pegawai->nip }}</li>
                            <li>• Dibuat: {{ $pegawai->created_at->format('d M Y') }}</li>
                            <li>• Update: {{ $pegawai->updated_at->format('d M Y') }}</li>
                        </ul>
                    </div>
                    <div class="rounded-lg bg-yellow-50 p-4 mb-6">
                        <p class="text-sm text-yellow-800">
                            Pastikan data yang diubah sudah benar sebelum menyimpan
                        </p>
                    </div>
                    <div class="flex flex-col gap-3">
                        <button type="submit" class="btn-primary w-full">
                            <svg class="mr-2 h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Update Pegawai
                        </button>
                        <a href="{{ route('admin.pegawai.index') }}" class="btn-secondary w-full text-center">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
