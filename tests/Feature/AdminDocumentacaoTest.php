<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected from admin documentation', function () {
    $this->get(route('admin.documentacao.index'))
        ->assertRedirect(route('login'));
});

test('non admin users cannot view admin documentation', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.documentacao.index'))
        ->assertForbidden();
});

test('admin users can view business rules documentation', function () {
    $this->actingAs(adminUser())
        ->get(route('admin.documentacao.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Documentacao')
        );
});
