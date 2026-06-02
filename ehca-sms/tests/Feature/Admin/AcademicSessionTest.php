<?php

use App\Models\AcademicSession;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

it('super_admin can view sessions index', function () {
    $admin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)
        ->get(route('admin.sessions.index'))
        ->assertOk()
        ->assertViewIs('admin.sessions.index');
});

it('teacher cannot access sessions', function () {
    $teacher = User::factory()->teacher()->create();

    // The role middleware returns 403 Forbidden for unauthorized roles
    $this->actingAs($teacher)
        ->get(route('admin.sessions.index'))
        ->assertForbidden();
});

it('super_admin can create session', function () {
    $admin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)->get(route('admin.sessions.create'));

    $this->actingAs($admin)
        ->post(route('admin.sessions.store'), ['label' => '2025/2026'])
        ->assertRedirect(route('admin.sessions.index'));

    expect(AcademicSession::where('label', '2025/2026')->exists())->toBeTrue();
});

it('session label must be valid format', function () {
    $admin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)->get(route('admin.sessions.create'));

    $this->actingAs($admin)
        ->post(route('admin.sessions.store'), ['label' => '2025-2026'])
        ->assertSessionHasErrors('label');

    $this->actingAs($admin)
        ->post(route('admin.sessions.store'), ['label' => '2025/2027'])
        ->assertSessionHasErrors('label');
});

it('session label must be unique', function () {
    $admin = User::factory()->superAdmin()->create();
    AcademicSession::create(['label' => '2025/2026', 'is_active' => false, 'created_by' => $admin->id]);

    $this->actingAs($admin)->get(route('admin.sessions.create'));

    $this->actingAs($admin)
        ->post(route('admin.sessions.store'), ['label' => '2025/2026'])
        ->assertSessionHasErrors('label');
});

it('super_admin can activate session', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => false, 'created_by' => $admin->id]);

    $this->actingAs($admin)->get(route('admin.sessions.index'));

    $this->actingAs($admin)
        ->post(route('admin.sessions.activate', $session))
        ->assertRedirect(route('admin.sessions.index'));

    expect($session->fresh()->is_active)->toBeTrue();
});

it('only one session can be active at a time', function () {
    $admin    = User::factory()->superAdmin()->create();
    $session1 = AcademicSession::create(['label' => '2024/2025', 'is_active' => true, 'created_by' => $admin->id]);
    $session2 = AcademicSession::create(['label' => '2025/2026', 'is_active' => false, 'created_by' => $admin->id]);

    $this->actingAs($admin)->get(route('admin.sessions.index'));

    $this->actingAs($admin)
        ->post(route('admin.sessions.activate', $session2));

    expect($session1->fresh()->is_active)->toBeFalse();
    expect($session2->fresh()->is_active)->toBeTrue();
    expect(AcademicSession::where('is_active', true)->count())->toBe(1);
});

it('super_admin can update session', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => false, 'created_by' => $admin->id]);

    $this->actingAs($admin)->get(route('admin.sessions.edit', $session));

    $this->actingAs($admin)
        ->put(route('admin.sessions.update', $session), ['label' => '2026/2027'])
        ->assertRedirect(route('admin.sessions.index'));

    expect($session->fresh()->label)->toBe('2026/2027');
});

it('super_admin can delete inactive session', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => false, 'created_by' => $admin->id]);

    $this->actingAs($admin)->get(route('admin.sessions.index'));

    $this->actingAs($admin)
        ->delete(route('admin.sessions.destroy', $session))
        ->assertRedirect(route('admin.sessions.index'));

    expect(AcademicSession::find($session->id))->toBeNull();
});

it('session activation is logged in audit', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => false, 'created_by' => $admin->id]);

    $this->actingAs($admin)->get(route('admin.sessions.index'));

    $this->actingAs($admin)
        ->post(route('admin.sessions.activate', $session));

    expect(
        AuditLog::where('action', 'session_activated')
            ->where('model_id', $session->id)
            ->exists()
    )->toBeTrue();
});
