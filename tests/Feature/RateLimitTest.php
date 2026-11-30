<?php

namespace Tests\Feature\RateLimit;

use function Pest\Laravel\get;
use function Pest\Laravel\withServerVariables;

it('should limit each guest IP to 60 requests a minute', function () {
    foreach (range(1, 60) as $attempt) {
        withServerVariables(['REMOTE_ADDR' => '203.0.113.1'])
            ->get(route('home'))
            ->assertOk();
    }

    withServerVariables(['REMOTE_ADDR' => '203.0.113.1'])
        ->get(route('home'))
        ->assertTooManyRequests();
    withServerVariables(['REMOTE_ADDR' => '203.0.113.2'])
        ->get(route('home'))
        ->assertOk();
});

it('should not limit logged-in users', function () {
    loginAs('member');

    foreach (range(1, 61) as $attempt) {
        get(route('home'))->assertOk();
    }
});
