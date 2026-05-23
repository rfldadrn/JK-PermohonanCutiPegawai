@extends('layouts.app')
@section('page-title', 'Laporan Data Pegawai')
@section('content')
<div class="py-6">
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('laporan.index') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Laporan Data Pegawai</h2>
                <p class="mt-1 text-sm text-gray-500">Master data pegawai</p>
            </div>
        </div>
        <a href="{{ route('laporan.lap-09.export-pdf', request()->query()) }}" target="_blank" class="btn-primary">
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
                    @foreach($opds as $opd)
                        <option value="{{ $opd->kode }}" {{ request('opd_kode') == $opd->kode ? 'selected' : '' }}>
                            {{ $opd->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Unit Kerja</label>
                <select name="unit_kerja_kode" class="form-input">
                    <option value="">Semua Unit Kerja</option>
                    @foreach($unitKerjas as $uk)
                        <option value="{{ $uk->kode }}" {{ request('unit_kerja_kode') == $uk->kode ? 'selected' : '' }}>
                            {{ $uk->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status_aktif" class="form-input">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('status_aktif') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('status_aktif') == '0' ? 'selected' : '' }}>Non-Aktif</option>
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
        <span>Menampilkan {{ $data->count() }} pegawai</span>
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
                @forelse($data as $pegawai)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm">{{ $pegawai->nip }}</td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->nama_lengkap }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $pegawai->opd->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $pegawai->unitKerja->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm text-center">{{ $pegawai->golongan ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $pegawai->jabatan_nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm text-center">
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $pegawai->jenis_kepegawaian == 'PNS' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $pegawai->jenis_kepegawaian }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($pegawai->is_active)
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                Aktif
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                Non-Aktif
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">Tidak ada data pegawai</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
