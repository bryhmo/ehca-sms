<?php

namespace Tests\Feature\Admin;

use App\Models\Department;
use App\Models\StaffProfile;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    /** @test */
    public function only_super_admin_can_create_staff(): void
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)
            ->get(route('admin.staff-profiles.create'));

        $response->assertStatus(403);
    }

    /** @test */
    public function only_super_admin_can_update_staff(): void
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $staff = StaffProfile::factory()->create();

        $response = $this->actingAs($teacher)
            ->put(route('admin.staff-profiles.update', $staff), [
                'first_name' => 'Updated',
                'last_name' => 'Name',
            ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function only_super_admin_can_delete_staff(): void
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $staff = StaffProfile::factory()->create();

        $response = $this->actingAs($teacher)
            ->delete(route('admin.staff-profiles.destroy', $staff));

        $response->assertStatus(403);
    }

    /** @test */
    public function principal_cannot_manage_staff_without_permission(): void
    {
        $principal = User::factory()->create();
        $principal->assignRole('principal');

        $response = $this->actingAs($principal)
            ->get(route('admin.staff-profiles.create'));

        $response->assertStatus(403);
    }

    /** @test */
    public function only_super_admin_can_manage_departments(): void
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)
            ->get(route('admin.departments.create'));

        $response->assertStatus(403);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_staff_routes(): void
    {
        $response = $this->get(route('admin.staff-profiles.index'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('admin.departments.index'));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function super_admin_can_view_all_staff(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        StaffProfile::factory()->count(5)->create();

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.staff-profiles.index'));

        $response->assertOk();
    }

    /** @test */
    public function super_admin_can_view_staff_details(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $staff = StaffProfile::factory()->create();

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.staff-profiles.show', $staff));

        $response->assertOk();
        $response->assertViewIs('admin.staff.show');
    }
}
