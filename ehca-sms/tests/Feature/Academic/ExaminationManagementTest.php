<?php

namespace Tests\Feature\Academic;

use App\Enums\ArmName;
use App\Enums\ClassName;
use App\Models\AcademicSession;
use App\Models\Arm;
use App\Models\AssessmentConfiguration;
use App\Models\ClassArm;
use App\Models\Examination;
use App\Models\ExaminationSchedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use App\Services\AssessmentConfigurationService;
use App\Services\ExaminationService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExaminationManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $principal;
    protected User $vpAcademics;
    protected User $teacher;
    protected AcademicSession $session;
    protected Term $term;
    protected Subject $subject;
    protected ClassArm $classArm;
    protected ExaminationService $examinationService;
    protected AssessmentConfigurationService $assessmentConfigService;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles and permissions
        $this->seed(RolesAndPermissionsSeeder::class);

        // Create users with roles
        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('super_administrator');

        $this->principal = User::factory()->create();
        $this->principal->assignRole('principal');

        $this->vpAcademics = User::factory()->create();
        $this->vpAcademics->assignRole('vp_academics');

        $this->teacher = User::factory()->create();
        $this->teacher->assignRole('teacher');

        // Create academic structures
        $this->session = AcademicSession::factory()->create(['is_active' => true]);
        $this->term = Term::factory()->create([
            'academic_session_id' => $this->session->id,
            'is_active' => true,
        ]);
        $this->subject = Subject::factory()->create();

        $schoolClass = SchoolClass::firstOrCreate(['name' => ClassName::JSS1]);
        $arm = Arm::firstOrCreate(['name' => ArmName::A]);
        $this->classArm = ClassArm::firstOrCreate([
            'school_class_id' => $schoolClass->id,
            'arm_id' => $arm->id,
        ]);

        // Initialize services
        $this->examinationService = app(ExaminationService::class);
        $this->assessmentConfigService = app(AssessmentConfigurationService::class);
    }

    // -------------------------------------------------------------------------
    // Authorization Tests - Examination
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_create_examination(): void
    {
        $this->actingAs($this->superAdmin);

        $examination = Examination::factory()->make([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->assertTrue($this->superAdmin->can('create', Examination::class));
    }

    /** @test */
    public function principal_can_create_examination(): void
    {
        $this->actingAs($this->principal);
        $this->assertTrue($this->principal->can('create', Examination::class));
    }

    /** @test */
    public function vp_academics_can_create_examination(): void
    {
        $this->actingAs($this->vpAcademics);
        $this->assertTrue($this->vpAcademics->can('create', Examination::class));
    }

    /** @test */
    public function teacher_cannot_create_examination(): void
    {
        $this->actingAs($this->teacher);
        $this->assertFalse($this->teacher->can('create', Examination::class));
    }

    /** @test */
    public function teacher_can_view_examination(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->teacher);
        $this->assertTrue($this->teacher->can('view', $examination));
    }

    /** @test */
    public function teacher_cannot_update_examination(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->teacher);
        $this->assertFalse($this->teacher->can('update', $examination));
    }

    /** @test */
    public function teacher_cannot_delete_examination(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->teacher);
        $this->assertFalse($this->teacher->can('delete', $examination));
    }

    // -------------------------------------------------------------------------
    // Authorization Tests - Assessment Configuration
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_configure_assessments(): void
    {
        $this->actingAs($this->superAdmin);
        $this->assertTrue($this->superAdmin->can('create', AssessmentConfiguration::class));
    }

    /** @test */
    public function principal_can_configure_assessments(): void
    {
        $this->actingAs($this->principal);
        $this->assertTrue($this->principal->can('create', AssessmentConfiguration::class));
    }

    /** @test */
    public function vp_academics_can_configure_assessments(): void
    {
        $this->actingAs($this->vpAcademics);
        $this->assertTrue($this->vpAcademics->can('create', AssessmentConfiguration::class));
    }

    /** @test */
    public function teacher_cannot_configure_assessments(): void
    {
        $this->actingAs($this->teacher);
        $this->assertFalse($this->teacher->can('create', AssessmentConfiguration::class));
    }

    /** @test */
    public function teacher_can_view_assessment_configuration(): void
    {
        $config = AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->teacher);
        $this->assertTrue($this->teacher->can('view', $config));
    }

    // -------------------------------------------------------------------------
    // Examination Service Tests - CRUD
    // -------------------------------------------------------------------------

    /** @test */
    public function can_create_examination(): void
    {
        $data = [
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'First Term Examination',
            'description' => 'End of first term examination',
            'start_date' => now()->addWeek(),
            'end_date' => now()->addWeeks(2),
            'is_published' => false,
            'created_by' => $this->superAdmin->id,
        ];

        $examination = $this->examinationService->createExamination($data);

        $this->assertInstanceOf(Examination::class, $examination);
        $this->assertDatabaseHas('examinations', [
            'name' => 'First Term Examination',
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);
    }

    /** @test */
    public function can_update_examination(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'Original Name',
        ]);

        $updated = $this->examinationService->updateExamination($examination, [
            'name' => 'Updated Name',
        ]);

        $this->assertEquals('Updated Name', $updated->name);
        $this->assertDatabaseHas('examinations', [
            'id' => $examination->id,
            'name' => 'Updated Name',
        ]);
    }

    /** @test */
    public function can_delete_examination(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $deleted = $this->examinationService->deleteExamination($examination);

        $this->assertTrue($deleted);
        $this->assertModelMissing($examination);
    }

    /** @test */
    public function can_publish_examination(): void
    {
        $examination = Examination::factory()->unpublished()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->assertFalse($examination->is_published);

        $published = $this->examinationService->publishExamination($examination);

        $this->assertTrue($published->is_published);
    }

    /** @test */
    public function can_unpublish_examination(): void
    {
        $examination = Examination::factory()->published()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->assertTrue($examination->is_published);

        $unpublished = $this->examinationService->unpublishExamination($examination);

        $this->assertFalse($unpublished->is_published);
    }

    // -------------------------------------------------------------------------
    // Examination Schedule Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_create_examination_schedule(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $data = [
            'examination_id' => $examination->id,
            'subject_id' => $this->subject->id,
            'class_arm_id' => $this->classArm->id,
            'scheduled_date' => now()->addWeek(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'duration_minutes' => 120,
        ];

        $schedule = $this->examinationService->createSchedule($data);

        $this->assertInstanceOf(ExaminationSchedule::class, $schedule);
        $this->assertDatabaseHas('examination_schedules', [
            'examination_id' => $examination->id,
            'subject_id' => $this->subject->id,
            'class_arm_id' => $this->classArm->id,
        ]);
    }

    /** @test */
    public function can_update_examination_schedule(): void
    {
        $schedule = ExaminationSchedule::factory()->create();

        $updated = $this->examinationService->updateSchedule($schedule, [
            'start_time' => '10:00',
        ]);

        // MySQL time columns return HH:MM:SS format
        $this->assertEquals('10:00:00', $updated->start_time);
    }

    /** @test */
    public function can_delete_examination_schedule(): void
    {
        $schedule = ExaminationSchedule::factory()->create();

        $deleted = $this->examinationService->deleteSchedule($schedule);

        $this->assertTrue($deleted);
        $this->assertModelMissing($schedule);
    }

    /** @test */
    public function detects_schedule_conflict(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        ExaminationSchedule::factory()->create([
            'examination_id' => $examination->id,
            'subject_id' => $this->subject->id,
            'class_arm_id' => $this->classArm->id,
        ]);

        $data = [
            'examination_id' => $examination->id,
            'subject_id' => $this->subject->id,
            'class_arm_id' => $this->classArm->id,
        ];

        $hasConflict = $this->examinationService->hasScheduleConflict($data);

        $this->assertTrue($hasConflict);
    }

    /** @test */
    public function no_conflict_for_different_subject_or_class(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        ExaminationSchedule::factory()->create([
            'examination_id' => $examination->id,
            'subject_id' => $this->subject->id,
            'class_arm_id' => $this->classArm->id,
        ]);

        $otherSubject = Subject::factory()->create();
        $data = [
            'examination_id' => $examination->id,
            'subject_id' => $otherSubject->id,
            'class_arm_id' => $this->classArm->id,
        ];

        $hasConflict = $this->examinationService->hasScheduleConflict($data);

        $this->assertFalse($hasConflict);
    }

    // -------------------------------------------------------------------------
    // Assessment Configuration Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_configure_assessment_with_default_weights(): void
    {
        $data = [
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'assignment_weight' => 10,
            'class_test_weight' => 10,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 60,
            'configured_by' => $this->superAdmin->id,
        ];

        $config = $this->assessmentConfigService->configureAssessment($data);

        $this->assertInstanceOf(AssessmentConfiguration::class, $config);
        $this->assertEquals(100, $config->getTotalWeight());
        $this->assertTrue($config->isValidWeight());
    }

    /** @test */
    public function can_configure_assessment_with_custom_weights(): void
    {
        $data = [
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'assignment_weight' => 15,
            'class_test_weight' => 15,
            'project_weight' => 10,
            'mid_term_weight' => 20,
            'examination_weight' => 40,
            'configured_by' => $this->superAdmin->id,
        ];

        $config = $this->assessmentConfigService->configureAssessment($data);

        $this->assertEquals(100, $config->getTotalWeight());
        $this->assertEquals(15, $config->assignment_weight);
        $this->assertEquals(40, $config->examination_weight);
    }

    /** @test */
    public function rejects_invalid_weight_total(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Total assessment weight must equal 100%');

        $data = [
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'assignment_weight' => 10,
            'class_test_weight' => 10,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 50, // Total = 90%
            'configured_by' => $this->superAdmin->id,
        ];

        $this->assessmentConfigService->configureAssessment($data);
    }

    /** @test */
    public function rejects_negative_weights(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Assessment weight cannot be negative');

        $data = [
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'assignment_weight' => -5,
            'class_test_weight' => 10,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 75,
            'configured_by' => $this->superAdmin->id,
        ];

        $this->assessmentConfigService->configureAssessment($data);
    }

    /** @test */
    public function can_update_assessment_configuration(): void
    {
        $config = AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'examination_weight' => 60,
        ]);

        $updated = $this->assessmentConfigService->updateConfiguration($config, [
            'assignment_weight' => 10,
            'class_test_weight' => 10,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 60,
        ]);

        $this->assertEquals(60, $updated->examination_weight);
        $this->assertEquals(100, $updated->getTotalWeight());
    }

    /** @test */
    public function can_delete_assessment_configuration(): void
    {
        $config = AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $deleted = $this->assessmentConfigService->deleteConfiguration($config);

        $this->assertTrue($deleted);
        $this->assertModelMissing($config);
    }

    /** @test */
    public function get_default_weights_returns_correct_values(): void
    {
        $weights = $this->assessmentConfigService->getDefaultWeights();

        $this->assertEquals(10, $weights['assignment_weight']);
        $this->assertEquals(10, $weights['class_test_weight']);
        $this->assertEquals(10, $weights['project_weight']);
        $this->assertEquals(10, $weights['mid_term_weight']);
        $this->assertEquals(60, $weights['examination_weight']);
        $this->assertEquals(100, array_sum($weights));
    }

    /** @test */
    public function detects_duplicate_configuration(): void
    {
        AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $hasDuplicate = $this->assessmentConfigService->hasDuplicateConfiguration(
            $this->subject->id,
            $this->session->id,
            $this->term->id
        );

        $this->assertTrue($hasDuplicate);
    }

    /** @test */
    public function configuring_duplicate_updates_existing(): void
    {
        $existing = AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'examination_weight' => 60,
        ]);

        $data = [
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'assignment_weight' => 15,
            'class_test_weight' => 15,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 50,
            'configured_by' => $this->superAdmin->id,
        ];

        $config = $this->assessmentConfigService->configureAssessment($data);

        $this->assertEquals($existing->id, $config->id);
        $this->assertEquals(50, $config->examination_weight);
        $this->assertEquals(15, $config->assignment_weight);
        
        // Should still have only 1 record
        $this->assertEquals(1, AssessmentConfiguration::where('subject_id', $this->subject->id)
            ->where('academic_session_id', $this->session->id)
            ->where('term_id', $this->term->id)
            ->count());
    }

    // -------------------------------------------------------------------------
    // Weight Calculation Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function getTotalWeight_calculates_correctly(): void
    {
        $config = AssessmentConfiguration::factory()->withWeights(15, 15, 20, 20, 30)->create();

        $this->assertEquals(100, $config->getTotalWeight());
    }

    /** @test */
    public function isValidWeight_returns_true_for_100_percent(): void
    {
        $config = AssessmentConfiguration::factory()->create();

        $this->assertTrue($config->isValidWeight());
        $this->assertEquals(100, $config->getTotalWeight());
    }

    /** @test */
    public function factory_default_weights_sum_to_100(): void
    {
        $config = AssessmentConfiguration::factory()->create();

        $this->assertEquals(10, $config->assignment_weight);
        $this->assertEquals(10, $config->class_test_weight);
        $this->assertEquals(10, $config->project_weight);
        $this->assertEquals(10, $config->mid_term_weight);
        $this->assertEquals(60, $config->examination_weight);
        $this->assertEquals(100, $config->getTotalWeight());
    }

    // -------------------------------------------------------------------------
    // Relationship Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function examination_has_schedules_relationship(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        ExaminationSchedule::factory()->count(3)->create([
            'examination_id' => $examination->id,
        ]);

        $this->assertCount(3, $examination->schedules);
    }

    /** @test */
    public function examination_schedule_belongs_to_examination(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $schedule = ExaminationSchedule::factory()->create([
            'examination_id' => $examination->id,
        ]);

        $this->assertInstanceOf(Examination::class, $schedule->examination);
        $this->assertEquals($examination->id, $schedule->examination->id);
    }

    /** @test */
    public function examination_schedule_belongs_to_subject(): void
    {
        $schedule = ExaminationSchedule::factory()->create([
            'subject_id' => $this->subject->id,
        ]);

        $this->assertInstanceOf(Subject::class, $schedule->subject);
        $this->assertEquals($this->subject->id, $schedule->subject->id);
    }

    /** @test */
    public function examination_schedule_belongs_to_class_arm(): void
    {
        $schedule = ExaminationSchedule::factory()->create([
            'class_arm_id' => $this->classArm->id,
        ]);

        $this->assertInstanceOf(ClassArm::class, $schedule->classArm);
        $this->assertEquals($this->classArm->id, $schedule->classArm->id);
    }

    /** @test */
    public function assessment_configuration_belongs_to_subject(): void
    {
        $config = AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
        ]);

        $this->assertInstanceOf(Subject::class, $config->subject);
        $this->assertEquals($this->subject->id, $config->subject->id);
    }

    /** @test */
    public function assessment_configuration_belongs_to_configured_by_user(): void
    {
        $config = AssessmentConfiguration::factory()->create([
            'configured_by' => $this->superAdmin->id,
        ]);

        $this->assertInstanceOf(User::class, $config->configuredBy);
        $this->assertEquals($this->superAdmin->id, $config->configuredBy->id);
    }

    // -------------------------------------------------------------------------
    // Database Constraint Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function examination_requires_unique_session_term_name_combination(): void
    {
        Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'First Term Exam',
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'First Term Exam',
        ]);
    }

    /** @test */
    public function can_retrieve_examination_schedules_for_examination(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        ExaminationSchedule::factory()->count(5)->create([
            'examination_id' => $examination->id,
        ]);

        $schedules = $this->examinationService->getExaminationSchedules($examination);

        $this->assertCount(5, $schedules);
    }

    /** @test */
    public function can_retrieve_class_arm_schedules(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        // Create schedules for this class arm
        ExaminationSchedule::factory()->count(3)->create([
            'examination_id' => $examination->id,
            'class_arm_id' => $this->classArm->id,
        ]);

        // Create another class arm for other schedules
        $schoolClass2 = SchoolClass::create(['name' => ClassName::JSS2]);
        $arm2 = Arm::create(['name' => ArmName::B]);
        $otherClassArm = ClassArm::create([
            'school_class_id' => $schoolClass2->id,
            'arm_id' => $arm2->id,
        ]);

        // Create schedules for other class arm
        ExaminationSchedule::factory()->count(2)->create([
            'examination_id' => $examination->id,
            'class_arm_id' => $otherClassArm->id,
        ]);

        $schedules = $this->examinationService->getClassArmSchedules(
            $this->classArm->id,
            $examination->id
        );

        $this->assertCount(3, $schedules);
    }

    /** @test */
    public function can_get_term_configurations(): void
    {
        AssessmentConfiguration::factory()->count(5)->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $configs = $this->assessmentConfigService->getTermConfigurations(
            $this->session->id,
            $this->term->id
        );

        $this->assertCount(5, $configs);
    }

    /** @test */
    public function can_get_specific_subject_configuration(): void
    {
        $config = AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $retrieved = $this->assessmentConfigService->getConfiguration(
            $this->subject->id,
            $this->session->id,
            $this->term->id
        );

        $this->assertNotNull($retrieved);
        $this->assertEquals($config->id, $retrieved->id);
    }
}
