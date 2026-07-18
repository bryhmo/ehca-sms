<?php

namespace Tests\Feature\Academic;

use App\Enums\ArmName;
use App\Enums\AttendanceStatus;
use App\Enums\ClassName;
use App\Models\AcademicSession;
use App\Models\Arm;
use App\Models\AttendanceRecord;
use App\Models\ClassArm;
use App\Models\Department;
use App\Models\SchoolClass;
use App\Models\StaffProfile;
use App\Models\Student;
use App\Models\StudentClassAssignment;
use App\Models\Term;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $principal;
    protected User $vpAcademics;
    protected User $teacher;
    protected User $parent;
    protected AcademicSession $session;
    protected Term $term;
    protected ClassArm $classArm;
    protected Student $student;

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

        $this->parent = User::factory()->create();
        $this->parent->assignRole('parent');

        // Create academic structures
        $this->session = AcademicSession::factory()->create(['is_active' => true]);
        $this->term = Term::factory()->create([
            'academic_session_id' => $this->session->id,
            'is_active'           => true,
        ]);
        
        $department = Department::factory()->create();
        $staffProfile = StaffProfile::factory()->for($this->teacher)->create([
            'department_id' => $department->id,
        ]);

        // Create minimal SchoolClass, Arm, and ClassArm directly (avoid slow seeder)
        $schoolClass = SchoolClass::firstOrCreate(['name' => ClassName::JSS1]);
        $arm = Arm::firstOrCreate(['name' => ArmName::A]);
        $this->classArm = ClassArm::firstOrCreate([
            'school_class_id' => $schoolClass->id,
            'arm_id'          => $arm->id,
        ]);

        // Assign teacher to this class arm
        \App\Models\ClassArmTeacher::create([
            'class_arm_id'        => $this->classArm->id,
            'teacher_user_id'     => $this->teacher->id,
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
        ]);

        $this->student = Student::factory()->create(['status' => 'Active']);
        
        StudentClassAssignment::factory()->create([
            'student_id'          => $this->student->id,
            'class_arm_id'        => $this->classArm->id,
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'is_current'          => true,
        ]);
    }

    // -------------------------------------------------------------------------
    // Authorization Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_view_attendance_index(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('academic.attendance.index'));

        $response->assertOk();
    }

    /** @test */
    public function principal_can_view_attendance_index(): void
    {
        $response = $this->actingAs($this->principal)
            ->get(route('academic.attendance.index'));

        $response->assertOk();
    }

    /** @test */
    public function vp_academics_can_view_attendance_index(): void
    {
        $response = $this->actingAs($this->vpAcademics)
            ->get(route('academic.attendance.index'));

        $response->assertOk();
    }

    /** @test */
    public function teacher_can_view_attendance_index(): void
    {
        $response = $this->actingAs($this->teacher)
            ->get(route('academic.attendance.index'));

        $response->assertOk();
    }

    /** @test */
    public function parent_cannot_view_attendance_index(): void
    {
        $response = $this->actingAs($this->parent)
            ->get(route('academic.attendance.index'));

        $response->assertForbidden();
    }

    // -------------------------------------------------------------------------
    // Bulk Attendance Entry Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function teacher_can_mark_attendance_for_assigned_class(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Present->value,
            ],
        ];

        $response = $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('attendance_records', [
            'student_id'          => $this->student->id,
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'status'              => AttendanceStatus::Present->value,
            'recorded_by'         => $this->teacher->id,
        ]);
    }

    /** @test */
    public function teacher_cannot_mark_attendance_for_unassigned_class(): void
    {
        // Create another class arm not assigned to this teacher
        $otherSchoolClass = SchoolClass::create(['name' => ClassName::JSS2]);
        $otherArm = Arm::create(['name' => ArmName::B]);
        $otherClassArm = ClassArm::create([
            'school_class_id' => $otherSchoolClass->id,
            'arm_id'          => $otherArm->id,
            'teacher_id'      => null, // Not assigned to our teacher
        ]);

        $otherStudent = Student::factory()->create();
        StudentClassAssignment::factory()->create([
            'student_id'          => $otherStudent->id,
            'class_arm_id'        => $otherClassArm->id,
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'is_current'          => true,
        ]);

        $attendanceData = [
            'class_arm_id'        => $otherClassArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $otherStudent->id => AttendanceStatus::Present->value,
            ],
        ];

        $response = $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $response->assertForbidden();
    }

    /** @test */
    public function super_admin_can_mark_attendance_for_any_class(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Absent->value,
            ],
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    // -------------------------------------------------------------------------
    // Duplicate Prevention Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function duplicate_attendance_updates_existing_record(): void
    {
        // Create initial attendance
        AttendanceRecord::factory()->create([
            'student_id'          => $this->student->id,
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'status'              => AttendanceStatus::Absent,
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'recorded_by'         => $this->teacher->id,
        ]);

        // Try to mark attendance again
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Present->value,
            ],
        ];

        $response = $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Should still have only 1 record, but status updated
        $this->assertEquals(1, AttendanceRecord::where('student_id', $this->student->id)
            ->whereDate('date', now()->toDateString())
            ->count());

        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $this->student->id,
            'date'       => now()->toDateString(),
            'status'     => AttendanceStatus::Present->value,
        ]);
    }

    // -------------------------------------------------------------------------
    // Validation Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function date_is_required(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Present->value,
            ],
        ];

        $response = $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $response->assertSessionHasErrors('date');
    }

    /** @test */
    public function date_cannot_be_in_future(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->addDay()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Present->value,
            ],
        ];

        $response = $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $response->assertSessionHasErrors('date');
    }

    /** @test */
    public function class_arm_id_is_required(): void
    {
        $attendanceData = [
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Present->value,
            ],
        ];

        $response = $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $response->assertSessionHasErrors('class_arm_id');
    }

    /** @test */
    public function status_must_be_valid_attendance_status(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => 'InvalidStatus',
            ],
        ];

        $response = $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $response->assertSessionHasErrors('attendance.'.$this->student->id);
    }

    // -------------------------------------------------------------------------
    // Attendance Statistics Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_view_class_attendance_statistics(): void
    {
        // Create some attendance records
        AttendanceRecord::factory()->create([
            'student_id'   => $this->student->id,
            'class_arm_id' => $this->classArm->id,
            'date'         => now()->subDays(2),
            'status'       => AttendanceStatus::Present,
        ]);

        AttendanceRecord::factory()->create([
            'student_id'   => $this->student->id,
            'class_arm_id' => $this->classArm->id,
            'date'         => now()->subDays(1),
            'status'       => AttendanceStatus::Absent,
        ]);

        $response = $this->actingAs($this->teacher)
            ->get(route('academic.attendance.class-stats', $this->classArm));

        $response->assertOk();
        $response->assertViewHas('statistics');
        $response->assertViewHas('classStats');
    }

    /** @test */
    public function can_view_student_attendance_history(): void
    {
        // Create attendance records
        AttendanceRecord::factory()->count(5)->create([
            'student_id' => $this->student->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->get(route('academic.attendance.student-history', $this->student));

        $response->assertOk();
        $response->assertViewHas('attendanceRecords');
        $response->assertViewHas('statistics');
    }

    /** @test */
    public function parent_can_view_linked_child_attendance_history(): void
    {
        // Link student to parent
        $this->student->parentAccounts()->create([
            'user_id'      => $this->parent->id,
            'relationship' => 'Father',
        ]);

        // Create attendance records
        AttendanceRecord::factory()->count(3)->create([
            'student_id' => $this->student->id,
        ]);

        $response = $this->actingAs($this->parent)
            ->get(route('parent.children.attendance', $this->student));

        $response->assertOk();
    }

    /** @test */
    public function parent_cannot_view_unlinked_child_attendance_history(): void
    {
        // Don't link student to parent

        $response = $this->actingAs($this->parent)
            ->get(route('parent.children.attendance', $this->student));

        $response->assertForbidden();
    }

    // -------------------------------------------------------------------------
    // Delete Attendance Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_delete_attendance_record(): void
    {
        $record = AttendanceRecord::factory()->create([
            'student_id'   => $this->student->id,
            'class_arm_id' => $this->classArm->id,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->delete(route('academic.attendance.destroy', $record));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertModelMissing($record);
    }

    /** @test */
    public function principal_can_delete_attendance_record(): void
    {
        $record = AttendanceRecord::factory()->create([
            'student_id'   => $this->student->id,
            'class_arm_id' => $this->classArm->id,
        ]);

        $response = $this->actingAs($this->principal)
            ->delete(route('academic.attendance.destroy', $record));

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    /** @test */
    public function teacher_cannot_delete_attendance_record(): void
    {
        $record = AttendanceRecord::factory()->create([
            'student_id'   => $this->student->id,
            'class_arm_id' => $this->classArm->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->delete(route('academic.attendance.destroy', $record));

        $response->assertForbidden();
        $this->assertModelExists($record);
    }

    // -------------------------------------------------------------------------
    // Attendance Status Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_mark_student_as_present(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Present->value,
            ],
        ];

        $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $this->student->id,
            'status'     => AttendanceStatus::Present->value,
        ]);
    }

    /** @test */
    public function can_mark_student_as_absent(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Absent->value,
            ],
        ];

        $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $this->student->id,
            'status'     => AttendanceStatus::Absent->value,
        ]);
    }

    /** @test */
    public function can_mark_student_as_late(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Late->value,
            ],
        ];

        $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $this->student->id,
            'status'     => AttendanceStatus::Late->value,
        ]);
    }

    /** @test */
    public function can_mark_student_as_excused(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Excused->value,
            ],
        ];

        $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $this->student->id,
            'status'     => AttendanceStatus::Excused->value,
        ]);
    }

    // -------------------------------------------------------------------------
    // Audit Logging Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function attendance_creation_is_audited(): void
    {
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Present->value,
            ],
        ];

        $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $this->assertDatabaseHas('audit_logs', [
            'user_id'    => $this->teacher->id,
            'model_type' => 'App\\Models\\AttendanceRecord',
            'action'     => 'create',
        ]);
    }

    /** @test */
    public function attendance_update_is_audited(): void
    {
        // Create initial record
        AttendanceRecord::factory()->create([
            'student_id'          => $this->student->id,
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'status'              => AttendanceStatus::Absent,
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
        ]);

        // Update it
        $attendanceData = [
            'class_arm_id'        => $this->classArm->id,
            'date'                => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'term_id'             => $this->term->id,
            'attendance'          => [
                $this->student->id => AttendanceStatus::Present->value,
            ],
        ];

        $this->actingAs($this->teacher)
            ->post(route('academic.attendance.bulk'), $attendanceData);

        $this->assertDatabaseHas('audit_logs', [
            'user_id'    => $this->teacher->id,
            'model_type' => 'App\\Models\\AttendanceRecord',
            'action'     => 'update',
        ]);
    }

    /** @test */
    public function attendance_deletion_is_audited(): void
    {
        $record = AttendanceRecord::factory()->create([
            'student_id'   => $this->student->id,
            'class_arm_id' => $this->classArm->id,
        ]);

        $this->actingAs($this->superAdmin)
            ->delete(route('academic.attendance.destroy', $record));

        $this->assertDatabaseHas('audit_logs', [
            'user_id'    => $this->superAdmin->id,
            'model_type' => 'App\\Models\\AttendanceRecord',
            'action'     => 'delete',
        ]);
    }
}
