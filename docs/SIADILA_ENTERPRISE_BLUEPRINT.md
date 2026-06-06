# SIADILA Enterprise Blueprint V1.0

SIADILA, Sistem Informasi Arsip Digital Terintegrasi, dirancang sebagai platform pengelolaan arsip digital enterprise untuk fakultas, universitas, instansi pemerintah, rumah sakit, BUMN, dan organisasi multi-unit berskala besar.

Dokumen ini adalah tahap desain awal. Implementasi kode dilakukan bertahap setelah desain disepakati.

## 1. Analisis Sistem Lengkap

### Tujuan Utama

- Mengelola arsip dinamis, statis, vital, retensi, disposisi, peminjaman, pemusnahan, audit, monitoring, OCR, full-text search, dan versioning dokumen.
- Mendukung 1.000.000+ arsip, multi unit kerja, multi role, multi tahun data, dan akses bersamaan tinggi.
- Menjaga integritas arsip melalui audit log, soft delete, versioning, policy authorization, dan pembatasan akses file.

### Prinsip Arsitektur

- Layering wajib: Controller -> Service -> Repository -> Model.
- Controller hanya menangani request, authorization, DTO, dan response.
- Service menangani business flow, transaction, event, job, dan notification.
- Repository menangani query database dan persistence.
- Model menangani relasi, casting, scope ringan, observer, dan policy target.
- Setiap workflow kritis memakai database transaction, event, listener, audit log, dan notification.

### Komponen Utama

- Laravel 12, PHP 8.3, Vue 3, Inertia, Tailwind CSS.
- MySQL 8 untuk data transaksional.
- Redis untuk cache, queue, rate limiting, dan session jika dibutuhkan.
- OpenSearch untuk pencarian metadata dan isi dokumen.
- Tesseract OCR melalui queue job untuk dokumen scan.
- Storage lokal dengan abstraction layer agar siap migrasi ke MinIO atau S3.

## 2. Use Case Diagram

```mermaid
flowchart LR
    SA[Super Admin]
    AR[Arsiparis]
    AU[Admin Unit]
    PI[Pimpinan]
    US[User]

    UC1((Kelola User, Role, Permission))
    UC2((Kelola Unit Kerja))
    UC3((Kelola Klasifikasi Arsip))
    UC4((Kelola JRA))
    UC5((Kelola Arsip Dinamis))
    UC6((Kelola Arsip Statis))
    UC7((Kelola Arsip Vital))
    UC8((Disposisi Digital))
    UC9((Peminjaman Arsip))
    UC10((Pemusnahan Arsip))
    UC11((Full Text Search))
    UC12((Monitoring & Dashboard))
    UC13((Audit Log))
    UC14((Approval))
    UC15((Download Dokumen))

    SA --> UC1
    SA --> UC2
    SA --> UC3
    SA --> UC4
    SA --> UC12
    SA --> UC13

    AR --> UC4
    AR --> UC5
    AR --> UC6
    AR --> UC7
    AR --> UC9
    AR --> UC10
    AR --> UC11

    AU --> UC5
    AU --> UC8
    AU --> UC9
    AU --> UC11

    PI --> UC8
    PI --> UC12
    PI --> UC14

    US --> UC11
    US --> UC15
```

## 3. Activity Diagram

### Upload Arsip dan Index Search

```mermaid
flowchart TD
    A[User upload dokumen] --> B[Validasi Form Request]
    B --> C{Authorized?}
    C -- Tidak --> D[Return 403]
    C -- Ya --> E[Create Arsip dalam transaction]
    E --> F[Simpan file via Storage Service]
    F --> G[Create arsip_files dan arsip_versions v1]
    G --> H[Dispatch OCR Job bila scan/PDF image]
    H --> I[Dispatch IndexOpenSearch Job]
    I --> J[Catat audit log]
    J --> K[Tampilkan detail arsip]
```

### Retensi dan Pemusnahan

```mermaid
flowchart TD
    A[Scheduler cek retensi] --> B[Hitung usia arsip berdasarkan JRA]
    B --> C{Retensi habis?}
    C -- Tidak --> D[Skip]
    C -- Ya --> E[Buat kandidat pemusnahan]
    E --> F[Notifikasi Arsiparis]
    F --> G[Verifikasi Arsiparis]
    G --> H{Layak musnah?}
    H -- Tidak --> I[Tandai ditunda/dipindahkan]
    H -- Ya --> J[Minta approval Pimpinan]
    J --> K{Disetujui?}
    K -- Tidak --> L[Catat penolakan]
    K -- Ya --> M[Generate berita acara]
    M --> N[Eksekusi pemusnahan terbatas]
    N --> O[Audit log permanen]
```

## 4. Sequence Diagram

