# SIADILA Phase 3 Build

Phase 3 membangun modul Arsip Dinamis sesuai SIADILA Enterprise Blueprint tanpa mengubah ERD, struktur database, struktur folder, role system, dan flow bisnis.

## Scope

- Arsip Dinamis CRUD.
- Metadata arsip lengkap sesuai tabel `arsips`.
- Upload file dokumen sesuai tabel `arsip_files`.
- Versioning file sesuai tabel `arsip_versions`.
- Nomor arsip otomatis dengan format `ARSIP/{KODE_UNIT}/{YYYY}/{MM}/{SEQUENCE}`.
- Retensi otomatis dari relasi Klasifikasi Arsip ke Jadwal Retensi Arsip.
- Audit log untuk create, update, delete, restore, upload, download, dan delete file.
- Dashboard metrics arsip.
- Sidebar enterprise untuk Arsip Dinamis.
- Feature test Phase 3.

## Files

- Migration:
  - `database/migrations/2026_06_05_030000_create_arsips_table.php`
  - `database/migrations/2026_06_05_030100_create_arsip_files_table.php`
  - `database/migrations/2026_06_05_030200_create_arsip_versions_table.php`
- Model:
  - `app/Models/Arsip.php`
  - `app/Models/ArsipFile.php`
  - `app/Models/ArsipVersion.php`
- Module:
  - `app/Modules/ArsipDinamis/Controllers/ArsipDinamisController.php`
  - `app/Modules/ArsipDinamis/DTOs/ArsipData.php`
  - `app/Modules/ArsipDinamis/Repositories/ArsipRepository.php`
  - `app/Modules/ArsipDinamis/Repositories/ArsipFileRepository.php`
  - `app/Modules/ArsipDinamis/Requests/StoreArsipRequest.php`
  - `app/Modules/ArsipDinamis/Requests/UpdateArsipRequest.php`
  - `app/Modules/ArsipDinamis/Requests/UploadArsipFileRequest.php`
  - `app/Modules/ArsipDinamis/Services/ArsipService.php`
  - `app/Modules/ArsipDinamis/Services/ArsipFileService.php`
- Policy:
  - `app/Policies/ArsipPolicy.php`
- Seeder:
  - `database/seeders/ArsipDinamisSeeder.php`
  - Permission arsip ditambahkan ke `database/seeders/RolePermissionSeeder.php`
- UI:
  - `resources/js/Components/Enterprise/ArsipForm.vue`
  - `resources/js/Pages/ArsipDinamis/Index.vue`
  - `resources/js/Pages/ArsipDinamis/Create.vue`
  - `resources/js/Pages/ArsipDinamis/Edit.vue`
  - `resources/js/Pages/ArsipDinamis/Show.vue`
- Test:
  - `tests/Feature/ArsipDinamisPhase3Test.php`

## Permissions

- `arsip.view`
- `arsip.create`
- `arsip.update`
- `arsip.delete`
- `arsip.restore`
- `arsip.download`

## Verification

Commands executed:

```bash
php artisan test
npm.cmd run build
php artisan migrate --seed
```

Result:

- Laravel test suite passed: 35 tests, 133 assertions.
- Frontend production build passed.
- Application database migration and seeding completed.
