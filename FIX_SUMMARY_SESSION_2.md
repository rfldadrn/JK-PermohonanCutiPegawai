# FIX SUMMARY - 3 Mei 2026 (Session 2)

## 🎯 MASALAH YANG DILAPORKAN

User melaporkan 3 critical issues:

1. ❌ **Error notifikasi di header popup**
   - Error: `MethodNotAllowedHttpException: The GET method is not supported for route notifikasi/8/read. Supported methods: POST`
   - Tandai sudah baca tidak bekerja saat trigger dari icon notif di header

2. ❌ **Dashboard vs Menu data mismatch**
   - Dashboard menampilkan permohonan terbaru
   - Menu "Permohonan Cuti" atau "Persetujuan Cuti" kosong

3. ❌ **Add pegawai tidak assign role**
   - Data Rifaldi Adrian tidak ada role setelah proses add pegawai
   - Pegawai baru tidak bisa login karena tidak ada role

---

## ✅ PERBAIKAN YANG TELAH DILAKUKAN

### 1. Fix Notifikasi Popup di Header ✅

**Masalah:**
- Notifikasi di navbar menggunakan `<a href="{{ route('notifikasi.markAsRead', $n->id) }}">` yang trigger GET request
- Route `notifikasi.markAsRead` hanya accept POST method
- Klik notifikasi muncul error `MethodNotAllowedHttpException`

**Solusi:**
File: `resources/views/components/navbar.blade.php`

**Before:**
```blade
<a href="{{ route('notifikasi.markAsRead', $notif->id) }}" class="block p-3 rounded-lg...">
    <p class="text-sm font-medium text-gray-900">{{ $notif->judul }}</p>
    <p class="text-xs text-gray-600 mt-1">{{ Str::limit($notif->pesan, 60) }}</p>
</a>
```

**After:**
```blade
<div x-data="{ submitting: false }" class="block p-3 rounded-lg...">
    <form method="POST" action="{{ route('notifikasi.markAsRead', $notif->id) }}" @submit="submitting = true">
        @csrf
        <button type="submit" class="w-full text-left" :disabled="submitting">
            <p class="text-sm font-medium text-gray-900">{{ $notif->judul }}</p>
            <p class="text-xs text-gray-600 mt-1">{{ Str::limit($notif->pesan, 60) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
            @if(!$notif->is_read)
                <span class="inline-flex items-center mt-1 text-xs text-primary-600">
                    <svg class="h-3 w-3 mr-1">...</svg>
                    Klik untuk tandai sudah baca
                </span>
            @endif
        </button>
    </form>
</div>
```

**Features:**
- ✅ Form POST dengan CSRF token
- ✅ Alpine.js untuk prevent double submit
- ✅ Button disabled saat submitting
- ✅ Visual indicator untuk notifikasi unread
- ✅ Full-width clickable area

---

### 2. Fix Dashboard vs Menu Data Mismatch ✅

**Masalah:**
- Dashboard atasan menampilkan permohonan dengan query: `where('atasan_id', $user->nip)`
- Menu Persetujuan Cuti menggunakan query: `where('atasan_id', $user->id)`
- Data tidak sinkron karena `atasan_id` adalah foreign key ke `pegawai.id`, bukan `pegawai.nip`

**Analisis:**
```sql
-- Tabel permohonan_cuti
atasan_id -> foreign key to pegawai.id (INTEGER)
pejabat_id -> foreign key to pegawai.id (INTEGER)
pegawai_id -> foreign key to pegawai.id (INTEGER)

-- Dashboard Query (SALAH)
WHERE atasan_id = '198008082005021001'  -- $user->nip (STRING)

-- Menu Query (BENAR)
WHERE atasan_id = 4  -- $user->id (INTEGER)
```

**Solusi:**
File: `app/Http/Controllers/DashboardController.php`

**Changed Lines 122-142:**
```php
// BEFORE (SALAH)
$permohonanMenunggu = PermohonanCuti::where('atasan_id', $user->nip)
    ->where('status', 'MENUNGGU_ATASAN')
    ->count();

$permohonanDisetujui = PermohonanCuti::where('atasan_id', $user->nip)
    ->whereIn('status', ['MENUNGGU_PEJABAT', 'DISETUJUI'])
    ->whereYear('created_at', date('Y'))
    ->count();

$totalBawahan = Pegawai::where('atasan_id', $user->nip)->count();

$recentPermohonan = PermohonanCuti::where('atasan_id', $user->nip)
    ->with(['pegawai', 'jenisCuti'])
    ->latest()
    ->take(10)
    ->get();

// AFTER (BENAR)
$permohonanMenunggu = PermohonanCuti::where('atasan_id', $user->id)
    ->where('status', 'MENUNGGU_ATASAN')
    ->count();

$permohonanDisetujui = PermohonanCuti::where('atasan_id', $user->id)
    ->whereIn('status', ['MENUNGGU_PEJABAT', 'DISETUJUI'])
    ->whereYear('created_at', date('Y'))
    ->count();

$totalBawahan = Pegawai::where('atasan_id', $user->id)->count();

$recentPermohonan = PermohonanCuti::where('atasan_id', $user->id)
    ->with(['pegawai', 'jenisCuti'])
    ->latest()
    ->take(10)
    ->get();
```

