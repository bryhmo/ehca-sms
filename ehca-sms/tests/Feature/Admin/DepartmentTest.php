<?php

namespace Tests\Feature\Admin;

use App\Models\Department;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    /** @test */
    public function super_admin_can_view_departments_index(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        Department::factory()->count(3)->create();

        $response = $this->actingAs($superAdmin)->get(route('admin.departments.index'));

        $response->assertOk();
        $response->assertViewIs('admin.departments.index');
        $response->assertViewHas('departments');
    }

    /** @test */
    public function teacher_cannot_access_departments(): void
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)->get(route('admin.departments.index'));

        $response->assertStatus(403);
    }

    /** @test */
    public function super_admin_can_create_department(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $departmentData = [
            'name' => 'Mathematics Department',
            'code' => 'MATH',
            'description' => 'Handles all mathematics subjects',
            'is_active' => true,
        ];

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.departments.store'), $departmentData);

        $response->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseHas('departments', [
            'name' => 'Mathematics Department',
            'code' => 'MATH',
        ]);
    }

    /** @test */
    public function department_name_must_be_unique(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        Department::factory()->create(['name' => 'Science Department']);

        $departmentData = [
            'name' => 'Science Department',
            'code' => 'SCI2',
            'is_active' => true,
        ];

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.departments.store'), $departmentData);

        $response->assertSessionHasErrors('name');
    }

    /** @test */
    public function department_code_must_be_unique(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        Department::factory()->create(['code' => 'SCI']);

        $departmentData = [
            'name' => 'New Science Department',
            'code' => 'SCI',
            'is_active' => true,
        ];

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.departments.store'), $departmentData);

        $response->assertSessionHasErrors('code');
    }

    /** @test */
    public function super_admin_can_update_department(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $department = Department::factory()->create([
            'name' => 'Old Name',
            'code' => 'OLD',
        ]);

        $updateData = [
            'name' => 'New Name',
            'code' => 'NEW',
            'description' => 'Updated description',
            'is_active' => true,
        ];

        $response = $this->actingAs($superAdmin)
            ->put(route('admin.departments.update', $department), $updateData);

        $response->assertRedirect(route('admin.departments.show', $department));
        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'New Name',
            'code' => 'NEW',
        ]);
    }

    /** @test */
    public function super_admin_can_delete_department_without_staff(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $department = Department::factory()->create();

        $response = $this->actingAs($superAdmin)
            ->delete(route('admin.departments.destroy', $department));

        $response->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    /** @test */
    public function cannot_delete_department_with_staff(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $department = Department::factory()->create();
        \App\Models\StaffProfile::factory()->create(['department_id' => $department->id]);

        $response = $this->actingAs($superAdmin)
            ->delete(route('admin.departments.destroy', $department));

        $response->assertSessionHasErrors('department');
        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }

    /** @test */
    public function department_can_have_head_of_department(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $head = User::factory()->create();

        $departmentData = [
            'name' => 'Science Department',
            'code' => 'SCI',
            'head_of_department_id' => $head->id,
            'is_active' => true,
        ];

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.departments.store'), $departmentData);

        $response->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseHas('departments', [
            'name' => 'Science Department',
            'head_of_department_id' => $head->id,
        ]);
    }

    /** @test */
    public function can_search_departments_by_name(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        Department::factory()->create(['name' => 'Mathematics Department']);
        Department::factory()->create(['name' => 'Science Department']);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.departments.index', ['search' => 'Math']));

        $response->assertOk();
        $response->assertSee('Mathematics Department');
        $response->assertDontSee('Science Department');
    }

    /** @test */
    public function can_filter_departments_by_active_status(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        Department::factory()->active()->create(['name' => 'Active Dept']);
        Department::factory()->inactive()->create(['name' => 'Inactive Dept']);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.departments.index', ['is_active' => true]));

        $response->assertOk();
        $response->assertSee('Active Dept');
        $response->assertDontSee('Inactive Dept');
    }
}
