<?php

namespace Tests\Feature\Admin;

use App\Enums\StudentStatus;
use App\Enums\UserRole;
use App\Models\AcademicSession;
use App\Models\AuditLog;
use App\Models\ClassArm;
use App\Models\Student;
use App\Models\StudentStatusHistory;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentStatusManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $principal;
    protected User $teacher;
    protected Student $student;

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

        // Create student
        $session = AcademicSession::factory()->create(['is_active' => true]);
        $term = Term::factory()->create(['academic_session_id' => $session->id, 'is_active' => true]);
        $classArm = ClassArm::factory()->create();

        $this->student = Student::factory()->create([
            'status' => StudentStatus::Active,
        ]);

        $this->student->classAssignments()->create([
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'is_current' => true,
        ]);
    }

    /** @test */
    public function super_admin_can_change_student_status_from_active_to_suspended()
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Suspended->value,
                'reason' => 'Disciplinary action',
                'effective_date' => now()->toDateString(),
            ]
        );

        $response->assertRedirect(route('admin.admissions.show', $this->student));
        $response->assertSessionHas('success');

        $this->student->refresh();
        $this->assertEquals(StudentStatus::Suspended, $this->student->status);
    }

    /** @test */
    public function status_change_is_recorded_in_history()
    {
        $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Suspended->value,
                'reason' => 'Disciplinary action',
                'effective_date' => now()->toDateString(),
            ]
        );

        $this->assertDatabaseHas('student_status_history', [
            'student_id' => $this->student->id,
            'old_status' => StudentStatus::Active->value,
            'new_status' => StudentStatus::Suspended->value,
            'reason' => 'Disciplinary action',
            'changed_by' => $this->superAdmin->id,
        ]);
    }

    /** @test */
    public function status_change_is_audited()
    {
        $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Graduated->value,
                'reason' => 'Completed all requirements',
            ]
        );

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->superAdmin->id,
            'action' => 'student_status_changed',
            'model_type' => Student::class,
            'model_id' => $this->student->id,
        ]);
    }


    /** @test */
    public function principal_can_change_student_status()
    {
        $response = $this->actingAs($this->principal)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Transferred->value,
                'reason' => 'Transferred to another school',
            ]
        );

        $response->assertRedirect(route('admin.admissions.show', $this->student));
        $this->student->refresh();
        $this->assertEquals(StudentStatus::Transferred, $this->student->status);
    }

    /** @test */
    public function teacher_cannot_change_student_status()
    {
        $response = $this->actingAs($this->teacher)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Suspended->value,
                'reason' => 'Unauthorized attempt',
            ]
        );

        $response->assertForbidden();
        $this->student->refresh();
        $this->assertEquals(StudentStatus::Active, $this->student->status);
    }

    /** @test */
    public function cannot_transition_from_active_to_active()
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Active->value,
                'reason' => 'Same status',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('status');
    }

    /** @test */
    public function cannot_transition_from_withdrawn_to_active()
    {
        $this->student->update(['status' => StudentStatus::Withdrawn]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Active->value,
                'reason' => 'Invalid transition',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('status');
        $this->student->refresh();
        $this->assertEquals(StudentStatus::Withdrawn, $this->student->status);
    }


    /** @test */
    public function cannot_transition_from_graduated_to_any_status()
    {
        $this->student->update(['status' => StudentStatus::Graduated]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Active->value,
                'reason' => 'Invalid transition',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('status');
        $this->student->refresh();
        $this->assertEquals(StudentStatus::Graduated, $this->student->status);
    }

    /** @test */
    public function can_transition_from_suspended_to_active()
    {
        $this->student->update(['status' => StudentStatus::Suspended]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Active->value,
                'reason' => 'Suspension lifted',
            ]
        );

        $response->assertRedirect(route('admin.admissions.show', $this->student));
        $this->student->refresh();
        $this->assertEquals(StudentStatus::Active, $this->student->status);
    }

    /** @test */
    public function can_transition_from_suspended_to_withdrawn()
    {
        $this->student->update(['status' => StudentStatus::Suspended]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Withdrawn->value,
                'reason' => 'Parent requested withdrawal',
            ]
        );

        $response->assertRedirect(route('admin.admissions.show', $this->student));
        $this->student->refresh();
        $this->assertEquals(StudentStatus::Withdrawn, $this->student->status);
    }

    /** @test */
    public function status_change_requires_valid_status_value()
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => 'InvalidStatus',
                'reason' => 'Testing validation',
            ]
        );

        $response->assertSessionHasErrors('status');
        $this->student->refresh();
        $this->assertEquals(StudentStatus::Active, $this->student->status);
    }

    /** @test */
    public function effective_date_defaults_to_today_if_not_provided()
    {
        $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Graduated->value,
                'reason' => 'Graduation ceremony',
            ]
        );

        $history = StudentStatusHistory::where('student_id', $this->student->id)->latest()->first();
        $this->assertEquals(now()->toDateString(), $history->effective_date->toDateString());
    }

    /** @test */
    public function can_set_custom_effective_date()
    {
        $effectiveDate = now()->addDays(7)->toDateString();

        $this->actingAs($this->superAdmin)->post(
            route('admin.admissions.change-status', $this->student),
            [
                'status' => StudentStatus::Graduated->value,
                'reason' => 'Future graduation',
                'effective_date' => $effectiveDate,
            ]
        );

        $history = StudentStatusHistory::where('student_id', $this->student->id)->latest()->first();
        $this->assertEquals($effectiveDate, $history->effective_date->toDateString());
    }
}
