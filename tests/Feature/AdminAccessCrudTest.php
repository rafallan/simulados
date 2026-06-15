<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('non admin users cannot access user administration', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.users.index'))
        ->assertForbidden();
});

test('admin users can manage permissions roles and users', function () {
    $this->actingAs(adminUser());

    $this->get(route('admin.permissions.create'))->assertOk();

    $this->post(route('admin.permissions.store'), [
        'name' => 'simulados.create',
    ])->assertRedirect(route('admin.permissions.index'));

    $permission = Permission::query()->where('name', 'simulados.create')->first();

    expect($permission)->not->toBeNull();

    $this->get(route('admin.roles.create'))->assertOk();

    $this->post(route('admin.roles.store'), [
        'name' => 'Professor',
        'permissions' => [$permission->id],
    ])->assertRedirect(route('admin.roles.index'));

    $role = Role::query()->where('name', 'Professor')->first();

    expect($role)->not->toBeNull()
        ->and($role->hasPermissionTo($permission))->toBeTrue();

    $this->get(route('admin.users.create'))->assertOk();

    $this->post(route('admin.users.store'), [
        'name' => 'Usuário Teste',
        'email' => 'usuario@example.com',
        'password' => 'admin',
        'roles' => [$role->id],
        'permissions' => [$permission->id],
    ])->assertRedirect(route('admin.users.index'));

    $user = User::query()->where('email', 'usuario@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->hasRole($role))->toBeTrue()
        ->and($user->hasDirectPermission($permission))->toBeTrue();

    $this->get(route('admin.users.edit', $user))->assertOk();

    $this->put(route('admin.users.update', $user), [
        'name' => 'Usuário Atualizado',
        'email' => 'usuario.atualizado@example.com',
        'password' => null,
        'roles' => [$role->id],
        'permissions' => [],
    ])->assertRedirect(route('admin.users.index'));

    $user->refresh();

    expect($user->name)->toBe('Usuário Atualizado')
        ->and($user->hasDirectPermission($permission))->toBeFalse();

    $this->delete(route('admin.users.destroy', $user))
        ->assertRedirect(route('admin.users.index'));

    $this->assertModelMissing($user);

    $this->delete(route('admin.roles.destroy', $role))
        ->assertRedirect(route('admin.roles.index'));

    $this->delete(route('admin.permissions.destroy', $permission))
        ->assertRedirect(route('admin.permissions.index'));
});

test('database seeder creates admin user with admin role', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'admin@example.com')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->name)->toBe('admin')
        ->and(Hash::check('admin', $admin->password))->toBeTrue()
        ->and($admin->hasRole('Admin'))->toBeTrue();
});
