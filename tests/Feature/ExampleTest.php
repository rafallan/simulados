<?php

use Inertia\Testing\AssertableInertia as Assert;

test('home page presents the simulated exams platform', function () {
    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
        );
});
