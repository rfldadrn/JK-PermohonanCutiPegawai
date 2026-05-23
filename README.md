# Aplikasi Permohonan Cuti Pegawai Pemkot Padang

Aplikasi berbasis web untuk digitalisasi proses permohonan dan persetujuan cuti pegawai di lingkungan Pemerintah Kota Padang. Dibangun dengan Laravel 12, aplikasi ini mendukung penerapan e-Government dengan alur approval bertingkat, notifikasi real-time, dan sistem pelaporan yang komprehensif.

## 📋 Fitur Utama

### Untuk Pegawai
- ✅ Pengajuan permohonan cuti secara mandiri melalui web
- ✅ Monitoring status permohonan cuti real-time
- ✅ Notifikasi persetujuan/penolakan cuti
- ✅ Melihat saldo hak cuti per jenis cuti
- ✅ Riwayat permohonan cuti

### Untuk Atasan & Pejabat
- ✅ Dashboard approval permohonan cuti bawahan
- ✅ Setujui atau tolak permohonan dengan catatan
- ✅ Kalender cuti tim/unit kerja
- ✅ Notifikasi email dan in-app untuk permohonan baru

### Untuk Admin Kepegawaian
- ✅ Dashboard monitoring seluruh permohonan cuti
- ✅ Cetak surat cuti resmi format PDF
- ✅ Kelola data master (jenis cuti, hari libur, quota cuti)
- ✅ 10 jenis laporan lengkap (pegawai, cuti, pengajuan) - Excel & PDF
- ✅ Manajemen data pegawai
- ✅ Export laporan dengan format profesional siap cetak

### Untuk Super Admin
- ✅ Manajemen user dan role
- ✅ Konfigurasi sistem
- ✅ Sinkronisasi data dari SIASN
- ✅ Pengaturan quota cuti dinamis

## 🛠️ Tech Stack

| Komponen | Teknologi | Versi |
|----------|-----------|-------|
| Backend Framework | Laravel | 12.x |
| Database | MySQL | 8.x |
| Frontend | Blade + Bootstrap 5 | - |
| Authentication | Laravel Breeze | 2.x |
| Role & Permission | Spatie Laravel Permission | 6.x |
| Export Excel | Maatwebsite Excel | 3.x |
| Export PDF | Barryvdh DomPDF | 3.x |

## 📦 Struktur Database

Aplikasi menggunakan 9 tabel utama:

1. **opd** - Organisasi Perangkat Daerah
2. **unit_kerja** - Unit kerja dalam OPD
3. **jenis_cuti** - Master jenis cuti (sesuai PP 11/2017)
4. **cuti_quota_settings** - Pengaturan quota cuti dinamis
5. **pegawai** - Data pegawai (user authentication)
6. **permohonan_cuti** - Transaksi permohonan cuti
7. **riwayat_cuti** - Saldo dan riwayat penggunaan cuti
8. **hari_libur** - Kalender hari libur nasional & cuti bersama
9. **notifikasi** - Notifikasi in-app

## 🚀 Instalasi

### Prasyarat
- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js & NPM (untuk frontend assets)

### Langkah Instalasi

