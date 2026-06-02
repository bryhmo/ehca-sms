<?php

use App\Models\AcademicSession;
use App\Models\Arm;
use App\Models\AuditLog;
use App\Models\ClassArm;
use App\Models\ClassArmTeacher;
use App\Models\SchoolClass;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->artisan('db:seed', ['--class' => 'ClassArmSeeder']);
});

it('super_admin can view class arms', function () {
    $admin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)
        ->get(route('admin.class-arms.index'))
        ->assertOk()
        ->assertViewIs('admin.class-arms.index');
});

it('duplicate class arm is rejected', function () {
    $admin = User::factory()->superAdmin()->create();

    // Get an existing class and arm from the seeded data
    $classArm = ClassArm::with(['schoolClass', 'arm'])->first();
    expect($classArm)->not->toBeNull();

    $this->actingAs($admin)->get(route('admin.class-arms.index'));

    $this->actingAs($admin)
        ->post(route('admin.class-arms.store'), [
            'school_class_id' => $classArm->school_class_id,
            'arm_id'          => $classArm->arm_id,
        ])
        ->assertSessionHasErrors('arm_id');
});

it('super_admin can assign class teacher', function () {
    $admin   = User::factory()->superAdmin()->create();
    $teacher = User::factory()->teacher()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $admin->id]);
    $term    = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => true,
    ]);
    $classArm = ClassArm::first();

    $this->actingAs($admin)->get(route('admin.class-arms.index'));

    $this->actingAs($admin)
        ->post(route('admin.class-arms.assign-teacher', $classArm), [
            'teacher_user_id'     => $teacher->id,
            'academic_session_id' => $session->id,
            'term_id'             => $term->id,
        ])
        ->assertRedirect(route('admin.class-arms.index'));

    expect(
        ClassArmTeacher::where('class_arm_id', $classArm->id)
            ->where('teacher_user_id', $teacher->id)
            ->exists()
    )->toBeTrue();
});

it('class teacher assignment is logged', function () {
    $admin   = User::factory()->superAdmin()->create();
    $teacher = User::factory()->teacher()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $admin->id]);
    $term    = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => true,
    ]);
    $classArm = ClassArm::first();

    $this->actingAs($admin)->get(route('admin.class-arms.index'));

    $this->actingAs($admin)
        ->post(route('admin.class-arms.assign-teacher', $classArm), [
            'teacher_user_id'     => $teacher->id,
            'academic_session_id' => $session->id,
            'term_id'             => $term->id,
        ]);

    expect(
        AuditLog::where('action', 'class_teacher_assigned')->exists()
    )->toBeTrue();
});
