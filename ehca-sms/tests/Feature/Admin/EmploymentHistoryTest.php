<?php

namespace Tests\Feature\Admin;

use App\Enums\EmploymentType;
use App\Models\Department;
use App\Models\EmploymentHistory;
use App\Models\StaffProfile;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmploymentHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $principal;
    protected User $vpAcademics;
    protected User $teacher;
    protected StaffProfile $staffProfile;
    protected Department $department;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed roles and permissions
        $this->seed(RolesAndPermissionsSeeder::class);

        // Create super admin
        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('super_administrator');
        $this->superAdmin->refresh(); // Reload from database

        // Create principal
        $this->principal = User::factory()->create();
        $this->principal->assignRole('principal');
        $this->principal->refresh(); // Reload from database

        // Create VP Academics
        $this->vpAcademics = User::factory()->create();
        $this->vpAcademics->assignRole('vp_academics');
        $this->vpAcademics->refresh(); // Reload from database

        // Create teacher with staff profile
        $this->teacher = User::factory()->create();
        $this->teacher->assignRole('teacher');
        $this->teacher->refresh(); // Reload from database

        $this->department = Department::factory()->create();
        $this->staffProfile = StaffProfile::factory()->for($this->teacher)->create([
            'department_id' => $this->department->id,
        ]);

        // Reset permission cache to ensure roles are properly loaded
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    // -------------------------------------------------------------------------
    // Authorization Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_view_employment_history_list(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('admin.employment-history.index'));

        $response->assertOk();
        $response->assertViewIs('admin.employment-history.index');
    }

    /** @test */
    public function principal_can_view_employment_history_list(): void
    {
        $response = $this->actingAs($this->principal)->get(route('admin.employment-history.index'));

        $response->assertOk();
    }

    /** @test */
    public function vp_academics_can_view_employment_history_list(): void
    {
        $response = $this->actingAs($this->vpAcademics)->get(route('admin.employment-history.index'));

        $response->assertOk();
    }

    /** @test */
    public function teacher_cannot_view_all_employment_history_list(): void
    {
        $response = $this->actingAs($this->teacher)->get(route('admin.employment-history.index'));

        $response->assertForbidden();
    }

    // -------------------------------------------------------------------------
    // Create Employment Record Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_create_employment_record(): void
    {
        $employmentData = [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Senior Teacher',
            'employment_type' => EmploymentType::FullTime->value,
            'employment_grade' => 'Grade 3',
            'salary_grade' => 'Level 12',
            'department_id' => $this->department->id,
            'start_date' => '2024-01-15',
            'end_date' => null,
            'remarks' => 'Initial appointment',
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.employment-history.store'), $employmentData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('employment_histories', [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Senior Teacher',
            'employment_type' => EmploymentType::FullTime->value,
            'employment_grade' => 'Grade 3',
            'salary_grade' => 'Level 12',
            'department_id' => $this->department->id,
        ]);
    }

    /** @test */
    public function principal_can_create_employment_record(): void
    {
        $employmentData = [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Teacher II',
            'employment_type' => EmploymentType::FullTime->value,
            'department_id' => $this->department->id,
            'start_date' => '2024-01-15',
        ];

        $response = $this->actingAs($this->principal)
            ->post(route('admin.employment-history.store'), $employmentData);

        $response->assertRedirect();
        $this->assertDatabaseHas('employment_histories', [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Teacher II',
        ]);
    }

    /** @test */
    public function vp_academics_cannot_create_employment_record(): void
    {
        $employmentData = [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Teacher',
            'employment_type' => EmploymentType::FullTime->value,
            'department_id' => $this->department->id,
            'start_date' => '2024-01-15',
        ];

        $response = $this->actingAs($this->vpAcademics)
            ->post(route('admin.employment-history.store'), $employmentData);

        $response->assertForbidden();
    }

    /** @test */
    public function employment_can_be_created_without_optional_fields(): void
    {
        $employmentData = [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Contract Teacher',
            'employment_type' => EmploymentType::Contract->value,
            'department_id' => $this->department->id,
            'start_date' => '2024-01-15',
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.employment-history.store'), $employmentData);

        $response->assertRedirect();

        $this->assertDatabaseHas('employment_histories', [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Contract Teacher',
            'employment_grade' => null,
            'salary_grade' => null,
            'end_date' => null,
        ]);
    }

    // -------------------------------------------------------------------------
    // Validation Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function validation_fails_for_invalid_employment_type(): void
    {
        $employmentData = [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Teacher',
            'employment_type' => 'InvalidType',
            'department_id' => $this->department->id,
            'start_date' => '2024-01-15',
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.employment-history.store'), $employmentData);

        $response->assertSessionHasErrors('employment_type');
    }

    /** @test */
    public function validation_fails_when_start_date_is_future(): void
    {
        $employmentData = [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Teacher',
            'employment_type' => EmploymentType::FullTime->value,
            'department_id' => $this->department->id,
            'start_date' => now()->addDays(10)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.employment-history.store'), $employmentData);

        $response->assertSessionHasErrors('start_date');
    }

    /** @test */
    public function validation_fails_when_end_date_before_start_date(): void
    {
        $employmentData = [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Teacher',
            'employment_type' => EmploymentType::FullTime->value,
            'department_id' => $this->department->id,
            'start_date' => '2024-06-01',
            'end_date' => '2024-05-01', // Before start date
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.employment-history.store'), $employmentData);

        $response->assertSessionHasErrors('end_date');
    }

    /** @test */
    public function validation_fails_for_missing_required_fields(): void
    {
        $employmentData = [
            'staff_profile_id' => $this->staffProfile->id,
            // Missing position, employment_type, department_id, start_date
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.employment-history.store'), $employmentData);

        $response->assertSessionHasErrors(['position', 'employment_type', 'department_id', 'start_date']);
    }

    // -------------------------------------------------------------------------
    // Update Employment Record Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_update_employment_record(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Teacher II',
        ]);

        $updateData = [
            'position' => 'Senior Teacher',
            'employment_type' => EmploymentType::FullTime->value,
            'employment_grade' => 'Grade 2',
            'salary_grade' => 'Level 14',
            'department_id' => $this->department->id,
            'start_date' => $employment->start_date->format('Y-m-d'),
            'end_date' => null,
            'remarks' => 'Updated position',
        ];

        $response = $this->actingAs($this->superAdmin)
            ->put(route('admin.employment-history.update', $employment), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('employment_histories', [
            'id' => $employment->id,
            'position' => 'Senior Teacher',
            'employment_grade' => 'Grade 2',
            'salary_grade' => 'Level 14',
        ]);
    }

    /** @test */
    public function principal_can_update_employment_record(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $updateData = [
            'position' => 'Head of Department',
            'employment_type' => EmploymentType::FullTime->value,
            'department_id' => $this->department->id,
            'start_date' => $employment->start_date->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->principal)
            ->put(route('admin.employment-history.update', $employment), $updateData);

        $response->assertRedirect();
        $this->assertDatabaseHas('employment_histories', [
            'id' => $employment->id,
            'position' => 'Head of Department',
        ]);
    }

    /** @test */
    public function vp_academics_cannot_update_employment_record(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $updateData = [
            'position' => 'Updated Position',
            'employment_type' => EmploymentType::FullTime->value,
            'department_id' => $this->department->id,
            'start_date' => $employment->start_date->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->vpAcademics)
            ->put(route('admin.employment-history.update', $employment), $updateData);

        $response->assertForbidden();
    }

    // -------------------------------------------------------------------------
    // View Employment Record Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_view_employment_record_details(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.employment-history.show', $employment));

        $response->assertOk();
        $response->assertViewIs('admin.employment-history.show');
        $response->assertViewHas('employmentHistory');
    }

    /** @test */
    public function teacher_can_view_own_employment_history(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->get(route('admin.employment-history.show', $employment));

        $response->assertOk();
    }

    /** @test */
    public function teacher_cannot_view_other_staff_employment_history(): void
    {
        $otherStaff = StaffProfile::factory()->for(User::factory())->create();
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $otherStaff->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->get(route('admin.employment-history.show', $employment));

        $response->assertForbidden();
    }

    // -------------------------------------------------------------------------
    // Delete Employment Record Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_delete_employment_record(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->delete(route('admin.employment-history.destroy', $employment));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertModelMissing($employment);
    }

    /** @test */
    public function principal_can_delete_employment_record(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->principal)
            ->delete(route('admin.employment-history.destroy', $employment));

        $response->assertRedirect();
        $this->assertModelMissing($employment);
    }

    /** @test */
    public function vp_academics_cannot_delete_employment_record(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->vpAcademics)
            ->delete(route('admin.employment-history.destroy', $employment));

        $response->assertForbidden();
        $this->assertModelExists($employment);
    }

    /** @test */
    public function teacher_cannot_delete_employment_records(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->delete(route('admin.employment-history.destroy', $employment));

        $response->assertForbidden();
        $this->assertModelExists($employment);
    }

    // -------------------------------------------------------------------------
    // Search and Filter Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_search_employment_by_position(): void
    {
        EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Senior Teacher',
        ]);

        EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Laboratory Technician',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.employment-history.index', ['search' => 'Senior']));

        $response->assertOk();
        $response->assertSee('Senior Teacher');
        $response->assertDontSee('Laboratory Technician');
    }

    /** @test */
    public function can_filter_employment_by_type(): void
    {
        EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'employment_type' => EmploymentType::FullTime,
        ]);

        EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'employment_type' => EmploymentType::Contract,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.employment-history.index', ['employment_type' => EmploymentType::FullTime->value]));

        $response->assertOk();
    }

    /** @test */
    public function can_filter_employment_by_department(): void
    {
        $dept1 = Department::factory()->create(['name' => 'Sciences']);
        $dept2 = Department::factory()->create(['name' => 'Arts']);

        EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'department_id' => $dept1->id,
        ]);

        EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'department_id' => $dept2->id,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.employment-history.index', ['department_id' => $dept1->id]));

        $response->assertOk();
        $response->assertSee('Sciences');
    }

    /** @test */
    public function can_filter_employment_by_staff(): void
    {
        $staff1 = $this->staffProfile;
        $staff2 = StaffProfile::factory()->for(User::factory())->create();

        EmploymentHistory::factory()->create(['staff_profile_id' => $staff1->id]);
        EmploymentHistory::factory()->create(['staff_profile_id' => $staff2->id]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.employment-history.index', ['staff_profile_id' => $staff1->id]));

        $response->assertOk();
    }

    /** @test */
    public function can_filter_employment_by_active_status(): void
    {
        EmploymentHistory::factory()->active()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        EmploymentHistory::factory()->ended()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.employment-history.index', ['status' => 'active']));

        $response->assertOk();
    }

    // -------------------------------------------------------------------------
    // Promotion Tracking Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_record_promotion(): void
    {
        // Create initial employment record
        $currentEmployment = EmploymentHistory::factory()->active()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Teacher II',
            'employment_type' => EmploymentType::FullTime,
            'department_id' => $this->department->id,
            'start_date' => '2020-01-01',
        ]);

        // Record promotion
        $promotionDate = now()->format('Y-m-d');
        $expectedEndDate = now()->subDay()->format('Y-m-d');
        
        $newEmployment = app(\App\Services\EmploymentHistoryService::class)
            ->recordPromotion(
                $this->staffProfile,
                'Senior Teacher',
                EmploymentType::FullTime->value,
                'Grade 2',
                'Level 14',
                $promotionDate,
                'Promotion for excellent performance'
            );

        // Verify old record is closed
        $currentEmployment->refresh();
        $this->assertNotNull($currentEmployment->end_date);
        $this->assertEquals($expectedEndDate, $currentEmployment->end_date->format('Y-m-d'));

        // Verify new record is created
        $this->assertDatabaseHas('employment_histories', [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Senior Teacher',
            'employment_grade' => 'Grade 2',
            'salary_grade' => 'Level 14',
            'start_date' => $promotionDate,
            'end_date' => null,
        ]);

        // Verify audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'promotion_recorded',
            'model_type' => EmploymentHistory::class,
            'model_id' => $newEmployment->id,
        ]);
    }

    // -------------------------------------------------------------------------
    // Department Transfer Tracking Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_record_department_transfer(): void
    {
        $oldDepartment = $this->department;
        $newDepartment = Department::factory()->create(['name' => 'New Department']);

        // Create initial employment record
        $currentEmployment = EmploymentHistory::factory()->active()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Senior Teacher',
            'employment_type' => EmploymentType::FullTime,
            'department_id' => $oldDepartment->id,
            'start_date' => '2020-01-01',
        ]);

        // Record transfer
        $transferDate = now()->format('Y-m-d');
        
        $newEmployment = app(\App\Services\EmploymentHistoryService::class)
            ->recordDepartmentTransfer(
                $this->staffProfile,
                $newDepartment->id,
                $transferDate,
                'Transferred to new department'
            );

        // Verify old record is closed
        $currentEmployment->refresh();
        $this->assertNotNull($currentEmployment->end_date);

        // Verify new record is created with new department
        $this->assertDatabaseHas('employment_histories', [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Senior Teacher',
            'department_id' => $newDepartment->id,
            'start_date' => $transferDate,
            'end_date' => null,
        ]);

        // Verify staff profile department is updated
        $this->staffProfile->refresh();
        $this->assertEquals($newDepartment->id, $this->staffProfile->department_id);

        // Verify audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'department_transfer_recorded',
            'model_type' => EmploymentHistory::class,
            'model_id' => $newEmployment->id,
        ]);
    }

    // -------------------------------------------------------------------------
    // Audit Logging Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function employment_creation_is_audited(): void
    {
        $employmentData = [
            'staff_profile_id' => $this->staffProfile->id,
            'position' => 'Teacher',
            'employment_type' => EmploymentType::FullTime->value,
            'department_id' => $this->department->id,
            'start_date' => '2024-01-15',
        ];

        $this->actingAs($this->superAdmin)
            ->post(route('admin.employment-history.store'), $employmentData);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'employment_created',
            'model_type' => EmploymentHistory::class,
        ]);
    }

    /** @test */
    public function employment_update_is_audited(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $updateData = [
            'position' => 'Updated Position',
            'employment_type' => EmploymentType::FullTime->value,
            'department_id' => $this->department->id,
            'start_date' => $employment->start_date->format('Y-m-d'),
        ];

        $this->actingAs($this->superAdmin)
            ->put(route('admin.employment-history.update', $employment), $updateData);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'employment_updated',
            'model_type' => EmploymentHistory::class,
            'model_id' => $employment->id,
        ]);
    }

    /** @test */
    public function employment_deletion_is_audited(): void
    {
        $employment = EmploymentHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $employmentId = $employment->id;

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.employment-history.destroy', $employment));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'employment_deleted',
            'model_type' => EmploymentHistory::class,
            'model_id' => $employmentId,
        ]);
    }
}
