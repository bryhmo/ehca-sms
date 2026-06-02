<?php

namespace Tests\Feature\Admin;

use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Enums\StaffType;
use App\Models\Department;
use App\Models\StaffProfile;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StaffProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        Storage::fake('public');
    }

    /** @test */
    public function super_admin_can_view_staff_index(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        StaffProfile::factory()->count(3)->create();

        $response = $this->actingAs($superAdmin)->get(route('admin.staff-profiles.index'));

        $response->assertOk();
        $response->assertViewIs('admin.staff.index');
        $response->assertViewHas('staffProfiles');
    }

    /** @test */
    public function teacher_cannot_access_staff_profiles(): void
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)->get(route('admin.staff-profiles.index'));

        $response->assertStatus(403);
    }

    /** @test */
    public function super_admin_can_create_staff(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $department = Department::factory()->create();

        $staffData = [
            'first_name' => 'John',
            'middle_name' => 'Paul',
            'last_name' => 'Doe',
            'gender' => Gender::Male->value,
            'date_of_birth' => '1990-05-15',
            'phone_number' => '08012345678',
            'address' => '123 Main St, Lagos',
            'state_of_origin' => 'Lagos',
            'nationality' => 'Nigerian',
            'employment_date' => '2020-01-15',
            'designation' => 'Senior Teacher',
            'department_id' => $department->id,
            'employment_status' => EmploymentStatus::Active->value,
            'staff_type' => StaffType::Teaching->value,
            'highest_qualification' => 'B.Ed',
            'email' => 'john.doe@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ];

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.staff-profiles.store'), $staffData);

        $response->assertRedirect();
        $this->assertDatabaseHas('staff_profiles', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'designation' => 'Senior Teacher',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'john.doe@example.com',
        ]);
    }

    /** @test */
    public function staff_id_is_auto_generated(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $department = Department::factory()->create();

        $staffData = [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'gender' => Gender::Female->value,
            'employment_date' => '2021-03-01',
            'designation' => 'Teacher',
            'department_id' => $department->id,
            'employment_status' => EmploymentStatus::Active->value,
            'staff_type' => StaffType::Teaching->value,
            'email' => 'jane.smith@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ];

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.staff-profiles.store'), $staffData);

        $response->assertRedirect();
        
        $staff = StaffProfile::where('first_name', 'Jane')->first();
        $this->assertNotNull($staff->staff_id_number);
        $this->assertStringStartsWith('EHCA-STF-', $staff->staff_id_number);
    }

    /** @test */
    public function staff_id_is_unique(): void
    {
        $staff1 = StaffProfile::factory()->create(['staff_id_number' => 'EHCA-STF-0001']);
        $staff2 = StaffProfile::factory()->create(['staff_id_number' => 'EHCA-STF-0002']);

        $this->assertNotEquals($staff1->staff_id_number, $staff2->staff_id_number);
    }

    /** @test */
    public function email_must_be_unique(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        User::factory()->create(['email' => 'existing@example.com']);

        $department = Department::factory()->create();

        $staffData = [
            'first_name' => 'Test',
            'last_name' => 'User',
            'gender' => Gender::Male->value,
            'employment_date' => '2021-01-01',
            'designation' => 'Teacher',
            'department_id' => $department->id,
            'employment_status' => EmploymentStatus::Active->value,
            'staff_type' => StaffType::Teaching->value,
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ];

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.staff-profiles.store'), $staffData);

        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function super_admin_can_update_staff(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $staff = StaffProfile::factory()->create([
            'first_name' => 'Old',
            'last_name' => 'Name',
        ]);

        $updateData = [
            'first_name' => 'New',
            'middle_name' => 'Middle',
            'last_name' => 'Name',
            'gender' => $staff->gender->value,
            'date_of_birth' => $staff->date_of_birth?->format('Y-m-d'),
            'employment_date' => $staff->employment_date->format('Y-m-d'),
            'designation' => 'Updated Designation',
            'department_id' => $staff->department_id,
            'employment_status' => $staff->employment_status->value,
            'staff_type' => $staff->staff_type->value,
            'email' => $staff->user->email,
        ];

        $response = $this->actingAs($superAdmin)
            ->put(route('admin.staff-profiles.update', $staff), $updateData);

        $response->assertRedirect(route('admin.staff-profiles.show', $staff));
        $this->assertDatabaseHas('staff_profiles', [
            'id' => $staff->id,
            'first_name' => 'New',
            'designation' => 'Updated Designation',
        ]);
    }

    /** @test */
    public function super_admin_can_delete_staff(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $staff = StaffProfile::factory()->create();
        $userId = $staff->user_id;

        $response = $this->actingAs($superAdmin)
            ->delete(route('admin.staff-profiles.destroy', $staff));

        $response->assertRedirect(route('admin.staff-profiles.index'));
        $this->assertDatabaseMissing('staff_profiles', ['id' => $staff->id]);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    /** @test */
    public function passport_photo_can_be_uploaded(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $department = Department::factory()->create();
        $photo = UploadedFile::fake()->image('passport.jpg');

        $staffData = [
            'first_name' => 'Photo',
            'last_name' => 'Test',
            'gender' => Gender::Male->value,
            'employment_date' => '2021-01-01',
            'designation' => 'Teacher',
            'department_id' => $department->id,
            'employment_status' => EmploymentStatus::Active->value,
            'staff_type' => StaffType::Teaching->value,
            'email' => 'photo.test@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'passport_photo' => $photo,
        ];

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.staff-profiles.store'), $staffData);

        $response->assertRedirect();
        $staff = StaffProfile::where('first_name', 'Photo')->first();
        $this->assertNotNull($staff->passport_photo);
        Storage::disk('public')->assertExists($staff->passport_photo);
    }

    /** @test */
    public function can_search_staff_by_name(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        StaffProfile::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        StaffProfile::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.staff-profiles.index', ['search' => 'John']));

        $response->assertOk();
        $response->assertSee('John');
        $response->assertDontSee('Jane');
    }

    /** @test */
    public function can_filter_staff_by_employment_status(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        StaffProfile::factory()->active()->create(['first_name' => 'Active']);
        StaffProfile::factory()->onLeave()->create(['first_name' => 'OnLeave']);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.staff-profiles.index', ['employment_status' => EmploymentStatus::Active->value]));

        $response->assertOk();
        $response->assertSee('Active');
        $response->assertDontSee('OnLeave');
    }

    /** @test */
    public function can_filter_staff_by_staff_type(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        StaffProfile::factory()->teacher()->create(['first_name' => 'Teacher']);
        StaffProfile::factory()->nonTeaching()->create(['first_name' => 'NonTeacher']);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.staff-profiles.index', ['staff_type' => StaffType::Teaching->value]));

        $response->assertOk();
        $response->assertSee('Teacher');
        $response->assertDontSee('NonTeacher');
    }

    /** @test */
    public function can_filter_staff_by_department(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $dept1 = Department::factory()->create(['name' => 'Science']);
        $dept2 = Department::factory()->create(['name' => 'Arts']);

        StaffProfile::factory()->create(['first_name' => 'Scientist', 'department_id' => $dept1->id]);
        StaffProfile::factory()->create(['first_name' => 'Artist', 'department_id' => $dept2->id]);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.staff-profiles.index', ['department_id' => $dept1->id]));

        $response->assertOk();
        $response->assertSee('Scientist');
        $response->assertDontSee('Artist');
    }

    /** @test */
    public function staff_creation_is_audited(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $department = Department::factory()->create();

        $staffData = [
            'first_name' => 'Audit',
            'last_name' => 'Test',
            'gender' => Gender::Male->value,
            'employment_date' => '2021-01-01',
            'designation' => 'Teacher',
            'department_id' => $department->id,
            'employment_status' => EmploymentStatus::Active->value,
            'staff_type' => StaffType::Teaching->value,
            'email' => 'audit.test@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ];

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.staff-profiles.store'), $staffData);

        $response->assertRedirect();
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'staff_created',
        ]);
    }

    /** @test */
    public function required_fields_are_validated(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.staff-profiles.store'), []);

        $response->assertSessionHasErrors([
            'first_name',
            'last_name',
            'gender',
            'employment_date',
            'designation',
            'staff_type',
            'email',
            'password',
        ]);
    }
}
