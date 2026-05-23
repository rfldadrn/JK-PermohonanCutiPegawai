@extends('layouts.app')
@section('page-title', 'Pegawai Sedang Cuti Hari Ini')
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
                <h2 class="text-2xl font-bold text-gray-900">Pegawai Sedang Cuti Hari Ini</h2>
                <p class="mt-1 text-sm text-gray-500">{{ date('d F Y') }}</p>
            </div>
        </div>
        <a href="{{ route('laporan.lap-05.export-pdf', request()->query()) }}" target="_blank" class="btn-primary">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Export PDF
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-6">
        <form method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">OPD</label>
                <select name="opd_kode" class="form-input">
                    <option value="">Semua OPD</option>
                    @foreach($opds as $opd)
                        <option value="{{ $opd->kode }}">{{ $opd->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Unit Kerja</label>
                <select name="unit_kerja_kode" class="form-input">
                    <option value="">Semua Unit Kerja</option>
                    @foreach($unitKerjas as $uk)
                        <option value="{{ $uk->kode }}">{{ $uk->nama }}</option>
                    @endforeach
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
        <span>Menampilkan {{ $data->count() }} pegawai yang sedang cuti hari ini</span>
    </div>

    <!-- Data Table -->
    <div class="card">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIP</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">OPD</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Cuti</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Tanggal Mulai</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Tanggal Selesai</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah Hari</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($data as $cuti)
                <tr>
                    <td class="px-6 py-4">{{ $cuti->pegawai->nip }}</td>
                    <td class="px-6 py-4">{{ $cuti->pegawai->nama_lengkap }}</td>
                    <td class="px-6 py-4">{{ $cuti->pegawai->opd->nama ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $cuti->jenisCuti->nama }}</td>
                    <td class="px-6 py-4 text-center">{{ $cuti->tanggal_mulai->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-center">{{ $cuti->tanggal_selesai->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-center">{{ $cuti->jumlah_hari }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada pegawai yang sedang cuti hari ini</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