### Disposisi Digital

```mermaid
sequenceDiagram
    participant AU as Admin Unit
    participant C as DisposisiController
    participant S as DisposisiService
    participant R as DisposisiRepository
    participant DB as MySQL
    participant N as Notification

    AU->>C: Submit disposisi
    C->>C: Validate FormRequest + Policy
    C->>S: create(dto)
    S->>DB: beginTransaction()
    S->>R: store disposisi
    R->>DB: insert disposisis
    S->>R: store log pending
    R->>DB: insert disposisi_logs
    S->>DB: commit()
    S->>N: notify pimpinan/unit tujuan
    C-->>AU: redirect detail disposisi
```

### Peminjaman Arsip

```mermaid
sequenceDiagram
    participant U as User
    participant C as PeminjamanController
    participant S as PeminjamanService
    participant R as PeminjamanRepository
    participant P as Pimpinan/Arsiparis
    participant DB as MySQL

    U->>C: Ajukan peminjaman
    C->>S: requestLoan(dto)
    S->>DB: transaction
    S->>R: create status requested
    S->>R: create peminjaman_log
    C-->>U: status menunggu persetujuan
    P->>C: Approve
    C->>S: approve(id)
    S->>R: update status approved/dipinjam
    S->>R: create log approval
```

## 5. ERD Lengkap

```mermaid
erDiagram
    users ||--o{ audit_logs : performs
    users ||--o{ login_logs : has
    users ||--o{ download_logs : downloads
    users ||--o{ search_logs : searches
    users }o--|| units : belongs_to

    roles ||--o{ model_has_roles : maps
    permissions ||--o{ model_has_permissions : maps
    roles ||--o{ role_has_permissions : grants

    units ||--o{ arsips : owns
    klasifikasi_arsips ||--o{ arsips : classifies
    jadwal_retensis ||--o{ klasifikasi_arsips : applies_to

    arsips ||--o{ arsip_files : has
    arsips ||--o{ arsip_versions : versions
    arsips ||--o{ disposisis : disposed
    arsips ||--o{ peminjamans : loaned
    arsips ||--o{ pemusnahans : destroyed
    arsips ||--o{ retensis : retention_records

    disposisis ||--o{ disposisi_logs : tracks
    peminjamans ||--o{ peminjaman_logs : tracks
```

## 6. Struktur Database Lengkap

### users

- id, unit_id, name, email, password, status, last_login_at, email_verified_at, remember_token, created_at, updated_at, deleted_at.

### units

- id, parent_id, kode, nama, tipe, alamat, status, created_at, updated_at, deleted_at.

### klasifikasi_arsips

- id, parent_id, jadwal_retensi_id, kode, nama, deskripsi, status, created_at, updated_at, deleted_at.

### jadwal_retensis

- id, kode, nama, retensi_aktif_tahun, retensi_inaktif_tahun, nasib_akhir, dasar_hukum, keterangan, status, created_at, updated_at, deleted_at.

### arsips

- id, uuid, unit_id, klasifikasi_arsip_id, created_by, nomor_arsip, nomor_surat, judul, perihal, deskripsi, tipe_arsip, kategori_arsip, status_arsip, tanggal_surat, tanggal_terima, pengirim, penerima, tingkat_akses, retensi_due_at, indexed_at, ocr_status, created_at, updated_at, deleted_at.

### arsip_files

- id, arsip_id, uploaded_by, disk, path, original_name, mime_type, extension, size, checksum_sha256, is_primary, encrypted, created_at, updated_at, deleted_at.

### arsip_versions

- id, arsip_id, arsip_file_id, version_number, change_note, metadata_snapshot_json, created_by, created_at.

### disposisis

- id, arsip_id, from_user_id, to_user_id, from_unit_id, to_unit_id, status, prioritas, instruksi, catatan, due_at, completed_at, created_at, updated_at, deleted_at.

### disposisi_logs

- id, disposisi_id, actor_id, from_status, to_status, catatan, metadata_json, created_at.

### retensis

- id, arsip_id, jadwal_retensi_id, tanggal_mulai, tanggal_aktif_berakhir, tanggal_inaktif_berakhir, rekomendasi, status, evaluated_at, created_at, updated_at.

### peminjamans

- id, arsip_id, requested_by, approved_by, status, tujuan, tanggal_pinjam, tanggal_jatuh_tempo, tanggal_kembali, catatan, created_at, updated_at, deleted_at.

### peminjaman_logs

- id, peminjaman_id, actor_id, from_status, to_status, catatan, created_at.

### pemusnahans

- id, arsip_id, requested_by, verified_by, approved_by, status, alasan, nomor_berita_acara, berita_acara_path, verified_at, approved_at, destroyed_at, created_at, updated_at, deleted_at.

