<?php

namespace Tests\Feature\Admin;

use App\Enums\EmploymentStatus;
use App\Enums\EmploymentType;
use App\Enums\QualificationType;
use App\Enums\StaffType;
use App\Models\Department;
use App\Models\EmploymentHistory;
use App\Models\StaffProfile;
use App\Models\StaffQualification;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffDashboardMetricsTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $principal;
    protected User $vpAcademics;
    protected User $teacher;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->seed(RolesAndPermissionsSeeder::class);

        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('super_administrator');

        $this->principal = User::factory()->create();
        $this->principal->assignRole('principal');

        $this->vpAcademics = User::factory()->create();
        $this->vpAcademics->assignRole('vp_academics');

        $this->teacher = User::factory()->create();
        $this->teacher->assignRole('teacher');
    }

    // -------------------------------------------------------------------------
    // Staff Statistics Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function dashboard_shows_total_staff_count(): void
    {
        StaffProfile::factory()->count(10)->create();

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('staffStats');
        $stats = $response->viewData('staffStats');
        $this->assertEquals(10, $stats['total_staff']);
    }

    /** @test */
    public function dashboard_shows_active_staff_count(): void
    {
        StaffProfile::factory()->count(7)->create(['employment_status' => EmploymentStatus::Active]);
        StaffProfile::factory()->count(3)->create(['employment_status' => EmploymentStatus::Suspended]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('staffStats');
        $this->assertEquals(7, $stats['active_staff']);
    }

    /** @test */
    public function dashboard_shows_teaching_staff_count(): void
    {
        StaffProfile::factory()->count(15)->create(['staff_type' => StaffType::Teaching]);
        StaffProfile::factory()->count(5)->create(['staff_type' => StaffType::NonTeaching]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('staffStats');
        $this->assertEquals(15, $stats['teaching_staff']);
    }

    /** @test */
    public function dashboard_shows_non_teaching_staff_count(): void
    {
        StaffProfile::factory()->count(10)->create(['staff_type' => StaffType::Teaching]);
        StaffProfile::factory()->count(8)->create(['staff_type' => StaffType::NonTeaching]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('staffStats');
        $this->assertEquals(8, $stats['non_teaching_staff']);
    }

    /** @test */
    public function dashboard_shows_staff_on_leave_count(): void
    {
        StaffProfile::factory()->count(12)->create(['employment_status' => EmploymentStatus::Active]);
        StaffProfile::factory()->count(3)->create(['employment_status' => EmploymentStatus::OnLeave]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('staffStats');
        $this->assertEquals(3, $stats['on_leave']);
    }

    /** @test */
    public function dashboard_shows_suspended_staff_count(): void
    {
        StaffProfile::factory()->count(10)->create(['employment_status' => EmploymentStatus::Active]);
        StaffProfile::factory()->count(2)->create(['employment_status' => EmploymentStatus::Suspended]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('staffStats');
        $this->assertEquals(2, $stats['suspended']);
    }

    /** @test */
    public function dashboard_shows_retired_staff_count(): void
    {
        StaffProfile::factory()->count(8)->create(['employment_status' => EmploymentStatus::Active]);
        StaffProfile::factory()->count(5)->create(['employment_status' => EmploymentStatus::Retired]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('staffStats');
        $this->assertEquals(5, $stats['retired']);
    }

    /** @test */
    public function dashboard_shows_resigned_staff_count(): void
    {
        StaffProfile::factory()->count(10)->create(['employment_status' => EmploymentStatus::Active]);
        StaffProfile::factory()->count(4)->create(['employment_status' => EmploymentStatus::Resigned]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('staffStats');
        $this->assertEquals(4, $stats['resigned']);
    }

    // -------------------------------------------------------------------------
    // Qualification Analytics Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function dashboard_shows_total_qualifications(): void
    {
        $staff = StaffProfile::factory()->count(5)->create();
        
        foreach ($staff as $staffMember) {
            StaffQualification::factory()->count(2)->create([
                'staff_profile_id' => $staffMember->id,
            ]);
        }

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.admin');
        $analytics = $response->viewData('qualificationAnalytics');
        $this->assertEquals(10, $analytics['total_qualifications']);
    }

    /** @test */
    public function dashboard_shows_staff_with_qualifications(): void
    {
        $staffWithQuals = StaffProfile::factory()->count(8)->create();
        $staffWithoutQuals = StaffProfile::factory()->count(2)->create();
        
        foreach ($staffWithQuals as $staff) {
            StaffQualification::factory()->create(['staff_profile_id' => $staff->id]);
        }

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.admin');
        $analytics = $response->viewData('qualificationAnalytics');
        $this->assertEquals(8, $analytics['staff_with_qualifications']);
    }

    /** @test */
    public function dashboard_shows_staff_without_qualifications(): void
    {
        $staffWithQuals = StaffProfile::factory()->count(6)->create();
        $staffWithoutQuals = StaffProfile::factory()->count(4)->create();
        
        foreach ($staffWithQuals as $staff) {
            StaffQualification::factory()->create(['staff_profile_id' => $staff->id]);
        }

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.admin');
        $analytics = $response->viewData('qualificationAnalytics');
        $this->assertEquals(4, $analytics['staff_without_qualifications']);
    }

    /** @test */
    public function dashboard_shows_qualification_distribution_by_type(): void
    {
        $staff = StaffProfile::factory()->create();
        
        StaffQualification::factory()->count(3)->create([
            'staff_profile_id' => $staff->id,
            'qualification_type' => QualificationType::BSc,
        ]);
        
        StaffQualification::factory()->count(2)->create([
            'staff_profile_id' => $staff->id,
            'qualification_type' => QualificationType::MSc,
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.admin');
        $analytics = $response->viewData('qualificationAnalytics');
        $distribution = $analytics['distribution_by_type'];
        
        $this->assertEquals(3, $distribution[QualificationType::BSc->value]);
        $this->assertEquals(2, $distribution[QualificationType::MSc->value]);
    }

    // -------------------------------------------------------------------------
    // Department Analytics Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function dashboard_shows_staff_per_department(): void
    {
        $dept1 = Department::factory()->create(['name' => 'Science']);
        $dept2 = Department::factory()->create(['name' => 'Arts']);
        
        StaffProfile::factory()->count(10)->create(['department_id' => $dept1->id]);
        StaffProfile::factory()->count(5)->create(['department_id' => $dept2->id]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $analytics = $response->viewData('departmentAnalytics');
        $staffPerDept = $analytics['staff_per_department'];
        
        $this->assertEquals(10, $staffPerDept['Science']);
        $this->assertEquals(5, $staffPerDept['Arts']);
    }

    /** @test */
    public function dashboard_shows_department_head_count(): void
    {
        $hod1 = StaffProfile::factory()->create();
        $hod2 = StaffProfile::factory()->create();
        
        Department::factory()->create(['head_of_department_id' => $hod1->user_id]);
        Department::factory()->create(['head_of_department_id' => $hod2->user_id]);
        Department::factory()->create(['head_of_department_id' => null]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $analytics = $response->viewData('departmentAnalytics');
        $this->assertEquals(2, $analytics['department_head_count']);
    }

    /** @test */
    public function dashboard_shows_largest_department(): void
    {
        $largeDept = Department::factory()->create(['name' => 'Science']);
        $smallDept = Department::factory()->create(['name' => 'Arts']);
        
        StaffProfile::factory()->count(15)->create(['department_id' => $largeDept->id]);
        StaffProfile::factory()->count(5)->create(['department_id' => $smallDept->id]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $analytics = $response->viewData('departmentAnalytics');
        $largest = $analytics['largest_department'];
        
        $this->assertEquals('Science', $largest['name']);
        $this->assertEquals(15, $largest['staff_count']);
    }

    /** @test */
    public function dashboard_shows_smallest_department(): void
    {
        $largeDept = Department::factory()->create(['name' => 'Science']);
        $smallDept = Department::factory()->create(['name' => 'Arts']);
        
        StaffProfile::factory()->count(15)->create(['department_id' => $largeDept->id]);
        StaffProfile::factory()->count(3)->create(['department_id' => $smallDept->id]);

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $analytics = $response->viewData('departmentAnalytics');
        $smallest = $analytics['smallest_department'];
        
        $this->assertEquals('Arts', $smallest['name']);
        $this->assertEquals(3, $smallest['staff_count']);
    }

    // -------------------------------------------------------------------------
    // Employment Analytics Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function dashboard_shows_full_time_staff_count(): void
    {
        $staff = StaffProfile::factory()->count(3)->create();
        
        foreach ($staff as $member) {
            EmploymentHistory::factory()->active()->create([
                'staff_profile_id' => $member->id,
                'employment_type' => EmploymentType::FullTime,
            ]);
        }

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('employmentStats');
        $this->assertEquals(3, $stats['full_time']);
    }

    /** @test */
    public function dashboard_shows_part_time_staff_count(): void
    {
        $staff = StaffProfile::factory()->count(2)->create();
        
        foreach ($staff as $member) {
            EmploymentHistory::factory()->active()->create([
                'staff_profile_id' => $member->id,
                'employment_type' => EmploymentType::PartTime,
            ]);
        }

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('employmentStats');
        $this->assertEquals(2, $stats['part_time']);
    }

    /** @test */
    public function dashboard_shows_contract_staff_count(): void
    {
        $staff = StaffProfile::factory()->count(5)->create();
        
        foreach ($staff as $member) {
            EmploymentHistory::factory()->active()->create([
                'staff_profile_id' => $member->id,
                'employment_type' => EmploymentType::Contract,
            ]);
        }

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('employmentStats');
        $this->assertEquals(5, $stats['contract']);
    }

    /** @test */
    public function dashboard_shows_temporary_staff_count(): void
    {
        $staff = StaffProfile::factory()->count(4)->create();
        
        foreach ($staff as $member) {
            EmploymentHistory::factory()->active()->create([
                'staff_profile_id' => $member->id,
                'employment_type' => EmploymentType::Temporary,
            ]);
        }

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $stats = $response->viewData('employmentStats');
        $this->assertEquals(4, $stats['temporary']);
    }

    // -------------------------------------------------------------------------
    // Authorization Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_sees_all_staff_metrics(): void
    {
        StaffProfile::factory()->count(5)->create();

        $response = $this->actingAs($this->superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('staffStats');
        $response->assertViewHas('qualificationAnalytics');
        $response->assertViewHas('departmentAnalytics');
        $response->assertViewHas('employmentStats');
        $response->assertViewHas('staffWidgets');
    }

    /** @test */
    public function principal_sees_all_staff_metrics(): void
    {
        StaffProfile::factory()->count(5)->create();

        $response = $this->actingAs($this->principal)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('staffStats');
        $response->assertViewHas('qualificationAnalytics');
        $response->assertViewHas('departmentAnalytics');
    }

    /** @test */
    public function vp_academics_sees_staff_metrics(): void
    {
        StaffProfile::factory()->count(5)->create();

        $response = $this->actingAs($this->vpAcademics)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('staffStats');
        $response->assertViewHas('qualificationAnalytics');
        $response->assertViewHas('departmentAnalytics');
    }

    /** @test */
    public function teacher_does_not_see_full_staff_metrics(): void
    {
        $response = $this->actingAs($this->teacher)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewMissing('staffStats');
        $response->assertViewMissing('qualificationAnalytics');
    }
}
