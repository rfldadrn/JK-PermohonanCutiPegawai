# Sistem Cuti Pemkot Padang - Design Documentation

## Database Relationships

### Core Entities

#### 1. **Pegawai** (User/Employee)
- **Self-referencing relationships:**
  - `atasan_id` → Many-to-One (Pegawai)
  - `pejabat_berwenang_id` → Many-to-One (Pegawai)

- **Foreign Key relationships:**
  - `unit_kerja_id` → Many-to-One (UnitKerja)

- **Has Many relationships:**
  - `permohonanCuti()` → One-to-Many (PermohonanCuti)
  - `riwayatCuti()` → One-to-Many (RiwayatCuti)
  - `notifikasi()` → One-to-Many (Notifikasi)

- **Polymorphic relationships (via Spatie):**
  - `roles()` → Many-to-Many (Role)

---

#### 2. **Opd** (Organization)
- `unitKerja()` → One-to-Many (UnitKerja)

---

#### 3. **UnitKerja** (Work Unit)
- `opd_id` → Many-to-One (Opd)
- `pegawai()` → One-to-Many (Pegawai)

---

#### 4. **JenisCuti** (Leave Type)
- `permohonanCuti()` → One-to-Many (PermohonanCuti)
- `riwayatCuti()` → One-to-Many (RiwayatCuti)
- `quotaSettings()` → One-to-Many (CutiQuotaSetting)

---

#### 5. **CutiQuotaSetting** (Quota Configuration)
- `jenis_cuti_id` → Many-to-One (JenisCuti)

---

#### 6. **PermohonanCuti** (Leave Request)
- **Belongs To:**
  - `pegawai_id` → Many-to-One (Pegawai as pemohon)
  - `jenis_cuti_id` → Many-to-One (JenisCuti)
  - `atasan_id` → Many-to-One (Pegawai as approver)
  - `pejabat_id` → Many-to-One (Pegawai as final approver)
  - `admin_id` → Many-to-One (Pegawai as processor)

- **Has Many:**
  - `notifikasi()` → One-to-Many (Notifikasi)

---

#### 7. **RiwayatCuti** (Leave Balance History)
- **Composite Key:** (pegawai_id, jenis_cuti_id, tahun)
- `pegawai_id` → Many-to-One (Pegawai)
- `jenis_cuti_id` → Many-to-One (JenisCuti)

---

#### 8. **HariLibur** (Holiday Calendar)
- No direct foreign keys (standalone lookup table)

---

#### 9. **Notifikasi** (Notification)
- `pegawai_id` → Many-to-One (Pegawai)
- `permohonan_cuti_id` → Many-to-One (PermohonanCuti)

---

## Entity Relationship Summary

```
Opd (1) ──────< (Many) UnitKerja (1) ──────< (Many) Pegawai
                                                    │
                                                    ├──< (Many) PermohonanCuti
                                                    ├──< (Many) RiwayatCuti
                                                    └──< (Many) Notifikasi

JenisCuti (1) ──────< (Many) PermohonanCuti
           └─────────< (Many) RiwayatCuti
           └─────────< (Many) CutiQuotaSetting

PermohonanCuti (1) ──────< (Many) Notifikasi

Pegawai (Self-referencing):
  - atasan_id → Pegawai
  - pejabat_berwenang_id → Pegawai
```

---

## Role-Based Use Cases

### 1. **Super Admin**
- ✓ Full system access
- ✓ Manage all master data
- ✓ View all reports
- ✓ Manage user roles

**Use Cases:**
- UC-SA-01: CRUD Pegawai (assign roles, atasan, pejabat)
- UC-SA-02: CRUD OPD & Unit Kerja
- UC-SA-03: CRUD Jenis Cuti & Quota
- UC-SA-04: CRUD Hari Libur
- UC-SA-05: View all reports (LAP-01 to LAP-08)
- UC-SA-06: Export data (Excel/PDF)

---

### 2. **Admin**
- ✓ Manage master data (except user roles)
- ✓ View reports
- ✓ Receive notifications when leave approved

**Use Cases:**
- UC-AD-01: CRUD OPD & Unit Kerja
- UC-AD-02: CRUD Jenis Cuti & Quota
- UC-AD-03: CRUD Hari Libur
- UC-AD-04: View all reports
- UC-AD-05: Export reports
- UC-AD-06: View all leave requests

---

### 3. **Pegawai** (Employee)
- ✓ Submit leave request
- ✓ View own leave history
- ✓ Cancel pending request
- ✓ Check leave balance

**Use Cases:**
- UC-PG-01: Ajukan Permohonan Cuti
- UC-PG-02: View Permohonan Cuti Sendiri
- UC-PG-03: View Detail Permohonan
- UC-PG-04: Cancel Permohonan (status: MENUNGGU)
- UC-PG-05: View Sisa Cuti
- UC-PG-06: View Timeline Approval
- UC-PG-07: Upload Dokumen Pendukung
- UC-PG-08: Receive Notifications

---

### 4. **Atasan** (Direct Supervisor)
- ✓ View subordinate leave requests
- ✓ Approve/reject level 1
- ✓ Also has Pegawai permissions

