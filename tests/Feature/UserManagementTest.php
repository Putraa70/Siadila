<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            UnitSeeder::class,
            RolePermissionSeeder::class,
        ]);
    }

    public function test_guest_is_redirected_from_user_management(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }

    public function test_super_admin_can_view_dashboard_and_user_index(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk();
    }

    public function test_super_admin_can_create_update_reset_and_delete_user(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'unit_id' => null,
                'name' => 'Arsiparis Test',
                'email' => 'arsiparis@example.test',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
                'status' => 'active',
                'roles' => ['Arsiparis'],
            ])
            ->assertRedirect(route('users.index'));

        $user = User::query()->where('email', 'arsiparis@example.test')->firstOrFail();

        $this->assertTrue($user->hasRole('Arsiparis'));

        $this->actingAs($admin)
            ->patch(route('users.update', $user), [
                'unit_id' => null,
                'name' => 'Admin Unit Test',
                'email' => 'admin.unit@example.test',
                'password' => null,
                'password_confirmation' => null,
                'status' => 'inactive',
                'roles' => ['Admin Unit'],
            ])
            ->assertRedirect(route('users.index'));

        $user->refresh();

        $this->assertSame('inactive', $user->status);
        $this->assertTrue($user->hasRole('Admin Unit'));

        $this->actingAs($admin)
            ->post(route('users.reset-password', $user))
            ->assertRedirect(route('users.index'));

        $this->assertFalse(Hash::check('Password123', $user->refresh()->password));

        $this->actingAs($admin)
            ->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));

        $this->assertSoftDeleted($user);
    }

    private function superAdmin(): User
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'status' => 'active',
        ]);

        $admin->assignRole('Super Admin');

        return $admin;
    }
}
