<?php

namespace Tests\Feature\Admin;

use App\Enums\StudentStatus;
use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\Student;
use App\Models\StudentTransferHistory;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTransferTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $principal;
    protected User $teacher;
    protected Student $student;
    protected AcademicSession $session;
    protected Term $term;
    protected ClassArm $fromClassArm;
    protected ClassArm $toClassArm;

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

        $this->fromClassArm = ClassArm::first();
        $this->toClassArm = ClassArm::skip(1)->first();

        // Create student with current assignment
        $this->student = Student::factory()->create([
            'status' => StudentStatus::Active,
        ]);

        $this->student->classAssignments()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'class_arm_id' => $this->fromClassArm->id,
            'is_current' => true,
        ]);
    }

    /** @test */
    public function super_admin_can_transfer_student_to_new_class()
    {
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
                'transfer_reason' => 'Better academic fit',
                'transfer_date' => now()->toDateString(),
            ]
        );

        $response->assertRedirect(route('admin.admissions.show', $this->student));
        $response->assertSessionHas('success');

        // Verify transfer history created
        $this->assertDatabaseHas('student_transfer_history', [
            'student_id' => $this->student->id,
            'old_class_arm_id' => $this->fromClassArm->id,
            'new_class_arm_id' => $this->toClassArm->id,
            'new_session_id' => $newSession->id,
            'transfer_reason' => 'Better academic fit',
        ]);

        // Verify new class assignment created
        $this->student->refresh();
        $this->assertEquals($this->toClassArm->id, $this->student->currentClassAssignment->class_arm_id);
        $this->assertEquals($newSession->id, $this->student->currentClassAssignment->academic_session_id);
    }

    /** @test */
    public function principal_can_transfer_student()
    {
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->principal)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
                'transfer_reason' => 'Administrative transfer',
            ]
        );

        $response->assertRedirect(route('admin.admissions.show', $this->student));
        $this->assertDatabaseHas('student_transfer_history', [
            'student_id' => $this->student->id,
        ]);
    }

    /** @test */
    public function teacher_cannot_transfer_student()
    {
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->teacher)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
            ]
        );

        $response->assertForbidden();
    }

    /** @test */
    public function cannot_transfer_withdrawn_student()
    {
        $this->student->update(['status' => StudentStatus::Withdrawn]);
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('transfer');
        $this->assertDatabaseMissing('student_transfer_history', [
            'student_id' => $this->student->id,
        ]);
    }

    /** @test */
    public function cannot_transfer_graduated_student()
    {
        $this->student->update(['status' => StudentStatus::Graduated]);
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('transfer');
    }

    /** @test */
    public function cannot_transfer_already_transferred_student()
    {
        $this->student->update(['status' => StudentStatus::Transferred]);
        $newSession = $this->createUniqueSession();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('transfer');
    }

    /** @test */
    public function transfer_is_recorded_in_history()
    {
        $newSession = $this->createUniqueSession();

        $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
                'transfer_reason' => 'Test transfer',
                'transfer_date' => '2026-01-15',
            ]
        );

        $history = StudentTransferHistory::where('student_id', $this->student->id)->first();
        
        $this->assertNotNull($history);
        $this->assertEquals($this->toClassArm->id, $history->new_class_arm_id);
        $this->assertEquals($newSession->id, $history->new_session_id);
        $this->assertEquals('Test transfer', $history->transfer_reason);
        $this->assertEquals('2026-01-15', $history->transfer_date->toDateString());
        $this->assertEquals($this->superAdmin->id, $history->transferred_by);
    }

    /** @test */
    public function transfer_is_audited()
    {
        $newSession = $this->createUniqueSession();

        $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
            ]
        );

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->superAdmin->id,
            'action' => 'student_transferred',
            'model_type' => Student::class,
            'model_id' => $this->student->id,
        ]);
    }

    /** @test */
    public function transfer_creates_new_class_assignment()
    {
        $newSession = $this->createUniqueSession();
        $oldAssignmentCount = $this->student->classAssignments()->count();

        $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
            ]
        );

        $this->student->refresh();
        $this->assertEquals($oldAssignmentCount + 1, $this->student->classAssignments()->count());
        
        $newAssignment = $this->student->classAssignments()->where('is_current', true)->first();
        $this->assertEquals($this->toClassArm->id, $newAssignment->class_arm_id);
        $this->assertEquals($newSession->id, $newAssignment->academic_session_id);
    }

    /** @test */
    public function transfer_marks_old_assignment_as_not_current()
    {
        $newSession = $this->createUniqueSession();
        $oldAssignmentId = $this->student->currentClassAssignment->id;

        $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
                'new_session_id' => $newSession->id,
            ]
        );

        $oldAssignment = $this->student->classAssignments()->find($oldAssignmentId);
        $this->assertFalse($oldAssignment->is_current);
    }

    /** @test */
    public function new_class_arm_id_is_required()
    {
        $newSession = AcademicSession::factory()->create();

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_session_id' => $newSession->id,
            ]
        );

        $response->assertSessionHasErrors('new_class_arm_id');
    }

    /** @test */
    public function new_session_id_is_required()
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.students.transfer.store', $this->student),
            [
                'new_class_arm_id' => $this->toClassArm->id,
            ]
        );

        $response->assertSessionHasErrors('new_session_id');
    }

    protected function createUniqueSession(): AcademicSession
    {
        static $counter = 2050;
        $label = sprintf('%d/%d', $counter, $counter + 1);
        $counter++;
        
        return AcademicSession::factory()->create([
            'label' => $label,
            'is_active' => false,
        ]);
    }
}
