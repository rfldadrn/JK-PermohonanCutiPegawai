@extends('layouts.app')
@section('page-title', 'Rekap Cuti Per Jenis Cuti')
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
                <h2 class="text-2xl font-bold text-gray-900">Statistik Per Jenis Cuti</h2>
                <p class="mt-1 text-sm text-gray-500">Tahun: {{ $tahun }}</p>
            </div>
        </div>
        <a href="{{ route('laporan.lap-03.export-pdf', request()->query()) }}" target="_blank" class="btn-primary">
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
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                <select name="tahun" class="form-input">
                    @for($year = date('Y'); $year >= date('Y') - 5; $year--)
                        <option value="{{ $year }}" {{ $tahun == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Cuti</label>
                <select name="jenis_cuti_id" class="form-input">
                    <option value="">Semua Jenis Cuti</option>
                    @foreach($jenisCutis as $jc)
                        <option value="{{ $jc->id }}">{{ $jc->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full">Filter</button>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="card">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Cuti</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total Permohonan</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total Pegawai</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total Hari</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($data as $item)
                <tr>
                    <td class="px-6 py-4">{{ $item['jenis_cuti'] }}</td>
                    <td class="px-6 py-4 text-center">{{ $item['kode'] }}</td>
                    <td class="px-6 py-4 text-center">{{ $item['total_permohonan'] }}</td>
                    <td class="px-6 py-4 text-center">{{ $item['total_pegawai'] }}</td>
                    <td class="px-6 py-4 text-center">{{ $item['total_hari'] }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
