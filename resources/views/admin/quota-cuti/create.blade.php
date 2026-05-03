@extends('layouts.app')

@section('page-title', 'Tambah Quota Cuti')

@section('content')
<div class="py-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Tambah Pengaturan Quota Cuti</h2>
            <p class="mt-1 text-sm text-gray-500">Atur kuota cuti per tahun berdasarkan jenis kepegawaian</p>
        </div>
        <a href="{{ route('admin.quota-cuti.index') }}" class="btn-secondary inline-flex items-center">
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

    <form method="POST" action="{{ route('admin.quota-cuti.store') }}">
        @csrf
        <div class="max-w-2xl mx-auto">
            <div class="card">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Quota</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tahun <span class="text-red-500">*</span></label>
                            <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" required 
                                   min="2020" max="2050" class="form-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Quota (Hari) <span class="text-red-500">*</span></label>
                            <input type="number" name="quota_hari" value="{{ old('quota_hari') }}" required 
                                   min="1" class="form-input" placeholder="12">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Cuti <span class="text-red-500">*</span></label>
                        <select name="jenis_cuti_id" required class="form-input">
                            <option value="">Pilih Jenis Cuti...</option>
                            @foreach($jenisCuti as $jc)
                                <option value="{{ $jc->id }}" {{ old('jenis_cuti_id') == $jc->id ? 'selected' : '' }}>
                                    {{ $jc->nama }} ({{ $jc->kode }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kepegawaian <span class="text-red-500">*</span></label>
                        <select name="jenis_kepegawaian" required class="form-input">
                            <option value="SEMUA" {{ old('jenis_kepegawaian', 'SEMUA') == 'SEMUA' ? 'selected' : '' }}>Semua</option>
                            <option value="PNS" {{ old('jenis_kepegawaian') == 'PNS' ? 'selected' : '' }}>PNS</option>
                            <option value="PPPK" {{ old('jenis_kepegawaian') == 'PPPK' ? 'selected' : '' }}>PPPK</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Jabatan</label>
                        <select name="jenis_jabatan" class="form-input">
                            <option value="SEMUA" {{ old('jenis_jabatan', 'SEMUA') == 'SEMUA' ? 'selected' : '' }}>Semua</option>
                            <option value="STRUKTURAL" {{ old('jenis_jabatan') == 'STRUKTURAL' ? 'selected' : '' }}>Struktural</option>
                            <option value="FUNGSIONAL" {{ old('jenis_jabatan') == 'FUNGSIONAL' ? 'selected' : '' }}>Fungsional</option>
                            <option value="PELAKSANA" {{ old('jenis_jabatan') == 'PELAKSANA' ? 'selected' : '' }}>Pelaksana</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                        <textarea name="keterangan" rows="2" class="form-input" 
                                  placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    </div>

                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="aktif" value="1" {{ old('aktif', true) ? 'checked' : '' }} 
                                   class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <span class="ml-2 text-sm text-gray-700">Pengaturan aktif</span>
                        </label>
                    </div>

                    <div class="rounded-lg bg-blue-50 p-4">
                        <p class="text-sm text-blue-800">Quota ini akan berlaku untuk pegawai sesuai kriteria yang dipilih</p>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="btn-primary flex-1">
                            <svg class="mr-2 h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Simpan
                        </button>
                        <a href="{{ route('admin.quota-cuti.index') }}" class="btn-secondary flex-1 text-center">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
