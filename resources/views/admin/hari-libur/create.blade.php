@extends('layouts.app')

@section('page-title', 'Tambah Hari Libur')

@section('content')
<div class="py-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Tambah Hari Libur Baru</h2>
            <p class="mt-1 text-sm text-gray-500">Tambahkan hari libur nasional atau cuti bersama</p>
        </div>
        <a href="{{ route('admin.hari-libur.index') }}" class="btn-secondary inline-flex items-center">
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

    <form method="POST" action="{{ route('admin.hari-libur.store') }}">
        @csrf
        <div class="max-w-2xl mx-auto">
            <div class="card">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Hari Libur</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal" value="{{ old('tanggal') }}" required class="form-input">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Libur <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required 
                               class="form-input" placeholder="Contoh: Tahun Baru Imlek">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="form-input" 
                                  placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="rounded-lg bg-blue-50 p-4">
                        <div class="flex">
                            <svg class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm text-blue-800">Hari libur akan mempengaruhi perhitungan durasi cuti pegawai</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="btn-primary flex-1">
                            <svg class="mr-2 h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Simpan
                        </button>
                        <a href="{{ route('admin.hari-libur.index') }}" class="btn-secondary flex-1 text-center">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
