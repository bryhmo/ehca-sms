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
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExaminationUITest extends TestCase
{
    use RefreshDatabase;

    protected User $vpAcademics;
    protected User $teacher;
    protected AcademicSession $session;
    protected Term $term;
    protected Subject $subject;
    protected ClassArm $classArm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->vpAcademics = User::factory()->vpAcademics()->create();

        $this->teacher = User::factory()->teacher()->create();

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
    }

    // -------------------------------------------------------------------------
    // Examination Index Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function vp_academics_can_view_examinations_index(): void
    {
        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.examinations.index'));

        $response->assertStatus(200);
        $response->assertViewIs('academic.examinations.index');
        $response->assertViewHas('examinations');
    }

    /** @test */
    public function teacher_cannot_access_examinations_index(): void
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('academic.examinations.index'));

        $response->assertStatus(403);
    }

    /** @test */
    public function examinations_index_displays_all_examinations(): void
    {
        Examination::factory()->count(3)->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.examinations.index'));

        $response->assertStatus(200);
        $response->assertViewHas('examinations', function ($examinations) {
            return $examinations->count() === 3;
        });
    }

    /** @test */
    public function examinations_index_can_filter_by_session(): void
    {
        $otherSession = AcademicSession::factory()->create();

        Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'First Exam',
        ]);

        Examination::factory()->create([
            'academic_session_id' => $otherSession->id,
            'term_id' => $this->term->id,
            'name' => 'Second Exam',
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.examinations.index', ['session_id' => $this->session->id]));

        $response->assertStatus(200);
        $response->assertSee('First Exam');
        $response->assertDontSee('Second Exam');
    }

    /** @test */
    public function examinations_index_can_filter_by_status(): void
    {
        Examination::factory()->published()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'Published Exam',
        ]);

        Examination::factory()->unpublished()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'Unpublished Exam',
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.examinations.index', ['status' => 'published']));

        $response->assertStatus(200);
        $response->assertSee('Published Exam');
        $response->assertDontSee('Unpublished Exam');
    }

    // -------------------------------------------------------------------------
    // Examination Create Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function vp_academics_can_view_create_examination_form(): void
    {
        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.examinations.create'));

        $response->assertStatus(200);
        $response->assertViewIs('academic.examinations.create');
        $response->assertViewHas(['sessions', 'terms']);
    }

    /** @test */
    public function vp_academics_can_create_examination(): void
    {
        $this->actingAs($this->vpAcademics);

        $data = [
            'session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'First Term Examination',
            'description' => 'End of term examination',
        ];

        $response = $this->post(route('academic.examinations.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('examinations', [
            'name' => 'First Term Examination',
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);
    }

    /** @test */
    public function examination_creation_validates_required_fields(): void
    {
        $this->actingAs($this->vpAcademics);

        $response = $this->post(route('academic.examinations.store'), []);

        $response->assertSessionHasErrors(['session_id', 'term_id', 'name']);
    }

    // -------------------------------------------------------------------------
    // Examination Show Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function vp_academics_can_view_examination_details(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.examinations.show', $examination));

        $response->assertStatus(200);
        $response->assertViewIs('academic.examinations.show');
        $response->assertViewHas('examination');
    }

    /** @test */
    public function examination_details_displays_schedules(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        ExaminationSchedule::factory()->count(3)->create([
            'examination_id' => $examination->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.examinations.show', $examination));

        $response->assertStatus(200);
        $response->assertViewHas('examination', function ($exam) {
            return $exam->schedules->count() === 3;
        });
    }

    // -------------------------------------------------------------------------
    // Examination Edit Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function vp_academics_can_view_edit_examination_form(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.examinations.edit', $examination));

        $response->assertStatus(200);
        $response->assertViewIs('academic.examinations.edit');
        $response->assertViewHas('examination');
    }

    /** @test */
    public function vp_academics_can_update_examination(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'Original Name',
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->put(route('academic.examinations.update', $examination), [
            'name' => 'Updated Name',
            'description' => 'Updated description',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('examinations', [
            'id' => $examination->id,
            'name' => 'Updated Name',
        ]);
    }

    // -------------------------------------------------------------------------
    // Examination Delete Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function vp_academics_can_delete_examination(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->delete(route('academic.examinations.destroy', $examination));

        $response->assertRedirect();
        $this->assertModelMissing($examination);
    }

    // -------------------------------------------------------------------------
    // Examination Publish/Unpublish Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function vp_academics_can_publish_examination(): void
    {
        $examination = Examination::factory()->unpublished()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->post(route('academic.examinations.publish', $examination));

        $response->assertRedirect();
        $this->assertDatabaseHas('examinations', [
            'id' => $examination->id,
            'is_published' => true,
        ]);
    }

    /** @test */
    public function vp_academics_can_unpublish_examination(): void
    {
        $examination = Examination::factory()->published()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->post(route('academic.examinations.unpublish', $examination));

        $response->assertRedirect();
        $this->assertDatabaseHas('examinations', [
            'id' => $examination->id,
            'is_published' => false,
        ]);
    }

    // -------------------------------------------------------------------------
    // Examination Schedule Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function vp_academics_can_add_examination_schedule(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $data = [
            'subject_id' => $this->subject->id,
            'class_arm_id' => $this->classArm->id,
            'exam_date' => now()->addWeek()->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '11:00',
        ];

        $response = $this->post(route('academic.examinations.schedules.store', $examination), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('examination_schedules', [
            'examination_id' => $examination->id,
            'subject_id' => $this->subject->id,
            'class_arm_id' => $this->classArm->id,
        ]);
    }

    /** @test */
    public function vp_academics_can_update_examination_schedule(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $schedule = ExaminationSchedule::factory()->create([
            'examination_id' => $examination->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $data = [
            'exam_date' => now()->addDays(10)->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '12:00',
        ];

        $response = $this->put(route('academic.examinations.schedules.update', [$examination, $schedule]), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('examination_schedules', [
            'id' => $schedule->id,
            'start_time' => '10:00:00',
        ]);
    }

    /** @test */
    public function vp_academics_can_delete_examination_schedule(): void
    {
        $examination = Examination::factory()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $schedule = ExaminationSchedule::factory()->create([
            'examination_id' => $examination->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->delete(route('academic.examinations.schedules.destroy', [$examination, $schedule]));

        $response->assertRedirect();
        $this->assertModelMissing($schedule);
    }

    // -------------------------------------------------------------------------
    // Assessment Configuration Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function vp_academics_can_view_assessment_configurations_index(): void
    {
        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.assessment-configurations.index'));

        $response->assertStatus(200);
        $response->assertViewIs('academic.assessment-configurations.index');
        $response->assertViewHas('configurations');
    }

    /** @test */
    public function vp_academics_can_view_create_assessment_configuration_form(): void
    {
        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.assessment-configurations.create'));

        $response->assertStatus(200);
        $response->assertViewIs('academic.assessment-configurations.create');
        $response->assertViewHas(['subjects', 'sessions', 'terms']);
    }

    /** @test */
    public function vp_academics_can_create_assessment_configuration(): void
    {
        $this->actingAs($this->vpAcademics);

        $data = [
            'subject_id' => $this->subject->id,
            'session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'assignment_weight' => 10,
            'class_test_weight' => 10,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 60,
        ];

        $response = $this->post(route('academic.assessment-configurations.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('assessment_configurations', [
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);
    }

    /** @test */
    public function assessment_configuration_validates_weight_total(): void
    {
        $this->actingAs($this->vpAcademics);

        $data = [
            'subject_id' => $this->subject->id,
            'session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'assignment_weight' => 10,
            'class_test_weight' => 10,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 50, // Total = 90%
        ];

        $response = $this->post(route('academic.assessment-configurations.store'), $data);

        $response->assertSessionHasErrors();
    }

    /** @test */
    public function vp_academics_can_view_edit_assessment_configuration_form(): void
    {
        $config = AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('academic.assessment-configurations.edit', $config));

        $response->assertStatus(200);
        $response->assertViewIs('academic.assessment-configurations.edit');
        $response->assertViewHas('assessmentConfiguration');
    }

    /** @test */
    public function vp_academics_can_update_assessment_configuration(): void
    {
        $config = AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'examination_weight' => 60,
        ]);

        $this->actingAs($this->vpAcademics);

        $data = [
            'assignment_weight' => 15,
            'class_test_weight' => 15,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 50,
        ];

        $response = $this->put(route('academic.assessment-configurations.update', $config), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('assessment_configurations', [
            'id' => $config->id,
            'examination_weight' => 50,
        ]);
    }

    /** @test */
    public function vp_academics_can_delete_assessment_configuration(): void
    {
        $config = AssessmentConfiguration::factory()->create([
            'subject_id' => $this->subject->id,
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->delete(route('academic.assessment-configurations.destroy', $config));

        $response->assertRedirect();
        $this->assertModelMissing($config);
    }

    // -------------------------------------------------------------------------
    // Integration Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function complete_examination_workflow_from_creation_to_scheduling(): void
    {
        $this->actingAs($this->vpAcademics);

        // Create examination
        $response = $this->post(route('academic.examinations.store'), [
            'session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'name' => 'Mid-Term Examination',
            'description' => 'Mid-term test',
        ]);

        $examination = Examination::where('name', 'Mid-Term Examination')->first();
        $this->assertNotNull($examination);

        // Add schedule
        $response = $this->post(route('academic.examinations.schedules.store', $examination), [
            'subject_id' => $this->subject->id,
            'class_arm_id' => $this->classArm->id,
            'exam_date' => now()->addWeek()->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);

        $this->assertDatabaseHas('examination_schedules', [
            'examination_id' => $examination->id,
        ]);

        // Publish examination
        $response = $this->post(route('academic.examinations.publish', $examination));

        $this->assertDatabaseHas('examinations', [
            'id' => $examination->id,
            'is_published' => true,
        ]);
    }

    /** @test */
    public function dashboard_displays_examination_metrics(): void
    {
        Examination::factory()->count(2)->published()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        Examination::factory()->unpublished()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
        ]);

        $this->actingAs($this->vpAcademics);

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('examinationStats');
    }
}