**Use Cases:**
- UC-AT-01: View Permohonan dari Bawahan
- UC-AT-02: Approve Permohonan (Level 1)
- UC-AT-03: Reject Permohonan dengan Alasan
- UC-AT-04: View Detail Permohonan
- UC-AT-05: Receive Notification (new request)
- UC-AT-06: View Approval History
- **+ Inherits all UC-PG-** (can submit own leave)

---

### 5. **Pejabat** (Authorized Official)
- ✓ View requests approved by Atasan
- ✓ Final approval level 2
- ✓ Also has Pegawai permissions

**Use Cases:**
- UC-PJ-01: View Permohonan Menunggu Pejabat
- UC-PJ-02: Final Approve (Level 2)
- UC-PJ-03: Reject Permohonan dengan Alasan
- UC-PJ-04: View Detail Permohonan
- UC-PJ-05: Receive Notification (atasan approved)
- UC-PJ-06: View Approval History
- **+ Inherits all UC-PG-** (can submit own leave)

---

## Approval Workflow

```
[Pegawai] 
   │ (ajukan)
   ▼
[MENUNGGU_ATASAN] ─────► [Atasan]
   │                        │
   │                        ├─(approve)──► [MENUNGGU_PEJABAT] ─────► [Pejabat]
   │                        │                                            │
   │                        └─(reject)──► [DITOLAK]                      ├─(approve)──► [DISETUJUI]
   │                                                                      │
   └─(cancel)──► [DIBATALKAN]                                            └─(reject)──► [DITOLAK]
```

**States:**
1. `DRAFT` - Not used currently
2. `MENUNGGU_ATASAN` - Initial state after submission
3. `MENUNGGU_PEJABAT` - After Atasan approval
4. `DISETUJUI` - Final approved state (quota deducted)
5. `DITOLAK` - Rejected by Atasan or Pejabat
6. `DIBATALKAN` - Cancelled by Pegawai

---

## Business Rules

### Leave Request Validation
1. **Quota Check**: `sisa_cuti >= jumlah_hari`
2. **Max Days**: Each JenisCuti has `max_hari` limit
3. **Work Days Calculation**: Exclude weekends (Sat, Sun) and HariLibur
4. **Single Holiday**: Cannot submit 1-day leave on holiday
5. **No Pending**: Only one pending request at a time
6. **Eligibility**: JenisCuti must match `jenis_kepegawaian` (PNS/PPPK)

### Special Requirements
- **Cuti Melahirkan**: Female only (`jenis_kelamin = 'P'`)
- **Cuti Besar**: Minimum 6 years service (`mk_tahun >= 6`)
- **Cuti Tahunan**: Minimum 1 year service (`mk_tahun >= 1`)

---

## Key Services

### CutiService
- `hitungHariKerja()` - Calculate work days
- `isHariLibur()` - Check if date is holiday
- `validasiHakCuti()` - Validate quota
- `validasiSyaratKhusus()` - Validate special requirements
- `ajukanCuti()` - Submit leave request
- `setujuiPermohonan()` - Approve request (L1 or L2)
- `tolakPermohonan()` - Reject request
- `prosesPersetujuan()` - Deduct quota on final approval
- `kembalikanSaldo()` - Refund quota if cancelled

### NotifikasiService
- `notifikasiPengajuanBaru()` - Notify Atasan
- `notifikasiPersetujuanAtasan()` - Notify Pejabat
- `notifikasiPersetujuanPejabat()` - Notify Pegawai & Admin
- `notifikasiPenolakan()` - Notify Pegawai
- `notifikasiPembatalan()` - Notify Atasan/Pejabat

### LaporanService
- LAP-01: Rekap Per Jenis Cuti
- LAP-02: Rekap Per Pegawai
- LAP-03: Rekap Per OPD
- LAP-04: Rekap Per Unit Kerja
- LAP-05: Permohonan Pending
- LAP-06: Permohonan Approved
- LAP-07: Permohonan Rejected
- LAP-08: Quota Usage Report

---

## Technology Stack

- **Backend**: Laravel 12.x
- **Authentication**: Laravel Breeze 2.x
- **Authorization**: Spatie Laravel Permission 6.x
- **Frontend**: Blade + Tailwind CSS 3.x + Alpine.js
- **Database**: MySQL 8.x
- **Date Library**: Carbon
- **Export**: Maatwebsite Excel 3.x, DomPDF 3.x
- **Server**: Laragon (Windows)

---

## Notes for UML/Class Diagram

### Main Entities (Classes)
- Pegawai (User)
- PermohonanCuti (LeaveRequest)
- JenisCuti (LeaveType)
- RiwayatCuti (LeaveBalance)
- Opd (Organization)
- UnitKerja (WorkUnit)
- HariLibur (Holiday)
- Notifikasi (Notification)
- CutiQuotaSetting (QuotaConfig)

### Service Layer (Business Logic)
- CutiService
- NotifikasiService
- LaporanService

### Controllers (Presentation)
- AuthController
- DashboardController
- CutiController
- ApprovalController
- AdminController
- PegawaiController
- NotifikasiController
- LaporanController

### Policies (Authorization)
- PermohonanCutiPolicy
- PegawaiPolicy
- LaporanPolicy
