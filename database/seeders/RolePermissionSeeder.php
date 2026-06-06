<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * @var array<int, string>
     */
    private array $permissions = [
        'dashboard.view',
        'users.view',
        'users.create',
        'users.update',
        'users.delete',
        'users.reset-password',
        'users.assign-role',
        'roles.view',
        'roles.manage',
        'audit.view',
        'analytics.view',
        'report.view',
        'report.export',
        'report.schedule',
        'unit.view',
        'unit.create',
        'unit.update',
        'unit.delete',
        'klasifikasi.view',
        'klasifikasi.create',
        'klasifikasi.update',
        'klasifikasi.delete',
        'jra.view',
        'jra.create',
        'jra.update',
        'jra.delete',
        'arsip.view',
        'arsip.create',
        'arsip.update',
        'arsip.delete',
        'arsip.restore',
        'arsip.download',
        'search.view',
        'search.reindex',
        'ocr.view',
        'ocr.reprocess',
        'disposisi.view',
        'disposisi.create',
        'disposisi.update',
        'disposisi.approve',
        'disposisi.reject',
        'disposisi.complete',
        'retensi.view',
        'retensi.evaluate',
        'retensi.transfer',
        'arsipstatis.view',
        'arsipstatis.download',
        'peminjaman.view',
        'peminjaman.create',
        'peminjaman.approve',
        'peminjaman.return',
        'pemusnahan.view',
        'pemusnahan.create',
        'pemusnahan.verify',
        'pemusnahan.approve',
        'pemusnahan.destroy',
        'arsipvital.view',
        'arsipvital.download',
        'arsipvital.request',
        'arsipvital.approve',
        'arsipvital.recover',
        'backup.view',
        'backup.restore',
    ];

    /**
     * @var array<string, array<int, string>>
     */
    private array $rolePermissions = [
        'Super Admin' => ['*'],
        'Arsiparis' => [
            'dashboard.view',
            'report.view',
            'report.export',
            'unit.view',
            'klasifikasi.view',
            'klasifikasi.create',
            'klasifikasi.update',
            'jra.view',
            'jra.create',
            'jra.update',
            'arsip.view',
            'arsip.create',
            'arsip.update',
            'arsip.delete',
            'arsip.restore',
            'arsip.download',
            'search.view',
            'search.reindex',
            'ocr.view',
            'ocr.reprocess',
            'disposisi.view',
            'disposisi.create',
            'disposisi.update',
            'disposisi.approve',
            'disposisi.reject',
            'disposisi.complete',
            'retensi.view',
            'retensi.evaluate',
            'retensi.transfer',
            'arsipstatis.view',
            'arsipstatis.download',
            'peminjaman.view',
            'peminjaman.create',
            'peminjaman.approve',
            'peminjaman.return',
            'pemusnahan.view',
            'pemusnahan.create',
            'pemusnahan.verify',
            'pemusnahan.approve',
            'pemusnahan.destroy',
            'arsipvital.view',
            'arsipvital.download',
            'arsipvital.approve',
            'arsipvital.recover',
            'backup.view',
            'backup.restore',
        ],
        'Admin Unit' => [
            'dashboard.view',
            'report.view',
            'unit.view',
            'klasifikasi.view',
            'jra.view',
            'arsip.view',
            'arsip.create',
            'arsip.update',
            'arsip.download',
            'search.view',
            'ocr.view',
            'disposisi.view',
            'disposisi.create',
            'disposisi.update',
            'retensi.view',
            'peminjaman.view',
            'peminjaman.create',
            'arsipvital.view',
            'arsipvital.request',
        ],
        'Pimpinan' => [
            'dashboard.view',
            'report.view',
            'arsip.view',
            'arsip.download',
            'arsipstatis.view',
            'arsipstatis.download',
            'search.view',
            'arsipvital.view',
            'arsipvital.download',
        ],
        'User' => [
            'dashboard.view',
            'arsip.view',
            'arsip.download',
            'search.view',
            'disposisi.view',
            'disposisi.complete',
            'peminjaman.view',
            'peminjaman.create',
            'arsipvital.request',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        foreach ($this->rolePermissions as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, 'web');

            if ($permissions === ['*']) {
                $role->syncPermissions($this->permissions);

                continue;
            }

            $role->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
