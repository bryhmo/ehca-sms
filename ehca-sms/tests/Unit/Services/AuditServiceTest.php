<?php

use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

test('audit log is created with correct fields', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $service = app(AuditService::class);
    $service->log(
        'test_action',
        $user,
        ['before' => 'value'],
        ['after' => 'value'],
        $user->id
    );

    $log = AuditLog::where('action', 'test_action')->first();

    expect($log)->not->toBeNull();
    expect($log->action)->toBe('test_action');
    expect($log->model_type)->toBe(User::class);
    expect($log->model_id)->toBe($user->id);
    expect($log->before_values)->toBe(['before' => 'value']);
    expect($log->after_values)->toBe(['after' => 'value']);
    expect($log->user_id)->toBe($user->id);
});

test('audit log captures ip address', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $service = app(AuditService::class);
    $service->log('test_ip_action', $user, [], [], $user->id);

    $log = AuditLog::where('action', 'test_ip_action')->first();

    expect($log)->not->toBeNull();
    expect($log->ip_address)->not->toBeNull();
    expect($log->ip_address)->not->toBeEmpty();
});

test('audit log captures user id', function () {
    $user = User::factory()->teacher()->create([
        'password' => Hash::make('ValidPass@1'),
    ]);

    $this->actingAs($user);

    $service = app(AuditService::class);
    $service->log('test_user_action', null, [], []);

    $log = AuditLog::where('action', 'test_user_action')->first();

    expect($log)->not->toBeNull();
    expect($log->user_id)->toBe($user->id);
});
