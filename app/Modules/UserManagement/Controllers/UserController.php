<?php

namespace App\Modules\UserManagement\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\UserManagement\DTOs\UserData;
use App\Modules\UserManagement\Requests\StoreUserRequest;
use App\Modules\UserManagement\Requests\UpdateUserRequest;
use App\Modules\UserManagement\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(private readonly UserService $users) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', User::class);

        $filters = $request->only(['search', 'status', 'role', 'per_page']);

        return Inertia::render('UserManagement/Index', [
            'users' => $this->users->paginate($filters),
            'filters' => $filters,
            'roles' => $this->users->roleOptions(),
            'can' => [
                'create' => $request->user()->can('create', User::class),
                'update' => $request->user()->can('users.update'),
                'delete' => $request->user()->can('users.delete'),
                'resetPassword' => $request->user()->can('users.reset-password'),
            ],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', User::class);

        return Inertia::render('UserManagement/Create', [
            'roles' => $this->users->roleOptions(),
            'units' => $this->users->unitOptions(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->users->create(UserData::fromArray($request->validated()));

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dibuat.');
    }

    public function edit(User $user): Response
    {
        $this->authorize('update', $user);

        $user->load(['roles:id,name', 'unit:id,kode,nama']);

        return Inertia::render('UserManagement/Edit', [
            'managedUser' => [
                'id' => $user->id,
                'unit_id' => $user->unit_id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'role' => $user->roles->pluck('name')->first(),
            ],
            'roles' => $this->users->roleOptions(),
            'units' => $this->users->unitOptions(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $payload = $request->validated();

        if (blank($payload['password'] ?? null)) {
            unset($payload['password']);
        }

        $this->users->update($user, UserData::fromArray($payload));

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $this->users->delete($user);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dinonaktifkan dari daftar aktif.');
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $this->authorize('resetPassword', $user);

        $temporaryPassword = $this->users->resetPassword($user);

        return redirect()
            ->route('users.index')
            ->with('success', "Password sementara: {$temporaryPassword}");
    }

    private function statuses(): array
    {
        return [
            ['label' => 'Aktif', 'value' => 'active'],
            ['label' => 'Nonaktif', 'value' => 'inactive'],
        ];
    }
}
