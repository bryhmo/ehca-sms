<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('password can be updated', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('OldPass@1234'),
    ]);

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password'      => 'OldPass@1234',
            'password'              => 'NewPass@1234',
            'password_confirmation' => 'NewPass@1234',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $this->assertTrue(Hash::check('NewPass@1234', $user->refresh()->password));
});

test('correct password must be provided to update password', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('OldPass@1234'),
    ]);

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password'      => 'WrongPass@1234',
            'password'              => 'NewPass@1234',
            'password_confirmation' => 'NewPass@1234',
        ]);

    $response->assertSessionHasErrorsIn('updatePassword', 'current_password');
});