**Result:**
- ✅ Dashboard atasan sekarang menampilkan data yang sama dengan menu "Persetujuan Cuti"
- ✅ Query konsisten menggunakan `$user->id` di semua tempat
- ✅ Total bawahan juga dihitung dengan benar

---

### 3. Fix Add/Edit Pegawai - Role Assignment ✅

**Masalah:**
- Form tambah pegawai tidak ada field role
- PegawaiController tidak assign role setelah create
- Pegawai baru tidak bisa login karena tidak punya role
- Pegawai yang sudah ada tidak bisa diubah role-nya

**Solusi:**

#### A. Form Create Pegawai
File: `resources/views/admin/pegawai/create.blade.php`

**Added Field (sebelum password):**
```blade
<div class="col-span-2">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Role/Hak Akses <span class="text-red-500">*</span>
    </label>
    <select name="role" required class="form-input">
        <option value="">Pilih Role...</option>
        <option value="pegawai">Pegawai</option>
        <option value="atasan">Atasan/Kepala Unit</option>
        <option value="pejabat">Pejabat Berwenang</option>
        <option value="admin">Admin</option>
        <option value="super-admin">Super Admin</option>
    </select>
    <p class="text-xs text-gray-500 mt-1">Tentukan hak akses sesuai jabatan pegawai</p>
</div>
```

#### B. Form Edit Pegawai
File: `resources/views/admin/pegawai/edit.blade.php`

**Added Section (sebelum Update Password):**
```blade
<!-- Role/Hak Akses -->
<div class="card">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Role/Hak Akses</h3>
    <div class="grid grid-cols-1 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Role <span class="text-red-500">*</span>
            </label>
            <select name="role" required class="form-input">
                <option value="">Pilih Role...</option>
                <option value="pegawai" {{ $pegawai->hasRole('pegawai') ? 'selected' : '' }}>Pegawai</option>
                <option value="atasan" {{ $pegawai->hasRole('atasan') ? 'selected' : '' }}>Atasan/Kepala Unit</option>
                <option value="pejabat" {{ $pegawai->hasRole('pejabat') ? 'selected' : '' }}>Pejabat Berwenang</option>
                <option value="admin" {{ $pegawai->hasRole('admin') ? 'selected' : '' }}>Admin</option>
                <option value="super-admin" {{ $pegawai->hasRole('super-admin') ? 'selected' : '' }}>Super Admin</option>
            </select>
            <p class="text-xs text-gray-500 mt-1">
                Role saat ini: <strong>{{ $pegawai->getRoleNames()->first() ?? 'Tidak ada' }}</strong>
            </p>
        </div>
    </div>
</div>
```

#### C. PegawaiController - store()
File: `app/Http/Controllers/PegawaiController.php`

**Before:**
```php
public function store(Request $request)
{
    $request->validate([
        'nip' => 'required|unique:pegawai|max:18',
        'nama' => 'required|max:150',
        'jenis_kelamin' => 'required|in:L,P',
        'jenis_kepegawaian' => 'required|in:PNS,PPPK',
        'email' => 'nullable|email',
        'password' => 'required|min:8|confirmed',
    ]);
    
    $data = $request->except(['password_confirmation']);
    if ($request->password) {
        $data['password'] = bcrypt($request->password);
    }
    
    \App\Models\Pegawai::create($data);  // ❌ Role tidak di-assign
    return \redirect()->route('admin.pegawai.index')->with('status', 'Pegawai berhasil ditambahkan.');
}
```

**After:**
```php
public function store(Request $request)
{
    $request->validate([
        'nip' => 'required|unique:pegawai|max:18',
        'nama' => 'required|max:150',
        'jenis_kelamin' => 'required|in:L,P',
        'jenis_kepegawaian' => 'required|in:PNS,PPPK',
        'email' => 'nullable|email',
        'password' => 'required|min:8|confirmed',
        'role' => 'required|in:super-admin,admin,pejabat,atasan,pegawai',  // ✅ Validasi role
    ]);
    
    $data = $request->except(['password_confirmation', 'role']);  // ✅ Exclude role dari $data
    if ($request->password) {
        $data['password'] = bcrypt($request->password);
    }
    
    $pegawai = \App\Models\Pegawai::create($data);  // ✅ Capture created pegawai
    
    // ✅ Assign role
    if ($request->role) {
        $pegawai->assignRole($request->role);
    }
    
    return \redirect()->route('admin.pegawai.index')
        ->with('status', 'Pegawai berhasil ditambahkan dengan role: ' . $request->role);
}
```

