# Testing Guide - Laporan PDF

## 📋 Pre-requisites
1. Server Laravel sudah running
2. Database sudah terisi dengan data pegawai dan permohonan cuti
3. Login sebagai user dengan role: `admin` atau `super-admin`

## 🧪 Test Scenarios

### 1. Test Laporan Index
**URL**: `http://localhost/laporan`

**Expected Result**:
- ✅ Menampilkan 10 card laporan
- ✅ 2 card baru terlihat: "Laporan Data Pegawai" dan "Laporan Pengajuan Cuti"
- ✅ Semua card clickable dan mengarah ke halaman masing-masing

### 2. Test LAP-09: Laporan Data Pegawai
**URL**: `http://localhost/laporan/lap-09`

**Steps**:
1. Buka halaman
2. Coba filter berdasarkan OPD
3. Coba filter berdasarkan Status Aktif
4. Klik tombol "Export PDF"

**Expected Result**:
- ✅ Tabel menampilkan data pegawai sesuai filter
- ✅ Tombol Export PDF terlihat di pojok kanan atas
- ✅ PDF terbuka di tab baru dengan format landscape
- ✅ PDF berisi tabel dengan kolom lengkap (NIP, Nama, OPD, Unit Kerja, Golongan, dll)
- ✅ Header kop surat Pemkot Padang terlihat
- ✅ Footer dengan TTD pejabat berwenang

### 3. Test LAP-10: Laporan Pengajuan Cuti
**URL**: `http://localhost/laporan/lap-10`

**Steps**:
1. Buka halaman
2. Isi filter tanggal mulai dan selesai
3. Pilih status tertentu (misal: DISETUJUI)
4. Klik Filter
5. Lihat statistik di dashboard
6. Klik tombol "Export PDF"

**Expected Result**:
- ✅ Dashboard menampilkan 4 statistik: Total, Disetujui, Menunggu, Ditolak
- ✅ Tabel menampilkan data sesuai filter
- ✅ Status badge berwarna sesuai status
- ✅ Kolom Aksi menampilkan icon PDF untuk cuti yang disetujui
- ✅ PDF export berfungsi dengan format landscape
- ✅ PDF menampilkan periode filter yang dipilih

### 4. Test PDF Export pada Laporan Existing

#### LAP-01: Rekap Cuti Per Pegawai
**URL**: `http://localhost/laporan/lap-01`
- ✅ Tombol Export PDF muncul
- ✅ PDF format portrait
- ✅ Tabel dengan total di footer

#### LAP-02: Rekap Cuti Per Unit Kerja
**URL**: `http://localhost/laporan/lap-02`
- ✅ Tombol Export PDF muncul (NEW)
- ✅ PDF format landscape
- ✅ Rincian per jenis cuti tampil

#### LAP-03: Statistik Per Jenis Cuti
**URL**: `http://localhost/laporan/lap-03`
- ✅ Tombol Export PDF muncul (NEW)
- ✅ PDF format portrait
- ✅ Total permohonan dan hari terlihat

#### LAP-04: Statistik Per OPD
**URL**: `http://localhost/laporan/lap-04`
- ✅ Tombol Export PDF muncul (NEW)
- ✅ PDF format landscape
- ✅ Breakdown per jenis cuti per OPD

#### LAP-05: Pegawai Sedang Cuti Hari Ini
**URL**: `http://localhost/laporan/lap-05`
- ✅ Tombol Export PDF muncul (NEW)
- ✅ Info box dengan total pegawai cuti
- ✅ PDF dengan tanggal hari ini

#### LAP-06: Sisa Cuti Pegawai
**URL**: `http://localhost/laporan/lap-06`
- ✅ Tombol Export PDF muncul (NEW)
- ✅ PDF format landscape
- ✅ Kolom Hak, Terpakai, Sisa terlihat jelas

#### LAP-07: Histori Permohonan
**URL**: `http://localhost/laporan/lap-07`
- ✅ Tombol Export PDF muncul (NEW)
- ✅ PDF dengan status badge berwarna
- ✅ Filter periode preserved di PDF

### 5. Test Surat Cuti (LAP-08)
**URL**: Via detail permohonan cuti yang sudah disetujui

**Steps**:
1. Buka halaman LAP-10 atau LAP-07
2. Cari permohonan dengan status DISETUJUI
3. Klik icon PDF di kolom Aksi
   ATAU
4. Akses langsung: `http://localhost/laporan/surat-cuti/{id}/pdf`

**Expected Result**:
- ✅ PDF surat cuti resmi terbuka
- ✅ Kop surat dengan logo (jika ada)
- ✅ Data pegawai lengkap
- ✅ Informasi cuti (jenis, tanggal, jumlah hari)
- ✅ Ruang untuk tanda tangan

