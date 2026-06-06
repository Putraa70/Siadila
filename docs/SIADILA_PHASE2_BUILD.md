# SIADILA Phase 2 Build Notes

Phase 2 membangun Master Data fondasi arsip:

1. Unit Kerja
2. Klasifikasi Arsip
3. Jadwal Retensi Arsip

Blueprint tetap menjadi sumber utama. Struktur database, folder, role system, dan flow bisnis dijaga konsisten.

## Output Source Code

### Unit Kerja

- Migration: memakai tabel `units` dari Phase 1 sesuai blueprint.
- Seeder: `UnitSeeder` dengan contoh hierarki Universitas/Fakultas/Bagian.
- Model: `Unit` dengan `parent`, `children`, `childrenRecursive`, `users`, soft delete, activity log.
- Repository: `UnitRepository`.
- Service: `UnitService`.
- Policy: `UnitPolicy`.
- Request Validation: `StoreUnitRequest`, `UpdateUnitRequest`.
- Controller: `UnitKerjaController`.
- Route: `units.*`, `units.restore`.
- Inertia Page: Index, Create, Edit, Show.
- Vue Component: `UnitForm`.
- Feature Test: CRUD, search/index access, soft delete, restore.

### Jadwal Retensi Arsip

- Migration: `jadwal_retensis`.
- Seeder: `JadwalRetensiSeeder`.
- Model: `JadwalRetensi` dengan relasi `klasifikasiArsips`.
- Repository: `JadwalRetensiRepository`.
- Service: `JadwalRetensiService`.
- Policy: `JadwalRetensiPolicy`.
- Request Validation: `StoreJadwalRetensiRequest`, `UpdateJadwalRetensiRequest`.
- Controller: `JadwalRetensiController`.
- Route: `jadwal-retensis.*`, `jadwal-retensis.restore`.
- Inertia Page: Index, Create, Edit, Show.
- Vue Component: `JadwalRetensiForm`.
- Feature Test: CRUD, soft delete, restore.

### Klasifikasi Arsip

- Migration: `klasifikasi_arsips`.
- Seeder: `KlasifikasiArsipSeeder`.
- Model: `KlasifikasiArsip` dengan `parent`, `children`, `childrenRecursive`, `jadwalRetensi`.
- Repository: `KlasifikasiArsipRepository`.
- Service: `KlasifikasiArsipService`.
- Policy: `KlasifikasiArsipPolicy`.
- Request Validation: `StoreKlasifikasiArsipRequest`, `UpdateKlasifikasiArsipRequest`.
- Controller: `KlasifikasiArsipController`.
- Route: `klasifikasi-arsips.*`, `klasifikasi-arsips.restore`.
- Inertia Page: Index, Create, Edit, Show.
- Vue Component: `KlasifikasiArsipForm`.
- Feature Test: CRUD, JRA relation, search/index access, soft delete, restore.

## Permission Baru

- `unit.view`
- `unit.create`
- `unit.update`
- `unit.delete`
- `klasifikasi.view`
- `klasifikasi.create`
- `klasifikasi.update`
- `klasifikasi.delete`
- `jra.view`
- `jra.create`
- `jra.update`
- `jra.delete`

## Command Verifikasi

```bash
php artisan migrate --seed
php artisan test
npm run build
php artisan route:list --except-vendor
```

## Hasil Verifikasi

- `php artisan migrate --seed`: passed.
- `php artisan test`: 31 passed, 114 assertions.
- `npm run build`: passed.
- `php artisan route:list --except-vendor`: 49 routes.