### audit_logs

- id, user_id, auditable_type, auditable_id, action, ip_address, user_agent, old_values_json, new_values_json, metadata_json, created_at.

### login_logs, download_logs, search_logs

- id, user_id, related_id nullable, keyword/path/action, ip_address, user_agent, metadata_json, created_at.

## 7. Struktur Folder Laravel

```text
app/
  Modules/
    Dashboard/
      Controllers/
      Services/
      Repositories/
      DTOs/
    Master/
    UserManagement/
    UnitKerja/
    KlasifikasiArsip/
    JadwalRetensi/
    ArsipDinamis/
    ArsipStatis/
    ArsipVital/
    Disposisi/
    Peminjaman/
    Pemusnahan/
    Monitoring/
    Laporan/
    Search/
    Settings/
  Models/
  Policies/
  Observers/
  Events/
  Listeners/
  Jobs/
  Notifications/
  Support/
    Audit/
    Storage/
    Search/
    OCR/
resources/
  js/
    Pages/
    Components/
    Layouts/
    Composables/
routes/
  web.php
  auth.php
  modules.php
database/
  migrations/
  seeders/
```

## 8. Sitemap Sistem

- Dashboard
- Arsip Dinamis
- Arsip Statis
- Arsip Vital
- Disposisi
- Peminjaman
- Pemusnahan
- Jadwal Retensi Arsip
- Search Center
- Monitoring
- Laporan
- Master Data
- User Management
- Settings
- Audit Trail

## 9. Wireframe UI

### Layout Global

```text
+---------------------------------------------------------------+
| Topbar: Search, Notification, Profile                         |
+----------+----------------------------------------------------+
| Sidebar  | Page Header: Title, Breadcrumb, Primary Action      |
|          +----------------------------------------------------+
| Menu     | KPI Summary / Filters / Content                    |
|          |                                                    |
|          | Table/List/Detail/Workflow Timeline                 |
+----------+----------------------------------------------------+
```

### Dashboard

```text
[Total Arsip] [Dinamis] [Statis] [Vital] [Retensi Habis]

[Statistik per Unit]        [Aktivitas Terbaru]
[Grafik Kategori Arsip]     [Peminjaman Aktif]
```

### Arsip List

```text
[Search input] [Unit] [Klasifikasi] [Status] [Tahun] [Export]

| Nomor | Judul | Unit | Klasifikasi | Tanggal | Status | Aksi |
```

### Detail Arsip

```text
Header: Judul, Status, Nomor Arsip
Tabs: Metadata | File | Versi | Disposisi | Peminjaman | Audit
Right Panel: Retensi, Akses, Aktivitas terbaru
```

## 10. Hak Akses Detail

| Modul | Super Admin | Arsiparis | Admin Unit | Pimpinan | User |
| --- | --- | --- | --- | --- | --- |
| User Management | Full | No | No | View limited | No |
| Master Data | Full | Manage arsip master | View | View | No |
| Arsip Dinamis | Full | Full | Unit scoped | View/approve | View scoped |
| Arsip Statis | Full | Full | View scoped | View | View scoped |
| Arsip Vital | Full | Manage restricted | View restricted | View restricted | No/default denied |
| Disposisi | Full | View/manage | Create/manage unit | Approve/forward | View assigned |
| Peminjaman | Full | Approve/manage | Request unit | Approve | Request |
| Pemusnahan | Full | Verify/manage | View unit | Approve | No |
| Monitoring | Full | View | View unit | View | No |
| Audit Log | Full | View relevant | No | View summary | No |

## 11. Flow Bisnis Tiap Modul

### Arsip Dinamis

Input metadata -> upload file -> validasi akses -> simpan arsip -> buat versi v1 -> OCR/index -> disposisi bila perlu -> audit log.

### Arsip Statis

Identifikasi arsip permanen -> verifikasi arsiparis -> pemindahan ke repository statis -> pembatasan perubahan -> monitoring akses.

### Arsip Vital

Registrasi dokumen vital -> klasifikasi akses terbatas -> backup otomatis -> monitoring download/view -> recovery bila file rusak.

### Disposisi

Admin Unit membuat disposisi -> Pimpinan memproses -> Unit tujuan menerima -> log setiap perubahan status -> selesai atau ditolak.

### Peminjaman

User mengajukan -> Arsiparis/Pimpinan menyetujui -> status dipinjam -> reminder jatuh tempo -> pengembalian -> log riwayat.

### Pemusnahan

Retensi habis -> kandidat pemusnahan -> verifikasi arsiparis -> approval pimpinan -> berita acara -> eksekusi -> audit permanen.

### Search dan OCR

File masuk -> OCR async -> hasil ekstraksi disimpan -> dokumen diindex ke OpenSearch -> pencarian relevansi -> catat search log.

