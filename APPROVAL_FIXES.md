# APPROVAL WORKFLOW FIXES

## Masalah yang Ditemukan

1. **Button approve/tolak masih muncul setelah approve**
   - Button tidak hilang setelah atasan approve
   - Penyebab: Kondisi `@if(in_array($cuti->status, ['MENUNGGU_ATASAN', 'MENUNGGU_PEJABAT']))` tidak cek user yang berwenang

2. **Timeline approval tidak update**
   - Status sudah MENUNGGU_PEJABAT tapi timeline masih "menunggu"
   - Penyebab: View menggunakan `tanggal_approval_atasan` tapi database menggunakan `tgl_persetujuan_atasan`

## Solusi yang Diterapkan

### 1. Fix Field Name Mismatch
**File**: `resources/views/cuti/show.blade.php`

Changed:
- `tanggal_approval_atasan` → `tgl_persetujuan_atasan`
- `tanggal_approval_pejabat` → `tgl_persetujuan_pejabat`

### 2. Fix Button Condition
**File**: `resources/views/approval/show.blade.php`

Added user authorization check:
```php
@php
    $user = Auth::user();
    $canApprove = false;
    
    // Cek apakah user adalah atasan yang berwenang dan status MENUNGGU_ATASAN
    if ($cuti->status === 'MENUNGGU_ATASAN' && $cuti->atasan_id == $user->id) {
        $canApprove = true;
    }
    
    // Cek apakah user adalah pejabat yang berwenang dan status MENUNGGU_PEJABAT
    if ($cuti->status === 'MENUNGGU_PEJABAT' && $cuti->pejabat_id == $user->id) {
        $canApprove = true;
    }
@endphp

@if($canApprove)
    <!-- Show approve/reject buttons -->
@endif
```

### 3. Backend Already Correct
**File**: `app/Services/CutiService.php`

Method `setujuiPermohonan()` sudah benar:
- Update `tgl_persetujuan_atasan` saat atasan approve
- Update `tgl_persetujuan_pejabat` saat pejabat approve
- Change status dari MENUNGGU_ATASAN → MENUNGGU_PEJABAT → DISETUJUI

## Test Results

✓ Status berubah dari MENUNGGU_ATASAN ke MENUNGGU_PEJABAT
✓ Field tgl_persetujuan_atasan terisi dengan timestamp
✓ Timeline approval sekarang menampilkan waktu approval yang benar
✓ Button approve/tolak hanya muncul untuk user yang berwenang

## Expected Behavior After Fix

1. **Saat atasan approve**:
   - Status: MENUNGGU_ATASAN → MENUNGGU_PEJABAT
   - tgl_persetujuan_atasan: terisi timestamp
   - Button approve/tolak: HILANG (karena bukan atasan lagi yang berwenang)
   - Timeline: Menampilkan checkmark hijau dan timestamp di "Persetujuan Atasan"

2. **Di POV pegawai (sender)**:
   - Timeline approval menampilkan: "Disetujui [waktu]" di bagian atasan
   - Timeline pejabat menampilkan: "Menunggu" dengan icon biru

3. **Di POV pejabat**:
   - Melihat permohonan dengan status MENUNGGU_PEJABAT
   - Button approve/tolak MUNCUL (karena pejabat yang berwenang)
   - Bisa approve untuk status final DISETUJUI
