<?php

use App\Models\AcademicSession;
use App\Models\AuditLog;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

it('super_admin can create term', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $admin->id]);

    $this->actingAs($admin)->get(route('admin.terms.create'));

    $this->actingAs($admin)
        ->post(route('admin.terms.store'), [
            'academic_session_id' => $session->id,
            'name'                => 'First Term',
            'opening_date'        => '2025-09-01',
            'closing_date'        => '2025-12-15',
        ])
        ->assertRedirect(route('admin.terms.index'));

    expect(Term::where('academic_session_id', $session->id)->where('name', 'First Term')->exists())->toBeTrue();
});

it('closing date must be after opening date', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $admin->id]);

    $this->actingAs($admin)->get(route('admin.terms.create'));

    $this->actingAs($admin)
        ->post(route('admin.terms.store'), [
            'academic_session_id' => $session->id,
            'name'                => 'First Term',
            'opening_date'        => '2025-12-15',
            'closing_date'        => '2025-09-01',
        ])
        ->assertSessionHasErrors('closing_date');
});

it('term name must be unique per session', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $admin->id]);

    Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => false,
    ]);

    $this->actingAs($admin)->get(route('admin.terms.create'));

    $this->actingAs($admin)
        ->post(route('admin.terms.store'), [
            'academic_session_id' => $session->id,
            'name'                => 'First Term',
            'opening_date'        => '2025-09-01',
            'closing_date'        => '2025-12-15',
        ])
        ->assertSessionHasErrors('name');
});

it('super_admin can activate term', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $admin->id]);
    $term    = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => false,
    ]);

    $this->actingAs($admin)->get(route('admin.terms.index'));

    $this->actingAs($admin)
        ->post(route('admin.terms.activate', $term))
        ->assertRedirect(route('admin.terms.index'));

    expect($term->fresh()->is_active)->toBeTrue();
});

it('only one term active per session', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $admin->id]);

    $term1 = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => true,
    ]);
    $term2 = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'Second Term',
        'opening_date'        => '2026-01-10',
        'closing_date'        => '2026-04-15',
        'is_active'           => false,
    ]);

    $this->actingAs($admin)->get(route('admin.terms.index'));

    $this->actingAs($admin)
        ->post(route('admin.terms.activate', $term2));

    expect($term1->fresh()->is_active)->toBeFalse();
    expect($term2->fresh()->is_active)->toBeTrue();
    expect(
        Term::where('academic_session_id', $session->id)->where('is_active', true)->count()
    )->toBe(1);
});

it('term activation is logged in audit', function () {
    $admin   = User::factory()->superAdmin()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $admin->id]);
    $term    = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => false,
    ]);

    $this->actingAs($admin)->get(route('admin.terms.index'));

    $this->actingAs($admin)
        ->post(route('admin.terms.activate', $term));

    expect(
        AuditLog::where('action', 'term_activated')
            ->where('model_id', $term->id)
            ->exists()
    )->toBeTrue();
});
