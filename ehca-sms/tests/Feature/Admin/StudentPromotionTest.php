<?php

namespace Tests\Feature\Admin;

use App\Enums\ClassName;
use App\Enums\PromotionStatus;
use App\Enums\StudentStatus;
use App\Models\AcademicSession;
use App\Models\Arm;
use App\Models\ClassArm;
use App\Models\PromotionHistory;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentPromotionTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $principal;
    protected User $teacher;
    protected Student $student;
    protected AcademicSession $session;
    protected Term $term;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        $this->seed(\Database\Seeders\ClassArmSeeder::class);

        // Create users
        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('super_administrator');

        $this->principal = User::factory()->create();
        $this->principal->assignRole('principal');

        $this->teacher = User::factory()->create();
        $this->teacher->assignRole('teacher');

        // Create academic data
        $this->session = AcademicSession::factory()->create(['is_active' => true]);
        $this->term = Term::factory()->create([
            'academic_session_id' => $this->session->id,
            'is_active' => true
        ]);

        // Create student
        $this->student = Student::factory()->create([
            'status' => StudentStatus::Active,
        ]);
    }

    protected function createUniqueSession(): AcademicSession
    {
        static $counter = 2050;
        $year = $counter++;
        return AcademicSession::factory()->create(['label' => "{$year}/" . ($year + 1)]);
    }

    protected function assignStudentToClass(ClassName $className): ClassArm
    {
        $schoolClass = SchoolClass::where('name', $className->value)->firstOrFail();
        $arm = Arm::first();
        $classArm = ClassArm::where('school_class_id', $schoolClass->id)
            ->where('arm_id', $arm->id)
            ->firstOrFail();

        $this->student->classAssignments()->delete();
        $this->student->classAssignments()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'class_arm_id' => $classArm->id,
            'is_current' => true,
        ]);

        return $classArm;
    }

    /** @test */
    public function super_admin_can_promote_student()
    {
        $fromClassArm = $this->assignStudentToClass(ClassName::JSS1);
        
        $toClass = SchoolClass::where('name', ClassName::JSS2->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
                'remarks' => 'Excellent performance',
                'promotion_date' => now()->toDateString(),
            ]
        );

        $response->assertRedirect(route('admin.admissions.show', $this->student));
        $response->assertSessionHas('success');

        // Verify promotion history created
        $this->assertDatabaseHas('promotion_history', [
            'student_id' => $this->student->id,
            'from_class_arm_id' => $fromClassArm->id,
            'to_class_arm_id' => $toClassArm->id,
            'promotion_status' => PromotionStatus::Promoted->value,
        ]);
    }

    /** @test */
    public function principal_can_promote_student()
    {
        $this->assignStudentToClass(ClassName::JSS1);
        
        $toClass = SchoolClass::where('name', ClassName::JSS2->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->principal)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
            ]
        );

        $response->assertRedirect(route('admin.admissions.show', $this->student));
    }

    /** @test */
    public function teacher_cannot_promote_student()
    {
        $this->assignStudentToClass(ClassName::JSS1);
        
        $toClass = SchoolClass::where('name', ClassName::JSS2->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->teacher)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
            ]
        );

        $response->assertForbidden();
    }

    /** @test */
    public function can_promote_from_jss1_to_jss2()
    {
        $this->assignStudentToClass(ClassName::JSS1);
        
        $toClass = SchoolClass::where('name', ClassName::JSS2->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        
        $this->student->refresh();
        $this->assertEquals($toClassArm->id, $this->student->currentClassAssignment->class_arm_id);
    }

    /** @test */
    public function can_promote_from_jss2_to_jss3()
    {
        $this->assignStudentToClass(ClassName::JSS2);
        
        $toClass = SchoolClass::where('name', ClassName::JSS3->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }

    /** @test */
    public function can_graduate_jss3_student()
    {
        $fromClassArm = $this->assignStudentToClass(ClassName::JSS3);
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $fromClassArm->id, // Same class for graduation
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Graduated->value,
                'remarks' => 'Completed all requirements',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        // Verify student status updated to Graduated
        $this->student->refresh();
        $this->assertEquals(StudentStatus::Graduated, $this->student->status);
    }

    /** @test */
    public function cannot_promote_beyond_jss3()
    {
        $fromClassArm = $this->assignStudentToClass(ClassName::JSS3);
        $newSession = $this->createUniqueSession();

        // Try to promote JSS3 to another class (should fail)
        $toClass = SchoolClass::where('name', ClassName::JSS1->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('promotion');
    }

    /** @test */
    public function cannot_promote_withdrawn_student()
    {
        $this->assignStudentToClass(ClassName::JSS1);
        $this->student->update(['status' => StudentStatus::Withdrawn]);
        
        $toClass = SchoolClass::where('name', ClassName::JSS2->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('promotion');
    }

    /** @test */
    public function cannot_promote_graduated_student()
    {
        $this->assignStudentToClass(ClassName::JSS3);
        $this->student->update(['status' => StudentStatus::Graduated]);
        
        $toClassArm = $this->student->currentClassAssignment->class_arm_id;
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Graduated->value,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('promotion');
    }

    /** @test */
    public function cannot_graduate_non_jss3_student()
    {
        $fromClassArm = $this->assignStudentToClass(ClassName::JSS2);
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $fromClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Graduated->value,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('promotion');
    }

    /** @test */
    public function repeated_student_stays_in_same_class()
    {
        $fromClassArm = $this->assignStudentToClass(ClassName::JSS2);
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $fromClassArm->id, // Same class
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Repeated->value,
                'remarks' => 'Needs to repeat',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->student->refresh();
        $this->assertEquals($fromClassArm->id, $this->student->currentClassAssignment->class_arm_id);
    }

    /** @test */
    public function promotion_must_advance_to_higher_class()
    {
        $this->assignStudentToClass(ClassName::JSS2);
        
        // Try to "promote" backward to JSS1
        $toClass = SchoolClass::where('name', ClassName::JSS1->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('promotion');
    }

    /** @test */
    public function promotion_is_recorded_in_history()
    {
        $fromClassArm = $this->assignStudentToClass(ClassName::JSS1);
        
        $toClass = SchoolClass::where('name', ClassName::JSS2->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();
        $newSession = $this->createUniqueSession();

        $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
                'remarks' => 'Good performance',
                'promotion_date' => '2026-06-01',
            ]
        );

        $history = PromotionHistory::where('student_id', $this->student->id)->first();
        
        $this->assertNotNull($history);
        $this->assertEquals($fromClassArm->id, $history->from_class_arm_id);
        $this->assertEquals($toClassArm->id, $history->to_class_arm_id);
        $this->assertEquals(PromotionStatus::Promoted, $history->promotion_status);
        $this->assertEquals('Good performance', $history->remarks);
        $this->assertEquals('2026-06-01', $history->promotion_date->toDateString());
        $this->assertEquals($this->superAdmin->id, $history->promoted_by);
    }

    /** @test */
    public function promotion_is_audited()
    {
        $this->assignStudentToClass(ClassName::JSS1);
        
        $toClass = SchoolClass::where('name', ClassName::JSS2->value)->firstOrFail();
        $toClassArm = ClassArm::where('school_class_id', $toClass->id)->first();
        $newSession = $this->createUniqueSession();

        $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $toClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Promoted->value,
            ]
        );

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->superAdmin->id,
            'action' => 'student_promoted',
            'model_type' => Student::class,
            'model_id' => $this->student->id,
        ]);
    }

    /** @test */
    public function graduation_updates_student_status()
    {
        $fromClassArm = $this->assignStudentToClass(ClassName::JSS3);
        $newSession = $this->createUniqueSession();

        $this->actingAs($this->superAdmin)->post(
            route('admin.students.promote.store', $this->student),
            [
                'to_class_arm_id' => $fromClassArm->id,
                'academic_session_id' => $newSession->id,
                'promotion_status' => PromotionStatus::Graduated->value,
            ]
        );

        $this->student->refresh();
        $this->assertEquals(StudentStatus::Graduated, $this->student->status);
        
        // Verify current assignment is marked as not current
        $this->assertNull($this->student->currentClassAssignment);
    }
}