## 12. Roadmap Development

### Fase 1: Foundation

- Auth, role permission, unit kerja, layout enterprise, audit base, module structure.

### Fase 2: Master Data

- Klasifikasi arsip, JRA, status, kategori, jenis arsip, seed data awal.

### Fase 3: Arsip Core

- Arsip dinamis, upload file, storage service, versioning, policy, audit.

### Fase 4: Workflow

- Disposisi, peminjaman, retensi, pemusnahan.

### Fase 5: Search dan OCR

- Queue OCR, OpenSearch index, search center, search logs.

### Fase 6: Monitoring dan Hardening

- Dashboard, laporan, performance tuning, backup, rate limit, security review.

## 13. Daftar Migration

- create_units_table
- create_roles_table
- create_permissions_table
- create_model_has_roles_table
- create_model_has_permissions_table
- create_role_has_permissions_table
- create_klasifikasi_arsips_table
- create_jadwal_retensis_table
- create_arsips_table
- create_arsip_files_table
- create_arsip_versions_table
- create_disposisis_table
- create_disposisi_logs_table
- create_retensis_table
- create_peminjamans_table
- create_peminjaman_logs_table
- create_pemusnahans_table
- create_audit_logs_table
- create_login_logs_table
- create_download_logs_table
- create_search_logs_table

## 14. Daftar Model

- User
- Role
- Permission
- Unit
- KlasifikasiArsip
- JadwalRetensi
- Arsip
- ArsipFile
- ArsipVersion
- Disposisi
- DisposisiLog
- Retensi
- Peminjaman
- PeminjamanLog
- Pemusnahan
- AuditLog
- LoginLog
- DownloadLog
- SearchLog

## 15. Daftar Controller

- DashboardController
- UnitKerjaController
- KlasifikasiArsipController
- JadwalRetensiController
- ArsipDinamisController
- ArsipStatisController
- ArsipVitalController
- DisposisiController
- PeminjamanController
- PemusnahanController
- SearchController
- MonitoringController
- LaporanController
- UserController
- RolePermissionController
- AuditLogController

## 16. Daftar Service

- DashboardService
- UnitKerjaService
- KlasifikasiArsipService
- JadwalRetensiService
- ArsipService
- ArsipFileService
- ArsipVersionService
- DisposisiService
- PeminjamanService
- PemusnahanService
- RetensiService
- SearchService
- OCRService
- AuditService
- StorageService
- NotificationService
- ReportService

## 17. Daftar Repository

- UnitRepository
- KlasifikasiArsipRepository
- JadwalRetensiRepository
- ArsipRepository
- ArsipFileRepository
- ArsipVersionRepository
- DisposisiRepository
- DisposisiLogRepository
- PeminjamanRepository
- PeminjamanLogRepository
- PemusnahanRepository
- RetensiRepository
- SearchLogRepository
- AuditLogRepository
- UserRepository
- RolePermissionRepository

## 18. Daftar Policy

- UnitPolicy
- KlasifikasiArsipPolicy
- JadwalRetensiPolicy
- ArsipPolicy
- ArsipDinamisPolicy
- ArsipStatisPolicy
- ArsipVitalPolicy
- DisposisiPolicy
- PeminjamanPolicy
- PemusnahanPolicy
- MonitoringPolicy
- AuditLogPolicy
- UserPolicy
- RolePermissionPolicy

## 19. Daftar Middleware

- EnsureUserIsActive
- EnsureUnitScope
- EnsureFileAccessAllowed
- RecordLoginActivity
- RecordRequestAudit
- RateLimitSearch
- RateLimitDownload
- PreventVitalArchiveDeletion
- VerifyInternalApiToken

## 20. Daftar API Internal

Internal API digunakan untuk komunikasi modul internal, queue callback, dan integrasi service.

- GET /internal/arsips/{arsip}/metadata
- POST /internal/arsips/{arsip}/index
- POST /internal/arsips/{arsip}/ocr
- POST /internal/retensi/evaluate
- POST /internal/notifications/send
- POST /internal/audit/log
- GET /internal/units/{unit}/scope
- GET /internal/search/suggest
- POST /internal/files/{file}/verify-checksum

## Catatan Implementasi Tahap Berikutnya

Urutan implementasi yang disarankan:

1. Scaffold Laravel 12 + Vue 3 + Inertia + Tailwind.
2. Install dan konfigurasi role permission.
3. Buat foundation module structure.
4. Implement master data dan policy.
5. Implement arsip core dengan storage, versioning, dan audit.
6. Implement workflow enterprise.
7. Integrasi OCR, queue, Redis, dan OpenSearch.
8. Hardening security, monitoring, backup, dan load test.
