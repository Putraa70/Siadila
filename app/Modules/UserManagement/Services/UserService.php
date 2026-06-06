<?php

namespace App\Modules\UserManagement\Services;

use App\Models\User;
use App\Models\Unit;
use App\Modules\UserManagement\DTOs\UserData;
use App\Modules\UserManagement\Repositories\UserRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserService
{
    public function __construct(private readonly UserRepository $users) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return $this->users->paginate($filters, (int) ($filters['per_page'] ?? 10));
    }

    public function create(UserData $data): User
    {
        return DB::transaction(function () use ($data): User {
            $user = $this->users->create($data->attributes());
            $user->syncRoles([$data->role]);

            activity('user-management')
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->event('created')
                ->log('Create User');

            return $user->load('roles');
        });
    }

    public function update(User $user, UserData $data): User
    {
        return DB::transaction(function () use ($user, $data): User {
            $updatedUser = $this->users->update($user, $data->attributes());
            $updatedUser->syncRoles([$data->role]);

            activity('user-management')
                ->performedOn($updatedUser)
                ->causedBy(auth()->user())
                ->event('updated')
                ->log('Update User');

            return $updatedUser->load('roles');
        });
    }

    public function delete(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $this->users->delete($user);

            activity('user-management')
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->event('deleted')
                ->log('Delete User');
        });
    }

    public function resetPassword(User $user): string
    {
        return DB::transaction(function () use ($user): string {
            $temporaryPassword = Str::password(14, letters: true, numbers: true, symbols: false);

            $this->users->update($user, [
                'password' => Hash::make($temporaryPassword),
            ]);

            activity('user-management')
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->event('password-reset')
                ->log('Reset Password');

            return $temporaryPassword;
        });
    }

    public function roleOptions(): array
    {
        return Role::query()
            ->orderBy('name')
            ->get(['name'])
            ->map(fn (Role $role): array => [
                'label' => $role->name,
                'value' => $role->name,
            ])
            ->all();
    }

    public function unitOptions(): array
    {
        return Unit::query()
            ->where('status', 'active')
            ->orderBy('nama')
            ->get(['id', 'kode', 'nama'])
            ->map(fn (Unit $unit): array => [
                'label' => "{$unit->kode} - {$unit->nama}",
                'value' => $unit->id,
            ])
            ->all();
    }
}
