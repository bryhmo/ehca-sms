<?php

use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\ClassArmSubject;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->artisan('db:seed', ['--class' => 'ClassArmSeeder']);
    $this->artisan('db:seed', ['--class' => 'SubjectSeeder']);
});

/**
 * Helper to create a ClassArmSubject for tests.
 */
function createClassArmSubject(User $user): ClassArmSubject
{
    $session  = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $user->id]);
    $term     = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => true,
    ]);
    $classArm = ClassArm::first();
    $subject  = Subject::where('is_active', true)->first();

    return ClassArmSubject::create([
        'class_arm_id'        => $classArm->id,
        'subject_id'          => $subject->id,
        'academic_session_id' => $session->id,
        'term_id'             => $term->id,
    ]);
}

it('vp_academics can assign teacher to subject', function () {
    $vp         = User::factory()->vpAcademics()->create();
    $teacher    = User::factory()->teacher()->create();
    $assignment = createClassArmSubject($vp);

    $this->actingAs($vp)->get(route('academic.teacher-subjects.index'));

    $this->actingAs($vp)
        ->post(route('academic.teacher-subjects.store'), [
            'class_arm_subject_id' => $assignment->id,
            'teacher_user_id'      => $teacher->id,
        ])
        ->assertRedirect(route('academic.teacher-subjects.index'));

    expect($assignment->fresh()->teacher_user_id)->toBe($teacher->id);
});

it('non_teacher user cannot be assigned', function () {
    $vp         = User::factory()->vpAcademics()->create();
    $nonTeacher = User::factory()->principal()->create();
    $assignment = createClassArmSubject($vp);

    $this->actingAs($vp)->get(route('academic.teacher-subjects.index'));

    $this->actingAs($vp)
        ->post(route('academic.teacher-subjects.store'), [
            'class_arm_subject_id' => $assignment->id,
            'teacher_user_id'      => $nonTeacher->id,
        ])
        ->assertSessionHasErrors('teacher_user_id');
});

it('duplicate teacher assignment is rejected by overwriting', function () {
    $vp         = User::factory()->vpAcademics()->create();
    $teacher1   = User::factory()->teacher()->create();
    $teacher2   = User::factory()->teacher()->create();
    $assignment = createClassArmSubject($vp);

    // Assign teacher1
    $assignment->update(['teacher_user_id' => $teacher1->id]);

    $this->actingAs($vp)->get(route('academic.teacher-subjects.index'));

    // Assign teacher2 to same assignment — should overwrite
    $this->actingAs($vp)
        ->post(route('academic.teacher-subjects.store'), [
            'class_arm_subject_id' => $assignment->id,
            'teacher_user_id'      => $teacher2->id,
        ])
        ->assertRedirect(route('academic.teacher-subjects.index'));

    expect($assignment->fresh()->teacher_user_id)->toBe($teacher2->id);
    // Only one assignment record exists
    expect(ClassArmSubject::where('id', $assignment->id)->count())->toBe(1);
});

it('vp_academics can remove teacher assignment', function () {
    $vp         = User::factory()->vpAcademics()->create();
    $teacher    = User::factory()->teacher()->create();
    $assignment = createClassArmSubject($vp);
    $assignment->update(['teacher_user_id' => $teacher->id]);

    $this->actingAs($vp)->get(route('academic.teacher-subjects.index'));

    $this->actingAs($vp)
        ->delete(route('academic.teacher-subjects.destroy', $assignment))
        ->assertRedirect(route('academic.teacher-subjects.index'));

    expect($assignment->fresh()->teacher_user_id)->toBeNull();
});