## 🔍 Quality Checks

### PDF Quality
Untuk setiap PDF export, pastikan:
- ✅ Header dengan kop surat terlihat
- ✅ Tabel dengan border hitam dan header grey
- ✅ Text tidak terpotong
- ✅ Font size readable (tidak terlalu kecil)
- ✅ Footer dengan TTD placeholder
- ✅ Nama file deskriptif (contoh: `laporan_data_pegawai_2026-05-09.pdf`)
- ✅ Paper size A4 (portrait/landscape sesuai)
- ✅ Margins appropriate

### Filter Persistence
- ✅ Filter yang dipilih di web UI preserved saat export PDF
- ✅ Query parameters tetap ada di URL export

### UI/UX
- ✅ Tombol Export PDF konsisten di semua halaman (pojok kanan atas)
- ✅ Icon download terlihat jelas
- ✅ Hover effect pada tombol
- ✅ PDF open di new tab (target="_blank")

## 🐛 Common Issues & Solutions

### Issue 1: PDF tidak muncul / blank
**Solution**: 
- Cek apakah dompdf sudah terinstall
- Run: `composer require barryvdh/laravel-dompdf`
- Clear cache: `php artisan config:clear`

### Issue 2: Data tidak muncul di PDF
**Solution**:
- Cek apakah ada data di database
- Cek filter yang diterapkan (mungkin terlalu strict)
- Lihat error log Laravel

### Issue 3: Layout PDF berantakan
**Solution**:
- Pastikan CSS inline di view PDF sudah benar
- Cek tag penutup HTML
- Test dengan data yang lebih sedikit dulu

### Issue 4: 404 Not Found saat akses route
**Solution**:
- Run: `php artisan route:clear`
- Run: `php artisan route:cache`
- Restart server

### Issue 5: Permission denied saat generate PDF
**Solution**:
- Pastikan folder `storage/` writable
- Run: `chmod -R 775 storage/`
- Run: `php artisan storage:link`

## ✅ Test Checklist

Print dan centang setelah test berhasil:

- [ ] LAP-01 Web UI berfungsi
- [ ] LAP-01 PDF Export berfungsi
- [ ] LAP-02 Web UI berfungsi
- [ ] LAP-02 PDF Export berfungsi (NEW)
- [ ] LAP-03 Web UI berfungsi
- [ ] LAP-03 PDF Export berfungsi (NEW)
- [ ] LAP-04 Web UI berfungsi
- [ ] LAP-04 PDF Export berfungsi (NEW)
- [ ] LAP-05 Web UI berfungsi
- [ ] LAP-05 PDF Export berfungsi (NEW)
- [ ] LAP-06 Web UI berfungsi
- [ ] LAP-06 PDF Export berfungsi (NEW)
- [ ] LAP-07 Web UI berfungsi
- [ ] LAP-07 PDF Export berfungsi (NEW)
- [ ] LAP-08 Surat Cuti PDF berfungsi
- [ ] LAP-09 Web UI berfungsi (NEW)
- [ ] LAP-09 PDF Export berfungsi (NEW)
- [ ] LAP-10 Web UI berfungsi (NEW)
- [ ] LAP-10 PDF Export berfungsi (NEW)
- [ ] Laporan Index menampilkan 10 laporan
- [ ] Semua filter berfungsi
- [ ] Semua tombol Export PDF terlihat
- [ ] PDF format sesuai (portrait/landscape)
- [ ] Kop surat terlihat di semua PDF
- [ ] Data di PDF sesuai dengan filter

## 📊 Expected Test Results

### Success Criteria
- **10/10** Laporan web UI berfungsi
- **10/10** PDF export berfungsi
- **All filters** working properly
- **Consistent UI** across all pages
- **Professional PDF** output

### Sample Data Needed
Untuk test yang optimal, pastikan database memiliki:
- Minimal 10 pegawai dengan berbagai OPD
- Minimal 20 permohonan cuti dengan berbagai status
- Beberapa permohonan cuti yang DISETUJUI (untuk test surat)
- Data pada tahun berjalan

## 🎯 Performance Test
- [ ] PDF generation < 3 detik untuk data 100 baris
- [ ] PDF generation < 5 detik untuk data 500 baris
- [ ] PDF generation < 10 detik untuk data 1000 baris

## 🔐 Security Test
- [ ] User non-admin tidak bisa akses route laporan
- [ ] PDF tidak bisa diakses tanpa login
- [ ] Route protection middleware berfungsi

---

**Happy Testing!** 🚀

Jika menemukan bug, catat:
1. URL yang diakses
2. Filter yang digunakan
3. Error message
4. Screenshot jika perlu
