@extends('layouts.app')
@section('page-title', 'Histori Permohonan Cuti')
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
                <h2 class="text-2xl font-bold text-gray-900">Histori Permohonan Cuti</h2>
                <p class="mt-1 text-sm text-gray-500">Riwayat semua permohonan cuti</p>
            </div>
        </div>
        <a href="{{ route('laporan.lap-07.export-pdf', request()->query()) }}" target="_blank" class="btn-primary">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Export PDF
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-6">
        <form method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-input" value="{{ request('tanggal_mulai') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-input" value="{{ request('tanggal_selesai') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="form-input">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $key => $value)
                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $value }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Cuti</label>
                <select name="jenis_cuti_id" class="form-input">
                    <option value="">Semua Jenis</option>
                    @foreach($jenisCutis as $jc)
                        <option value="{{ $jc->id }}" {{ request('jenis_cuti_id') == $jc->id ? 'selected' : '' }}>{{ $jc->nama }}</option>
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nomor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pegawai</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Cuti</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Tanggal Pengajuan</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Tanggal Cuti</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Hari</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($data as $cuti)
                <tr>
                    <td class="px-6 py-4 text-sm">{{ $cuti->nomor_permohonan }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $cuti->pegawai->nama }}</div>
                        <div class="text-sm text-gray-500">{{ $cuti->pegawai->nip }}</div>
                    </td>
                    <td class="px-6 py-4">{{ $cuti->jenisCuti->nama }}</td>
                    <td class="px-6 py-4 text-center text-sm">{{ $cuti->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-center text-sm">
                        {{ $cuti->tanggal_mulai->format('d/m/Y') }} - {{ $cuti->tanggal_selesai->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 text-center">{{ $cuti->jumlah_hari }}</td>
                    <td class="px-6 py-4 text-center">
                        @php
                            $statusColors = [
                                'DRAFT' => 'gray',
                                'MENUNGGU_ATASAN' => 'yellow',
                                'MENUNGGU_PEJABAT' => 'blue',
                                'DISETUJUI' => 'green',
                                'DITOLAK' => 'red',
                                'DIBATALKAN' => 'gray',
                            ];
                            $color = $statusColors[$cuti->status] ?? 'gray';
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-{{ $color }}-100 text-{{ $color }}-800">
                            {{ $statuses[$cuti->status] ?? $cuti->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
