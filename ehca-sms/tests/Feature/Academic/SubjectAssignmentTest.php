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

it('vp_academics can assign subject to class arm', function () {
    $vp      = User::factory()->vpAcademics()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $vp->id]);
    $term    = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => true,
    ]);
    $classArm = ClassArm::first();
    $subject  = Subject::where('is_active', true)->first();

    $this->actingAs($vp)->get(route('academic.class-arm-subjects.index'));

    $this->actingAs($vp)
        ->post(route('academic.class-arm-subjects.store'), [
            'class_arm_id'        => $classArm->id,
            'subject_id'          => $subject->id,
            'academic_session_id' => $session->id,
            'term_id'             => $term->id,
        ])
        ->assertRedirect(route('academic.class-arm-subjects.index'));

    expect(
        ClassArmSubject::where([
            'class_arm_id'        => $classArm->id,
            'subject_id'          => $subject->id,
            'academic_session_id' => $session->id,
            'term_id'             => $term->id,
        ])->exists()
    )->toBeTrue();
});

it('duplicate subject assignment is rejected', function () {
    $vp      = User::factory()->vpAcademics()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $vp->id]);
    $term    = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => true,
    ]);
    $classArm = ClassArm::first();
    $subject  = Subject::where('is_active', true)->first();

    // Create the assignment first
    ClassArmSubject::create([
        'class_arm_id'        => $classArm->id,
        'subject_id'          => $subject->id,
        'academic_session_id' => $session->id,
        'term_id'             => $term->id,
    ]);

    $this->actingAs($vp)->get(route('academic.class-arm-subjects.index'));

    $response = $this->actingAs($vp)
        ->post(route('academic.class-arm-subjects.store'), [
            'class_arm_id'        => $classArm->id,
            'subject_id'          => $subject->id,
            'academic_session_id' => $session->id,
            'term_id'             => $term->id,
        ]);

    // Should redirect back with error
    $response->assertRedirect();
    expect(
        ClassArmSubject::where([
            'class_arm_id'        => $classArm->id,
            'subject_id'          => $subject->id,
            'academic_session_id' => $session->id,
            'term_id'             => $term->id,
        ])->count()
    )->toBe(1);
});

it('teacher cannot assign subjects', function () {
    $teacher  = User::factory()->teacher()->create();
    $session  = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $teacher->id]);
    $term     = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => true,
    ]);
    $classArm = ClassArm::first();
    $subject  = Subject::where('is_active', true)->first();

    // The role middleware returns 403 Forbidden for unauthorized roles
    $this->actingAs($teacher)
        ->post(route('academic.class-arm-subjects.store'), [
            'class_arm_id'        => $classArm->id,
            'subject_id'          => $subject->id,
            'academic_session_id' => $session->id,
            'term_id'             => $term->id,
        ])
        ->assertForbidden();
});

it('vp_academics can remove subject assignment', function () {
    $vp      = User::factory()->vpAcademics()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $vp->id]);
    $term    = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => true,
    ]);
    $classArm   = ClassArm::first();
    $subject    = Subject::where('is_active', true)->first();
    $assignment = ClassArmSubject::create([
        'class_arm_id'        => $classArm->id,
        'subject_id'          => $subject->id,
        'academic_session_id' => $session->id,
        'term_id'             => $term->id,
    ]);

    $this->actingAs($vp)->get(route('academic.class-arm-subjects.index'));

    $this->actingAs($vp)
        ->delete(route('academic.class-arm-subjects.destroy', $assignment))
        ->assertRedirect(route('academic.class-arm-subjects.index'));

    expect(ClassArmSubject::find($assignment->id))->toBeNull();
});

it('bulk subject assignment works', function () {
    $vp      = User::factory()->vpAcademics()->create();
    $session = AcademicSession::create(['label' => '2025/2026', 'is_active' => true, 'created_by' => $vp->id]);
    $term    = Term::create([
        'academic_session_id' => $session->id,
        'name'                => 'First Term',
        'opening_date'        => '2025-09-01',
        'closing_date'        => '2025-12-15',
        'is_active'           => true,
    ]);
    $classArms = ClassArm::take(2)->get();
    $subjects  = Subject::where('is_active', true)->take(2)->get();

    $assignments = [];
    foreach ($classArms as $classArm) {
        foreach ($subjects as $subject) {
            $assignments[] = [
                'class_arm_id'        => $classArm->id,
                'subject_id'          => $subject->id,
                'academic_session_id' => $session->id,
                'term_id'             => $term->id,
            ];
        }
    }

    $this->actingAs($vp)->get(route('academic.class-arm-subjects.index'));

    $this->actingAs($vp)
        ->post(route('academic.class-arm-subjects.bulk'), ['assignments' => $assignments])
        ->assertRedirect(route('academic.class-arm-subjects.index'));

    expect(ClassArmSubject::count())->toBe(count($assignments));
});
