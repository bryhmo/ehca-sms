<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('confirm password screen can be rendered', function () {
    $user = User::factory()->teacher()->create();

    $response = $this->actingAs($user)->get('/confirm-password');

    $response->assertStatus(200);
});

test('password can be confirmed', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $response = $this->actingAs($user)->post('/confirm-password', [
        'password' => 'ValidPass@1',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
});

test('password is not confirmed with invalid password', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $response = $this->actingAs($user)->post('/confirm-password', [
        'password' => 'WrongPass@1',
    ]);

    $response->assertSessionHasErrors();
});
