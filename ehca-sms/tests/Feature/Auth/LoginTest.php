<?php

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    // Visit login page to establish session with CSRF token
    $this->get(route('login'));
});

test('user can login with valid credentials', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $response = $this->post(route('login'), [
        'email'    => $user->email,
        'password' => 'ValidPass@1',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('user cannot login with invalid password', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $response = $this->post(route('login'), [
        'email'    => $user->email,
        'password' => 'WrongPassword',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('inactive account cannot login', function () {
    $user = User::factory()->teacher()->create([
        'password'  => Hash::make('ValidPass@1'),
        'is_active' => false,
    ]);

    $response = $this->post(route('login'), [
        'email'    => $user->email,
        'password' => 'ValidPass@1',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
    expect($response->getSession()->get('errors')->first('email'))
        ->toContain('deactivated');
});

test('locked account cannot login', function () {
    $user = User::factory()->teacher()->create([
        'password'  => Hash::make('ValidPass@1'),
        'locked_at' => now(),
    ]);

    $response = $this->post(route('login'), [
        'email'    => $user->email,
        'password' => 'ValidPass@1',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
    expect($response->getSession()->get('errors')->first('email'))
        ->toContain('locked');
});

test('successful login resets failed count', function () {
    $user = User::factory()->teacher()->create([
        'password'           => Hash::make('ValidPass@1'),
        'failed_login_count' => 3,
    ]);

    $this->post(route('login'), [
        'email'    => $user->email,
        'password' => 'ValidPass@1',
    ]);

    expect($user->fresh()->failed_login_count)->toBe(0);
});

test('successful login sets last login at', function () {
    $user = User::factory()->teacher()->create([
        'password'      => Hash::make('ValidPass@1'),
        'last_login_at' => null,
    ]);

    $this->post(route('login'), [
        'email'    => $user->email,
        'password' => 'ValidPass@1',
    ]);

    expect($user->fresh()->last_login_at)->not->toBeNull();
});

test('login redirects to dashboard', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $response = $this->post(route('login'), [
        'email'    => $user->email,
        'password' => 'ValidPass@1',
    ]);

    $response->assertRedirect(route('dashboard'));
});
