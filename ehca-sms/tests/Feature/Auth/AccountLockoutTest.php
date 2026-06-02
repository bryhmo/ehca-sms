<?php

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    // Visit login page first to establish a session with CSRF token
    $this->get(route('login'));
});

/**
 * Helper: attempt login with wrong password (CSRF-safe).
 */
function attemptFailedLogin($test, string $email): void
{
    $test->post(route('login'), [
        'email'    => $email,
        'password' => 'WrongPassword!1',
        '_token'   => csrf_token(),
    ]);
}

test('account locks on fifth failed attempt', function () {
    $user = User::factory()->teacher()->create([
        'password'           => Hash::make('ValidPass@1'),
        'failed_login_count' => 0,
    ]);

    // Make 5 failed attempts
    for ($i = 0; $i < 5; $i++) {
        attemptFailedLogin($this, $user->email);
    }

    $user->refresh();
    expect($user->locked_at)->not->toBeNull();
    expect($user->failed_login_count)->toBe(5);
});

test('account remains unlocked after four failures', function () {
    $user = User::factory()->teacher()->create([
        'password'           => Hash::make('ValidPass@1'),
        'failed_login_count' => 0,
    ]);

    // Make only 4 failed attempts
    for ($i = 0; $i < 4; $i++) {
        attemptFailedLogin($this, $user->email);
    }

    $user->refresh();
    expect($user->locked_at)->toBeNull();
    expect($user->failed_login_count)->toBe(4);
});

test('locked account cannot login even with correct password', function () {
    $user = User::factory()->teacher()->create([
        'password'  => Hash::make('ValidPass@1'),
        'locked_at' => now(),
    ]);

    $response = $this->post(route('login'), [
        'email'    => $user->email,
        'password' => 'ValidPass@1',
        '_token'   => csrf_token(),
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('super admin can unlock account', function () {
    $admin = User::factory()->superAdmin()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $lockedUser = User::factory()->teacher()->create([
        'password'           => Hash::make('ValidPass@1'),
        'locked_at'          => now(),
        'failed_login_count' => 5,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.users.unlock', $lockedUser));

    $lockedUser->refresh();
    expect($lockedUser->locked_at)->toBeNull();
    expect($lockedUser->failed_login_count)->toBe(0);
});

test('lockout is recorded in audit log', function () {
    $user = User::factory()->teacher()->create([
        'password'           => Hash::make('ValidPass@1'),
        'failed_login_count' => 0,
    ]);

    // Make 5 failed attempts to trigger lockout
    for ($i = 0; $i < 5; $i++) {
        attemptFailedLogin($this, $user->email);
    }

    $auditLog = AuditLog::where('action', 'account_locked')
        ->where('model_id', $user->id)
        ->first();

    expect($auditLog)->not->toBeNull();
});