1. **Clone atau Copy Project**
```bash
cd C:\laragon\www\aplikasi-cuti-pemkot-padang
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Konfigurasi Environment**
```bash
copy .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aplikasi_cuti_pemkot_padang
DB_USERNAME=root
DB_PASSWORD=
```

4. **Generate Application Key**
```bash
php artisan key:generate
```

5. **Jalankan Migration**
```bash
php artisan migrate
```

6. **Jalankan Seeder**
```bash
php artisan db:seed
```

Seeder akan membuat:
- 6 jenis cuti sesuai PP No. 11 Tahun 2017
- Hari libur nasional dan cuti bersama 2025
- 5 role (pegawai, atasan, pejabat, admin, super-admin)
- 6 user demo untuk testing
- Pengaturan quota cuti default

7. **Link Storage**
```bash
php artisan storage:link
```

8. **Build Frontend Assets**
```bash
npm run build
```

9. **Jalankan Aplikasi**
```bash
php artisan serve
```

Aplikasi dapat diakses di: http://localhost:8000

## 👥 Akun Demo

Setelah seeder dijalankan, Anda dapat login dengan akun berikut:

| Role | NIP | Password | Email |
|------|-----|----------|-------|
| Super Admin | 199001012015031001 | 199001012015031001 | admin@pemkotpadang.go.id |
| Admin Kepegawaian | 199002022015032001 | 199002022015032001 | kepegawaian@pemkotpadang.go.id |
| Pejabat (Kepala Dinas) | 197505152000031001 | 197505152000031001 | kepala.disdik@pemkotpadang.go.id |
| Atasan (Kepala Bidang) | 198008082005021001 | 198008082005021001 | kabid.dikdas@pemkotpadang.go.id |
| Pegawai PNS | 199206152019032001 | 199206152019032001 | rina.marlina@pemkotpadang.go.id |
| Pegawai PPPK | 199801012021212001 | 199801012021212001 | dedi.kurniawan@pemkotpadang.go.id |

**Note:** Default password adalah NIP pegawai. User akan diminta mengganti password saat login pertama kali (kecuali Super Admin).

Super Admin:
NIP: 199001012015031001
Password: 199001012015031001

Admin Kepegawaian:
NIP: 199002022015032001
Password: 199002022015032001

Pejabat Berwenang:
NIP: 197505152000031001
Password: 197505152000031001

Atasan:
NIP: 198008082005021001
Password: 198008082005021001

Pegawai PNS:
NIP: 199206152019032001
Password: 199206152019032001

## 🔐 Role & Permission

Aplikasi menggunakan 5 role utama:

### 1. Pegawai
- Mengajukan permohonan cuti
- Melihat dan membatalkan permohonan sendiri
- Melihat saldo hak cuti
- Melihat riwayat cuti

### 2. Atasan
- Semua hak Pegawai +
- Menyetujui/menolak permohonan cuti bawahan (approval level 1)
- Melihat kalender cuti tim

### 3. Pejabat
- Semua hak Pegawai +
- Menyetujui/menolak permohonan yang sudah disetujui atasan (approval level 2)

### 4. Admin Kepegawaian
- Melihat semua permohonan cuti
- Cetak surat cuti resmi
- Kelola data master (jenis cuti, hari libur, quota cuti)
- Kelola data pegawai
- Akses semua laporan
- Export laporan ke Excel/PDF

### 5. Super Admin
- Akses penuh ke semua fitur
- Manajemen user dan role
- Konfigurasi sistem
- Sinkronisasi data SIASN

## 📊 Jenis Cuti (PP No. 11 Tahun 2017)

| Kode | Nama | Hak | Syarat |
|------|------|-----|--------|
| CT | Cuti Tahunan | 12 hari/tahun | Masa kerja >= 1 tahun |
| CB | Cuti Besar | 90 hari | Masa kerja >= 6 tahun berkelanjutan (PNS) |
| CS | Cuti Sakit | Sesuai surat dokter | Wajib surat keterangan dokter |
| CM | Cuti Melahirkan | 90 hari | Pegawai perempuan |
| CAP | Cuti Alasan Penting | Maks 30 hari/tahun | Alasan mendesak (pernikahan, kematian, dll) |
| CBR | Cuti Bersama | Sesuai Keppres | Ditetapkan pemerintah |

## 🔄 Alur Persetujuan Cuti

```
Pegawai → Atasan Langsung → Pejabat Berwenang → Admin Cetak Surat
```

1. Pegawai mengajukan permohonan cuti
2. Sistem mengirim notifikasi ke **Atasan Langsung**
3. Atasan menyetujui/menolak (approval level 1)
4. Jika disetujui, notifikasi ke **Pejabat Berwenang**
5. Pejabat menyetujui/menolak (approval level 2)
6. Jika disetujui, notifikasi ke **Admin Kepegawaian**
7. Admin cetak surat cuti resmi
8. Saldo cuti pegawai otomatis terpotong

## 📈 Laporan

Aplikasi menyediakan 10 jenis laporan lengkap:

1. **LAP-01:** Rekap Cuti Per Pegawai (filter: tahun, NIP, nama) - Export: Excel & PDF
2. **LAP-02:** Rekap Cuti Per Unit Kerja (filter: tahun, OPD, unit kerja) - Export: PDF
3. **LAP-03:** Rekap Cuti Per Jenis Cuti (filter: tahun, jenis cuti) - Export: PDF
4. **LAP-04:** Rekap Cuti Per OPD (filter: tahun, OPD) - Export: PDF
5. **LAP-05:** Pegawai Sedang Cuti Hari Ini (filter: OPD, unit kerja) - Export: PDF
6. **LAP-06:** Sisa Hak Cuti Seluruh Pegawai (filter: tahun, OPD) - Export: PDF
7. **LAP-07:** Histori Permohonan Cuti (filter: tanggal, status, jenis cuti) - Export: PDF
8. **LAP-08:** Surat Keputusan Cuti (PDF per permohonan yang disetujui) - Export: PDF
9. **LAP-09:** Laporan Data Pegawai (filter: OPD, unit kerja, status) - Export: PDF
10. **LAP-10:** Laporan Pengajuan Cuti (filter: tanggal, status, jenis cuti) - Export: PDF

**Format Export:**
- **Excel (.xlsx)** - Untuk laporan yang memerlukan analisis data lebih lanjut
- **PDF** - Untuk semua laporan dengan format profesional siap cetak (kop surat resmi)

**Fitur Laporan:**
- ✅ Preview PDF profesional (bukan screenshot UI)
- ✅ Format tabel terstruktur dengan kop surat BKD Kota Padang
- ✅ Filter data yang fleksibel
- ✅ Export langsung dari browser
- ✅ Siap cetak untuk keperluan administrasi

## ⚙️ Konfigurasi Quota Cuti Dinamis

Aplikasi mendukung pengaturan quota cuti yang fleksibel berdasarkan:
- Jenis Kepegawaian (PNS, PPPK)
- Jenis Jabatan (Struktural, Fungsional, Pelaksana)
- Tahun

Contoh: Admin dapat mengatur bahwa PNS Struktural Eselon II mendapat 15 hari cuti tahunan, sedangkan PPPK Fungsional mendapat 10 hari.

Pengaturan dilakukan melalui menu **Admin → Pengaturan Quota Cuti**.

## 🧪 Testing

Untuk menguji aplikasi, ikuti skenario berikut:

### Skenario 1: Pengajuan Cuti Tahunan
1. Login sebagai **Pegawai PNS** (NIP: 199206152019032001)
2. Klik menu **Ajukan Cuti**
3. Pilih jenis cuti **Cuti Tahunan**
4. Pilih tanggal mulai dan selesai (contoh: 5 hari kerja)
5. Isi keperluan dan alamat cuti
6. Submit permohonan

### Skenario 2: Approval Atasan
1. Login sebagai **Atasan** (NIP: 198008082005021001)
2. Buka menu **Permohonan Masuk**
3. Lihat permohonan dari pegawai
4. Klik **Detail** dan **Setujui**

### Skenario 3: Approval Pejabat
1. Login sebagai **Pejabat** (NIP: 197505152000031001)
2. Buka menu **Permohonan Masuk**
3. Lihat permohonan yang sudah disetujui atasan
4. Klik **Detail** dan **Setujui**

### Skenario 4: Cetak Surat Cuti
1. Login sebagai **Admin** (NIP: 199002022015032001)
2. Buka menu **Permohonan Disetujui**
3. Klik **Cetak Surat** untuk download PDF surat cuti resmi

## 📝 Validasi Bisnis

Aplikasi menerapkan validasi ketat sesuai aturan:

1. ✅ Pegawai tidak dapat mengajukan cuti jika sisa hak cuti kurang
2. ✅ Cuti melahirkan hanya untuk pegawai perempuan
3. ✅ Tidak bisa ajukan cuti baru jika ada permohonan yang masih menunggu approval
4. ✅ Sabtu, Minggu, dan hari libur tidak dihitung sebagai hari cuti
5. ✅ Cuti sakit > 14 hari wajib upload surat dokter
6. ✅ Cuti tahunan hanya untuk pegawai dengan masa kerja >= 1 tahun
7. ✅ Cuti besar hanya untuk PNS dengan masa kerja >= 6 tahun

## 🔧 Troubleshooting

### Error: "Class 'Spatie\Permission\...' not found"
```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

### Error: Database connection refused
- Pastikan MySQL/MariaDB sudah running
- Cek konfigurasi `.env` (DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)

### Error: Storage link tidak bekerja
```bash
php artisan storage:link
```

Jika masih error, buat symlink manual:
```bash
mklink /D "C:\laragon\www\aplikasi-cuti-pemkot-padang\public\storage" "C:\laragon\www\aplikasi-cuti-pemkot-padang\storage\app\public"
```

## 📞 Support

Untuk pertanyaan dan dukungan teknis, hubungi:
- **Email:** admin@pemkotpadang.go.id
- **Developer:** BKD Kota Padang

## 📄 Lisensi

Aplikasi ini dikembangkan khusus untuk Pemerintah Kota Padang.

© 2025 Badan Kepegawaian Daerah Kota Padang

---

**Catatan Pengembangan:**

Aplikasi ini dibangun berdasarkan Business Requirement Document (BRD) yang telah disusun. Struktur kode mengikuti best practices Laravel dengan pattern:
- MVC (Model-View-Controller)
- Service Layer untuk business logic
- Repository Pattern untuk data access
- Policy untuk authorization
- Request Validation untuk input validation

Dokumentasi lengkap BRD tersedia di folder `References/`.
