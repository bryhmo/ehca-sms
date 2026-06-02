<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('super administrator can access admin routes', function () {
    $admin = User::factory()->superAdmin()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $response = $this->actingAs($admin)->get(route('admin.index'));

    $response->assertStatus(200);
});

test('teacher cannot access admin routes', function () {
    $teacher = User::factory()->teacher()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $response = $this->actingAs($teacher)->get(route('admin.index'));

    $response->assertForbidden();
});

test('parent cannot access teacher routes', function () {
    $parent = User::factory()->parent()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $response = $this->actingAs($parent)->get(route('teacher.index'));

    $response->assertForbidden();
});

test('unauthenticated user redirected to login', function () {
    $response = $this->get(route('dashboard'));

    $response->assertRedirect(route('login'));
});

test('deactivated user is logged out', function () {
    $user = User::factory()->teacher()->create([
        'password'  => Hash::make('ValidPass@1'),
        'is_active' => false,
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});
