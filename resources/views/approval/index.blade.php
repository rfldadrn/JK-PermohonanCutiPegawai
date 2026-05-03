@extends('layouts.app')

@section('page-title', 'Persetujuan Cuti')

@section('content')
<div class="py-6" x-data="approvalIndex()">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Persetujuan Cuti</h2>
        <p class="mt-1 text-sm text-gray-500">Kelola permohonan cuti yang memerlukan persetujuan Anda</p>
    </div>

    @if(session('status'))
        <div class="mb-6 rounded-lg border-l-4 border-green-500 bg-green-50 p-4">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="ml-3 text-sm font-medium text-green-800">{{ session('status') }}</p>
            </div>
        </div>
    @endif

    <!-- Filters & Search -->
    <div class="card mb-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari Pegawai</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <input type="text" x-model="search" placeholder="Nama atau NIP..." class="form-input pl-10">
                </div>
            </div>

            <!-- Jenis Cuti Filter -->
            <div>
                <label for="jenisCutiFilter" class="block text-sm font-medium text-gray-700 mb-2">Jenis Cuti</label>
                <select x-model="jenisCutiFilter" class="form-input">
                    <option value="">Semua Jenis</option>
                    @foreach(\App\Models\JenisCuti::all() as $jenis)
                        <option value="{{ $jenis->nama }}">{{ $jenis->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label for="statusFilter" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select x-model="statusFilter" class="form-input">
                    <option value="">Semua</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Pemohon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Jenis Cuti</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Periode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Durasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($permohonan as $index => $c)
                        <tr x-show="filterRow({{ json_encode([
                            'nama' => $c->pegawai->nama ?? '',
                            'nip' => $c->pegawai->nip ?? '',
                            'jenis' => $c->jenisCuti->nama ?? '',
                            'status' => $c->status
                        ]) }})" class="hover:bg-gray-50 transition-colors">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0 rounded-full bg-primary-100 flex items-center justify-center">
                                        <span class="text-primary-700 font-semibold text-sm">{{ strtoupper(substr($c->pegawai->nama ?? 'U', 0, 2)) }}</span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $c->pegawai->nama ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">{{ $c->pegawai->nip ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ $c->jenisCuti->nama ?? 'N/A' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($c->tanggal_mulai)->format('d M') }} - 
                                {{ \Carbon\Carbon::parse($c->tanggal_selesai)->format('d M Y') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                    {{ $c->jumlah_hari }} hari
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if(in_array($c->status, ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT']))
                                    <span class="badge badge-warning">{{ $c->status === 'MENUNGGU_ATASAN' ? 'Menunggu Atasan' : 'Menunggu Pejabat' }}</span>
                                @elseif($c->status === 'DISETUJUI')
                                    <span class="badge badge-success">Disetujui</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium">
                                <a href="{{ route('approval.show', $c->id) }}" class="text-primary-600 hover:text-primary-900 inline-flex items-center">
                                    <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada permohonan</h3>
                                <p class="mt-1 text-sm text-gray-500">Belum ada permohonan cuti yang perlu disetujui</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function approvalIndex() {
    return {
        search: '',
        jenisCutiFilter: '',
        statusFilter: '',
        
        filterRow(row) {
            // Search filter (nama atau NIP)
            if (this.search) {
                const searchLower = this.search.toLowerCase();
                if (!row.nama.toLowerCase().includes(searchLower) && 
                    !row.nip.toLowerCase().includes(searchLower)) {
                    return false;
                }
            }
            
            // Jenis Cuti filter
            if (this.jenisCutiFilter && row.jenis !== this.jenisCutiFilter) {
                return false;
            }
            
            // Status filter
            if (this.statusFilter && row.status !== this.statusFilter) {
                return false;
            }
            
            return true;
        }
    }
}
</script>
@endsection
