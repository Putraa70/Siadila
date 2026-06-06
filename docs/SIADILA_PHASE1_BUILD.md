# SIADILA Phase 1 Build Notes

Phase 1 membangun fondasi Laravel 12 + Inertia Vue untuk autentikasi, role permission, audit log, dashboard sementara, layout enterprise, dan User Management.

## Stack

- Laravel 12
- PHP target production: 8.3
- PHP lokal saat build: 8.2.30
- MySQL 8
- Redis via Predis
- Inertia JS
- Vue 3
- Tailwind CSS
- Spatie Laravel Permission
- Spatie Laravel Activity Log
- Laravel Debugbar development only

## Command Instalasi

```bash
composer create-project laravel/laravel siadila_app ^12.0
composer require laravel/breeze --dev
composer require spatie/laravel-permission spatie/laravel-activitylog predis/predis
composer require barryvdh/laravel-debugbar --dev
php artisan breeze:install vue
npm install
npm install @lucide/vue
php artisan vendor:publish --provider="Spatie\\Permission\\PermissionServiceProvider"
php artisan vendor:publish --provider="Spatie\\Activitylog\\ActivitylogServiceProvider" --tag="activitylog-migrations"
php artisan vendor:publish --provider="Spatie\\Activitylog\\ActivitylogServiceProvider" --tag="activitylog-config"
php artisan migrate:fresh --seed
npm run build
php artisan test
```

## Konfigurasi

- `.env` memakai `DB_CONNECTION=mysql` dan database `siadila`.
- `.env` memakai `CACHE_STORE=redis`, `QUEUE_CONNECTION=redis`, dan `REDIS_CLIENT=predis`.
- Activity Log diarahkan ke tabel `audit_logs` melalui `ACTIVITY_LOGGER_TABLE_NAME=audit_logs`.
- PHPUnit memakai database MySQL `siadila_testing`.
- Public registration dinonaktifkan. User baru dibuat melalui modul User Management.

## Kredensial Awal

- Email: `admin@siadila.test`
- Password: `password`
- Role: `Super Admin`

## Struktur Folder Phase 1

```text
app/
  Modules/
    Dashboard/
      Controllers/
      Services/
      Repositories/
      DTOs/
    UserManagement/
      Controllers/
      DTOs/
      Repositories/
      Requests/
      Services/
    Master/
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
    Search/
    Laporan/
    Settings/
  Models/
  Policies/
  Support/
resources/
  js/
    Components/
      Enterprise/
    Layouts/
    Pages/
      UserManagement/
```

## Output Source Code

- Migration: users + units, Spatie permission tables, audit logs.
- Seeder: `UnitSeeder`, `RolePermissionSeeder`, `DatabaseSeeder`.
- Model: `User`, `Unit`.
- Repository: `DashboardRepository`, `UserRepository`.
- Service: `DashboardService`, `UserService`.
- Policy: `UserPolicy`.
- Request Validation: `StoreUserRequest`, `UpdateUserRequest`.
- Controller: `DashboardController`, `UserController`.
- Route: dashboard, profile, auth, users resource, reset password.
- Vue Page: dashboard, user index, user create, user edit.
- Layout: enterprise sidebar, topbar, notification area, breadcrumb, user dropdown.
- Feature Test: `UserManagementTest` plus adjusted auth/profile tests.

## Verifikasi

- `npm run build`: passed.
- `php artisan test`: 28 passed, 78 assertions.
- `php artisan migrate:fresh --seed`: passed.
