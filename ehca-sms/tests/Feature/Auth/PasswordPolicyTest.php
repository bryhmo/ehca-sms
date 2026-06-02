<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    // Visit register page to establish session with CSRF token
    $this->get(route('register'));
});

/**
 * Helper: attempt registration with a given password.
 */
function attemptRegister(string $password): \Illuminate\Testing\TestResponse
{
    return test()->post(route('register'), [
        'name'                  => 'Test User',
        'email'                 => 'testpolicy' . uniqid() . '@example.com',
        'password'              => $password,
        'password_confirmation' => $password,
    ]);
}

test('password requires minimum 8 characters', function () {
    $response = attemptRegister('Ab1@');
    $response->assertSessionHasErrors('password');
});

test('password requires uppercase letter', function () {
    $response = attemptRegister('lowercase1@');
    $response->assertSessionHasErrors('password');
});

test('password requires lowercase letter', function () {
    $response = attemptRegister('UPPERCASE1@');
    $response->assertSessionHasErrors('password');
});

test('password requires number', function () {
    $response = attemptRegister('NoNumbers@');
    $response->assertSessionHasErrors('password');
});

test('password requires special character', function () {
    $response = attemptRegister('NoSpecial1');
    $response->assertSessionHasErrors('password');
});

test('valid password passes all rules', function () {
    $response = attemptRegister('ValidPass@1');
    $response->assertSessionDoesntHaveErrors('password');
});