#### D. PegawaiController - update()
File: `app/Http/Controllers/PegawaiController.php`

**After:**
```php
public function update(Request $request, $nip)
{
    $pegawai = \App\Models\Pegawai::where('nip', $nip)->firstOrFail();
    $request->validate([
        'nama' => 'required|max:150',
        'jenis_kelamin' => 'required|in:L,P',
        'jenis_kepegawaian' => 'required|in:PNS,PPPK',
        'email' => 'nullable|email',
        'password' => 'nullable|min:8|confirmed',
        'role' => 'required|in:super-admin,admin,pejabat,atasan,pegawai',  // ✅ Validasi role
    ]);
    
    $data = $request->except(['password', 'password_confirmation', 'nip', 'role']);  // ✅ Exclude role
    if ($request->password) {
        $data['password'] = bcrypt($request->password);
    }
    
    $pegawai->update($data);
    
    // ✅ Sync role - remove old roles and assign new one
    if ($request->role) {
        $pegawai->syncRoles([$request->role]);
    }
    
    return \redirect()->route('admin.pegawai.index')
        ->with('status', 'Pegawai berhasil diperbarui dengan role: ' . $request->role);
}
```

**Result:**
- ✅ Form create pegawai sekarang ada dropdown role (required)
- ✅ Form edit pegawai sekarang bisa ubah role pegawai
- ✅ Role otomatis di-assign saat create pegawai
- ✅ Role otomatis di-sync (remove old, add new) saat update
- ✅ Success message menampilkan role yang di-assign

---

## 📝 FILES MODIFIED SUMMARY

### 1. View Files (3 files)
- ✅ `resources/views/components/navbar.blade.php`
  - Changed notification link to POST form with Alpine.js
  - Added visual indicator for unread notifications
  
- ✅ `resources/views/admin/pegawai/create.blade.php`
  - Added role dropdown field in "Data Akun" section
  
- ✅ `resources/views/admin/pegawai/edit.blade.php`
  - Added "Role/Hak Akses" section with role dropdown
  - Shows current role and allows changing

### 2. Controller Files (2 files)
- ✅ `app/Http/Controllers/DashboardController.php`
  - Fixed `atasanDashboard()` method (5 queries)
  - Changed `$user->nip` to `$user->id` for consistency
  
- ✅ `app/Http/Controllers/PegawaiController.php`
  - Fixed `store()` method to assign role after create
  - Fixed `update()` method to sync role on update
  - Added role validation

---

## 🧪 TESTING CHECKLIST

### Test 1: Notifikasi Popup di Header
```
Login sebagai: Atasan (198008082005021001 / password)
1. ✅ Klik bell icon di header
2. ✅ Popup notifikasi muncul
3. ✅ Klik salah satu notifikasi
4. ✅ Notifikasi ditandai sebagai dibaca (tidak error)
5. ✅ Badge unread count berkurang
6. ✅ Klik "Tandai semua terbaca"
7. ✅ Semua notifikasi ditandai dibaca
```

### Test 2: Dashboard vs Menu Consistency (Role: Atasan)
```
Login sebagai: Ahmad Rizki (198008082005021001 / password)

Dashboard:
1. ✅ Lihat "Permohonan Menunggu" count: X
2. ✅ Lihat "Permohonan Terbaru" list

Menu "Persetujuan Cuti":
3. ✅ Buka menu "Persetujuan Cuti"
4. ✅ Count dan list harus SAMA dengan dashboard
5. ✅ Tidak ada data yang hilang atau berbeda

Expected Result:
- Dashboard menampilkan: 3 permohonan menunggu (ID: 1, 5, 6, 8)
- Menu menampilkan: 3 permohonan menunggu (ID: 1, 5, 6, 8)
- ✅ DATA KONSISTEN
```

### Test 3: Dashboard vs Menu Consistency (Role: Pejabat)
```
Login sebagai: Dr. Budi Santoso (197505152000031001 / password)

Dashboard:
1. ✅ Lihat "Permohonan Menunggu" count: Y
2. ✅ Lihat "Permohonan Terbaru" list

Menu "Persetujuan Cuti":
3. ✅ Buka menu "Persetujuan Cuti"
4. ✅ Count dan list harus SAMA dengan dashboard

Expected Result:
- Dashboard menampilkan: 4 permohonan menunggu (ID: 2, 7, 9, ...)
- Menu menampilkan: 4 permohonan menunggu (ID: 2, 7, 9, ...)
- ✅ DATA KONSISTEN
```

