@extends('layouts.app')

@section('page-title', 'Tambah Jenis Cuti')

@section('content')
<div class="py-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Tambah Jenis Cuti Baru</h2>
            <p class="mt-1 text-sm text-gray-500">Tambahkan jenis cuti berdasarkan peraturan yang berlaku</p>
        </div>
        <a href="{{ route('admin.jenis-cuti.index') }}" class="btn-secondary inline-flex items-center">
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

    <form method="POST" action="{{ route('admin.jenis-cuti.store') }}">
        @csrf
        
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Jenis Cuti</h3>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kode <span class="text-red-500">*</span></label>
                                <input type="text" name="kode" value="{{ old('kode') }}" required maxlength="10" 
                                       class="form-input" placeholder="Contoh: CT">
                                <p class="mt-1 text-sm text-gray-500">Kode unik untuk jenis cuti</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Max Hari</label>
                                <input type="number" name="max_hari" value="{{ old('max_hari') }}" min="1" 
                                       class="form-input" placeholder="12">
                                <p class="mt-1 text-sm text-gray-500">Kosongkan jika tidak ada batas</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Jenis Cuti <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama') }}" required 
                                   class="form-input" placeholder="Contoh: Cuti Tahunan">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="form-input" 
                                      placeholder="Dasar hukum dan penjelasan jenis cuti">{{ old('keterangan') }}</textarea>
                        </div>

                        <div class="border-t pt-4">
                            <p class="text-sm font-medium text-gray-700 mb-3">Hak Kepegawaian</p>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="hak_pns" value="1" {{ old('hak_pns', true) ? 'checked' : '' }} 
                                           class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-sm text-gray-700">Dapat digunakan oleh PNS</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="hak_pppk" value="1" {{ old('hak_pppk', true) ? 'checked' : '' }} 
                                           class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-sm text-gray-700">Dapat digunakan oleh PPPK</span>
                                </label>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="butuh_dokumen" value="1" {{ old('butuh_dokumen') ? 'checked' : '' }} 
                                       class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-700">Membutuhkan dokumen pendukung</span>
                            </label>
                            <p class="ml-6 mt-1 text-sm text-gray-500">Contoh: Surat keterangan dokter untuk cuti sakit</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="card sticky top-20">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi</h3>
                    <div class="rounded-lg bg-blue-50 p-4 mb-4">
                        <p class="text-sm text-blue-800 font-medium mb-2">Petunjuk</p>
                        <ul class="space-y-1 text-sm text-blue-700">
                            <li>• Kode harus unik</li>
                            <li>• Ikuti peraturan yang berlaku</li>
                            <li>• Max hari kosongkan jika unlimited</li>
                        </ul>
                    </div>
                    <div class="flex flex-col gap-3">
                        <button type="submit" class="btn-primary w-full">
                            <svg class="mr-2 h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Simpan
                        </button>
                        <a href="{{ route('admin.jenis-cuti.index') }}" class="btn-secondary w-full text-center">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
