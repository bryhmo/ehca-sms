<?php

namespace Tests\Feature\Academic;

use App\Enums\ArmName;
use App\Enums\ClassName;
use App\Enums\UserRole;
use App\Models\AcademicSession;
use App\Models\Arm;
use App\Models\ClassArm;
use App\Models\ClassArmSubject;
use App\Models\Examination;
use App\Models\ExaminationScore;
use App\Models\SchoolClass;
use App\Models\StaffProfile;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExaminationScoreManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $vpAcademics;
    protected User $principal;
    protected User $teacher;
    protected User $unauthorizedTeacher;
    protected StaffProfile $teacherProfile;
    protected StaffProfile $unauthorizedTeacherProfile;
    protected AcademicSession $session;
    protected Term $term;
    protected Examination $examination;
    protected Subject $subject;
    protected ClassArm $classArm;
    protected Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed grade bands
        $this->seedGradeBands();

        // Create users
        $this->superAdmin = User::factory()->create(['role' => UserRole::SuperAdministrator]);
        $this->vpAcademics = User::factory()->create(['role' => UserRole::VpAcademics]);
        $this->principal = User::factory()->create(['role' => UserRole::Principal]);
        $this->teacher = User::factory()->create(['role' => UserRole::Teacher]);
        $this->unauthorizedTeacher = User::factory()->create(['role' => UserRole::Teacher]);

        // Create staff profiles
        $this->teacherProfile = StaffProfile::factory()->create(['user_id' => $this->teacher->id]);
        $this->unauthorizedTeacherProfile = StaffProfile::factory()->create(['user_id' => $this->unauthorizedTeacher->id]);

        // Create academic structures
        $this->session = AcademicSession::factory()->create(['is_active' => true]);
        $this->term = Term::factory()->create([
            'academic_session_id' => $this->session->id,
            'is_active' => true,
        ]);

        // Create school class and arm manually
        $schoolClass = SchoolClass::firstOrCreate(['name' => ClassName::JSS1]);
        $arm = Arm::firstOrCreate(['name' => ArmName::A]);
        $this->classArm = ClassArm::firstOrCreate([
            'school_class_id' => $schoolClass->id,
            'arm_id' => $arm->id,
        ]);
        $this->subject = Subject::factory()->create(['is_active' => true]);
        
        // Create examination
        $this->examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'is_published' => true,
        ]);

        // Create student
        $this->student = Student::factory()->create();

        // Assign teacher to subject and class
        ClassArmSubject::create([
            'teacher_user_id' => $this->teacher->id,
            'subject_id' => $this->subject->id,
            'class_arm_id' => $this->classArm->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);
    }

    // -------------------------------------------------------------------------
    // Authorization Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_create_examination_score(): void
    {
        $this->actingAs($this->superAdmin);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.5,
            'class_test_score' => 7.0,
            'project_score' => 9.0,
            'midterm_score' => 8.0,
            'examination_score' => 55.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('examination_scores', [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
        ]);
    }

    /** @test */
    public function vp_academics_can_create_examination_score(): void
    {
        $this->actingAs($this->vpAcademics);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 7.5,
            'project_score' => 9.0,
            'midterm_score' => 8.5,
            'examination_score' => 54.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(201);
    }

    /** @test */
    public function teacher_can_create_score_for_assigned_subject_and_class(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 9.0,
            'class_test_score' => 8.0,
            'project_score' => 8.5,
            'midterm_score' => 9.0,
            'examination_score' => 56.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('examination_scores', [
            'student_id' => $this->student->id,
            'entered_by' => $this->teacher->id,
        ]);
    }

    /** @test */
    public function teacher_cannot_create_score_for_unassigned_subject_or_class(): void
    {
        $this->actingAs($this->unauthorizedTeacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 7.0,
            'project_score' => 9.0,
            'midterm_score' => 8.0,
            'examination_score' => 55.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(403);
    }

    // -------------------------------------------------------------------------
    // Validation Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function assignment_score_cannot_exceed_10(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 11.0, // Invalid
            'class_test_score' => 7.0,
            'project_score' => 9.0,
            'midterm_score' => 8.0,
            'examination_score' => 55.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('assignment_score');
    }

    /** @test */
    public function class_test_score_cannot_exceed_10(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 12.0, // Invalid
            'project_score' => 9.0,
            'midterm_score' => 8.0,
            'examination_score' => 55.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('class_test_score');
    }

    /** @test */
    public function project_score_cannot_exceed_10(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 7.0,
            'project_score' => 15.0, // Invalid
            'midterm_score' => 8.0,
            'examination_score' => 55.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('project_score');
    }

    /** @test */
    public function midterm_score_cannot_exceed_10(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 7.0,
            'project_score' => 9.0,
            'midterm_score' => 11.5, // Invalid
            'examination_score' => 55.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('midterm_score');
    }

    /** @test */
    public function examination_score_cannot_exceed_60(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 7.0,
            'project_score' => 9.0,
            'midterm_score' => 8.0,
            'examination_score' => 65.0, // Invalid
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('examination_score');
    }

    /** @test */
    public function total_score_cannot_exceed_100(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 10.0,
            'class_test_score' => 10.0,
            'project_score' => 10.0,
            'midterm_score' => 10.0,
            'examination_score' => 61.0, // Total = 101
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('total_score');
    }

    /** @test */
    public function all_score_fields_are_required(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            // Missing all scores
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'assignment_score',
            'class_test_score',
            'project_score',
            'midterm_score',
            'examination_score',
        ]);
    }

    // -------------------------------------------------------------------------
    // Score Calculation Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function total_score_is_calculated_correctly(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 7.5,
            'project_score' => 9.0,
            'midterm_score' => 8.5,
            'examination_score' => 55.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(201);
        
        $score = ExaminationScore::first();
        $this->assertEquals(88.0, $score->total_score);
    }

    /** @test */
    public function grade_is_calculated_based_on_total_score(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 9.0,
            'class_test_score' => 8.5,
            'project_score' => 9.5,
            'midterm_score' => 9.0,
            'examination_score' => 58.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(201);
        
        $score = ExaminationScore::first();
        $this->assertEquals(94.0, $score->total_score);
        $this->assertEquals('A', $score->grade); // 94 should be grade A (70-100)
        $this->assertNotNull($score->remark);
    }

    /** @test */
    public function remark_is_set_based_on_grade_band(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 7.0,
            'project_score' => 8.0,
            'midterm_score' => 7.5,
            'examination_score' => 52.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(201);
        
        $score = ExaminationScore::first();
        $this->assertNotNull($score->remark);
    }

    // -------------------------------------------------------------------------
    // Workflow Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function score_is_created_in_draft_status(): void
    {
        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 7.0,
            'project_score' => 9.0,
            'midterm_score' => 8.0,
            'examination_score' => 55.0,
        ];

        $response = $this->postJson(route('academic.examination-scores.store'), $data);

        $response->assertStatus(201);
        
        $score = ExaminationScore::first();
        $this->assertEquals('draft', $score->status);
    }

    /** @test */
    public function teacher_can_submit_own_draft_score_for_approval(): void
    {
        $score = ExaminationScore::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'entered_by' => $this->teacher->id,
            'status' => 'draft',
        ]);

        $this->actingAs($this->teacher);

        $response = $this->postJson(route('academic.examination-scores.submit', $score));

        $response->assertStatus(200);
        $this->assertEquals('submitted', $score->fresh()->status);
    }

    /** @test */
    public function teacher_cannot_submit_another_teachers_score(): void
    {
        $score = ExaminationScore::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'entered_by' => $this->unauthorizedTeacher->id,
            'status' => 'draft',
        ]);

        $this->actingAs($this->teacher);

        $response = $this->postJson(route('academic.examination-scores.submit', $score));

        $response->assertStatus(403);
    }

    /** @test */
    public function vp_academics_can_approve_submitted_score(): void
    {
        $score = ExaminationScore::factory()->submitted()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'entered_by' => $this->teacher->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->postJson(route('academic.examination-scores.approve', $score));

        $response->assertStatus(200);
        
        $score->refresh();
        $this->assertEquals('approved', $score->status);
        $this->assertEquals($this->vpAcademics->id, $score->approved_by);
        $this->assertNotNull($score->approved_at);
    }

    /** @test */
    public function teacher_cannot_approve_score(): void
    {
        $score = ExaminationScore::factory()->submitted()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'entered_by' => $this->teacher->id,
        ]);

        $this->actingAs($this->teacher);

        $response = $this->postJson(route('academic.examination-scores.approve', $score));

        $response->assertStatus(403);
    }

    /** @test */
    public function vp_academics_can_return_submitted_score_to_draft(): void
    {
        $score = ExaminationScore::factory()->submitted()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'entered_by' => $this->teacher->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->postJson(route('academic.examination-scores.return-to-draft', $score));

        $response->assertStatus(200);
        $this->assertEquals('draft', $score->fresh()->status);
    }

    /** @test */
    public function approved_scores_cannot_be_edited(): void
    {
        $score = ExaminationScore::factory()->approved()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'entered_by' => $this->teacher->id,
        ]);

        // Verify the score is actually approved
        $this->assertEquals('approved', $score->fresh()->status);

        $this->actingAs($this->vpAcademics);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 10.0,
            'class_test_score' => 10.0,
            'project_score' => 10.0,
            'midterm_score' => 10.0,
            'examination_score' => 60.0,
        ];

        $response = $this->putJson(route('academic.examination-scores.update', $score), $data);

        $response->assertStatus(403);
    }

    /** @test */
    public function approved_scores_cannot_be_deleted(): void
    {
        $score = ExaminationScore::factory()->approved()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'entered_by' => $this->teacher->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->deleteJson(route('academic.examination-scores.destroy', $score));

        $response->assertStatus(403);
    }

    /** @test */
    public function teacher_can_update_own_draft_score(): void
    {
        $score = ExaminationScore::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'entered_by' => $this->teacher->id,
            'status' => 'draft',
            'assignment_score' => 5.0,
        ]);

        $this->actingAs($this->teacher);

        $data = [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'assignment_score' => 8.0,
            'class_test_score' => 7.0,
            'project_score' => 9.0,
            'midterm_score' => 8.0,
            'examination_score' => 55.0,
        ];

        $response = $this->putJson(route('academic.examination-scores.update', $score), $data);

        $response->assertStatus(200);
        $this->assertEquals(8.0, $score->fresh()->assignment_score);
    }

    /** @test */
    public function teacher_can_delete_own_draft_score(): void
    {
        $score = ExaminationScore::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'entered_by' => $this->teacher->id,
            'status' => 'draft',
        ]);

        $this->actingAs($this->teacher);

        $response = $this->deleteJson(route('academic.examination-scores.destroy', $score));

        $response->assertStatus(200);
        $this->assertDatabaseMissing('examination_scores', ['id' => $score->id]);
    }

    // -------------------------------------------------------------------------
    // Analytics Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_get_subject_average(): void
    {
        ExaminationScore::factory()->approved()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'total_score' => 80.0,
        ]);

        $student2 = Student::factory()->create();
        ExaminationScore::factory()->approved()->create([
            'student_id' => $student2->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'total_score' => 70.0,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->getJson(route('academic.examination-scores.subject-stats', [
            'examination_id' => $this->examination->id,
            'subject_id' => $this->subject->id,
        ]));

        $response->assertStatus(200);
        $response->assertJson([
            'average' => 75.0,
            'highest' => 80.0,
            'lowest' => 70.0,
        ]);
    }

    /** @test */
    public function can_get_examination_analytics(): void
    {
        ExaminationScore::factory()->approved()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'total_score' => 85.0,
            'grade' => 'A',
        ]);

        $student2 = Student::factory()->create();
        ExaminationScore::factory()->approved()->create([
            'student_id' => $student2->id,
            'subject_id' => $this->subject->id,
            'examination_id' => $this->examination->id,
            'class_arm_id' => $this->classArm->id,
            'total_score' => 65.0,
            'grade' => 'B',
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->getJson(route('academic.examinations.analytics', $this->examination));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'total_students',
            'average_score',
            'highest_score',
            'lowest_score',
            'pass_rate',
            'grade_distribution',
        ]);
    }

    /** @test */
    public function can_bulk_submit_scores(): void
    {
        $score1 = ExaminationScore::factory()->create([
            'entered_by' => $this->teacher->id,
            'status' => 'draft',
        ]);

        $score2 = ExaminationScore::factory()->create([
            'entered_by' => $this->teacher->id,
            'status' => 'draft',
        ]);

        $this->actingAs($this->teacher);

        $response = $this->postJson(route('academic.examination-scores.bulk-submit'), [
            'score_ids' => [$score1->id, $score2->id],
        ]);

        $response->assertStatus(200);
        $this->assertEquals('submitted', $score1->fresh()->status);
        $this->assertEquals('submitted', $score2->fresh()->status);
    }

    /** @test */
    public function can_bulk_approve_scores(): void
    {
        $score1 = ExaminationScore::factory()->submitted()->create();
        $score2 = ExaminationScore::factory()->submitted()->create();

        $this->actingAs($this->vpAcademics);

        $response = $this->postJson(route('academic.examination-scores.bulk-approve'), [
            'score_ids' => [$score1->id, $score2->id],
        ]);

        $response->assertStatus(200);
        $this->assertEquals('approved', $score1->fresh()->status);
        $this->assertEquals('approved', $score2->fresh()->status);
    }

    // -------------------------------------------------------------------------
    // Helper Methods
    // -------------------------------------------------------------------------

    private function seedGradeBands(): void
    {
        \App\Models\GradeBand::create([
            'min_score' => 70,
            'max_score' => 100,
            'grade' => 'A',
            'label' => 'Excellent',
            'remark' => 'Excellent performance',
            'is_active' => true,
        ]);

        \App\Models\GradeBand::create([
            'min_score' => 60,
            'max_score' => 69,
            'grade' => 'B',
            'label' => 'Very Good',
            'remark' => 'Very good performance',
            'is_active' => true,
        ]);

        \App\Models\GradeBand::create([
            'min_score' => 50,
            'max_score' => 59,
            'grade' => 'C',
            'label' => 'Good',
            'remark' => 'Good performance',
            'is_active' => true,
        ]);

        \App\Models\GradeBand::create([
            'min_score' => 40,
            'max_score' => 49,
            'grade' => 'D',
            'label' => 'Pass',
            'remark' => 'Satisfactory performance',
            'is_active' => true,
        ]);

        \App\Models\GradeBand::create([
            'min_score' => 0,
            'max_score' => 39,
            'grade' => 'F',
            'label' => 'Fail',
            'remark' => 'Needs improvement',
            'is_active' => true,
        ]);
    }
}