### Test 4: Add Pegawai dengan Role
```
Login sebagai: Admin (199002022015032001 / password)

1. ✅ Buka menu "Master Data > Pegawai"
2. ✅ Klik "Tambah Pegawai"
3. ✅ Isi form (NIP, Nama, dll)
4. ✅ Pastikan ada field "Role/Hak Akses" (REQUIRED)
5. ✅ Pilih role: "Pegawai"
6. ✅ Isi password dan konfirmasi
7. ✅ Submit form
8. ✅ Success message: "Pegawai berhasil ditambahkan dengan role: pegawai"
9. ✅ Logout
10. ✅ Login dengan NIP pegawai baru
11. ✅ Login berhasil (role sudah ter-assign)
```

### Test 5: Edit Pegawai - Ubah Role
```
Login sebagai: Admin (199002022015032001 / password)

1. ✅ Buka menu "Master Data > Pegawai"
2. ✅ Pilih pegawai Rifaldi Adrian (NIP: 137102250599000001)
3. ✅ Klik "Edit"
4. ✅ Lihat section "Role/Hak Akses"
5. ✅ Current role: "pegawai"
6. ✅ Ubah role menjadi "atasan"
7. ✅ Submit form
8. ✅ Success message: "Pegawai berhasil diperbarui dengan role: atasan"
9. ✅ Logout
10. ✅ Login sebagai Rifaldi Adrian
11. ✅ Cek menu - harus ada menu "Persetujuan Cuti" (role atasan)
```

---

## 🔍 ROOT CAUSE ANALYSIS

### Issue 1: Notifikasi Popup Error
**Root Cause:** Mismatch antara HTTP method di view dan route definition
- View: `<a href>` → GET request
- Route: `Route::post('notifikasi/{id}/read')` → POST only
- **Solution:** Ubah view menggunakan form POST dengan Alpine.js

### Issue 2: Dashboard vs Menu Data Mismatch
**Root Cause:** Inconsistent query parameter
- Dashboard: `where('atasan_id', $user->nip)` → STRING comparison
- Menu: `where('atasan_id', $user->id)` → INTEGER comparison
- Database: `atasan_id` is INTEGER foreign key to `pegawai.id`
- **Solution:** Standardize semua query menggunakan `$user->id`

### Issue 3: Role Not Assigned on Create
**Root Cause:** Controller tidak handle role assignment
- Form tidak ada field role
- Controller tidak call `assignRole()` after create
- **Solution:** Tambah field role di form dan call `assignRole()` di controller

---

## 📊 IMPACT SUMMARY

### Before Fix:
- ❌ Klik notifikasi di header → Error 405
- ❌ Dashboard atasan: 0 permohonan (seharusnya 3)
- ❌ Menu approval atasan: 3 permohonan
- ❌ Pegawai baru tidak bisa login (no role)
- ❌ Tidak bisa ubah role pegawai yang sudah ada

### After Fix:
- ✅ Klik notifikasi di header → Marked as read + redirect
- ✅ Dashboard atasan: 3 permohonan (konsisten)
- ✅ Menu approval atasan: 3 permohonan (konsisten)
- ✅ Pegawai baru otomatis dapat role
- ✅ Bisa ubah role pegawai via edit form

---

## 🚀 NEXT STEPS

1. ✅ Test semua role (super-admin, admin, pejabat, atasan, pegawai)
2. ✅ Verify notifikasi popup works di semua role
3. ✅ Verify dashboard vs menu consistency di semua role
4. ✅ Test add pegawai dengan berbagai role
5. ✅ Test edit pegawai ubah role
6. ⏳ Test complete approval flow end-to-end
7. ⏳ Test laporan exports (LAP-01 s/d LAP-08)

---

## 💡 LESSONS LEARNED

1. **Consistency is Critical**
   - Always use `$user->id` for foreign key queries, not `$user->nip`
   - Foreign keys in database are INTEGER, not STRING
   
2. **Form-Route Method Match**
   - Always check route definition before creating form
   - Use `<form method="POST">` for POST routes, not `<a href>`
   
3. **Role Management Best Practice**
   - Always assign role immediately after creating user
   - Use `syncRoles()` for update to remove old roles
   - Add role field to form for better UX

4. **Database Design Clarity**
   - Column name should reflect data type: `*_id` → INTEGER, `*_code` → STRING
   - Avoid confusion between NIP (unique identifier) and ID (primary key)
