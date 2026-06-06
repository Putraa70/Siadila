<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UnitSeeder::class,
            RolePermissionSeeder::class,
            JadwalRetensiSeeder::class,
            KlasifikasiArsipSeeder::class,
            DisposisiSeeder::class,
        ]);

        $unit = Unit::query()->where('kode', 'SIADILA-HQ')->first();

        $superAdmin = User::query()->firstOrCreate(
            ['email' => 'admin@siadila.test'],
            [
                'unit_id' => $unit?->id,
                'name' => 'Super Admin SIADILA',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
            ],
        );

        $superAdmin->syncRoles(['Super Admin']);

        $this->call(ArsipDinamisSeeder::class);
        $this->call(SiadilaDummySeeder::class);
    }
}
