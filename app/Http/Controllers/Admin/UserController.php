<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/users/Index', [
            'users' => User::query()
                ->with('roles:id,name', 'permissions:id,name')
                ->latest()
                ->paginate(10)
                ->withQueryString()
                ->through(fn (User $user): array => $this->userPayload($user)),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/users/Create', [
            'roles' => $this->roleOptions(),
            'permissions' => $this->permissionOptions(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = User::create($request->userAttributes());

        $user->syncRoles(Role::query()->whereKey($request->roleIds())->get());
        $user->syncPermissions(Permission::query()->whereKey($request->permissionIds())->get());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Usuário criado.')]);

        return to_route('admin.users.index');
    }

    public function edit(User $user): Response
    {
        return Inertia::render('admin/users/Edit', [
            'user' => $this->userPayload($user->load('roles:id,name', 'permissions:id,name')),
            'roles' => $this->roleOptions(),
            'permissions' => $this->permissionOptions(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $user->update($request->userAttributes());

        $user->syncRoles(Role::query()->whereKey($request->roleIds())->get());
        $user->syncPermissions(Permission::query()->whereKey($request->permissionIds())->get());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Usuário atualizado.')]);

        return to_route('admin.users.index');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->is(request()->user()), 403);

        $user->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Usuário excluído.')]);

        return to_route('admin.users.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->roles->map(fn (Role $role): array => [
                'id' => $role->id,
                'name' => $role->name,
            ])->values()->all(),
            'permissions' => $user->permissions->map(fn (Permission $permission): array => [
                'id' => $permission->id,
                'name' => $permission->name,
            ])->values()->all(),
            'created_at' => $user->created_at?->format('d/m/Y H:i'),
        ];
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    private function roleOptions(): array
    {
        return Role::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Role $role): array => [
                'id' => $role->id,
                'name' => $role->name,
            ])
            ->all();
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    private function permissionOptions(): array
    {
        return Permission::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Permission $permission): array => [
                'id' => $permission->id,
                'name' => $permission->name,
            ])
            ->all();
    }
}
