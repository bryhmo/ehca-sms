<?php

namespace Tests\Feature\Admin;

use App\Enums\EmploymentStatus;
use App\Enums\StaffType;
use App\Models\StaffProfile;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    /** @test */
    public function admin_dashboard_shows_total_staff_count(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        StaffProfile::factory()->count(10)->create();

        $response = $this->actingAs($superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('staffStats');
        $response->assertSee('10'); // Total staff count
    }

    /** @test */
    public function admin_dashboard_shows_active_staff_count(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        StaffProfile::factory()->active()->count(5)->create();
        StaffProfile::factory()->onLeave()->count(2)->create();
        StaffProfile::factory()->suspended()->count(1)->create();

        $response = $this->actingAs($superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('staffStats', function ($stats) {
            return $stats['total_staff'] === 8
                && $stats['active_staff'] === 5;
        });
    }

    /** @test */
    public function admin_dashboard_shows_teaching_staff_count(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        StaffProfile::factory()->teacher()->count(7)->create();
        StaffProfile::factory()->nonTeaching()->count(3)->create();

        $response = $this->actingAs($superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('staffStats', function ($stats) {
            return $stats['teaching_staff'] === 7;
        });
    }

    /** @test */
    public function admin_dashboard_shows_non_teaching_staff_count(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        StaffProfile::factory()->teacher()->count(5)->create();
        StaffProfile::factory()->nonTeaching()->count(4)->create();

        $response = $this->actingAs($superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('staffStats', function ($stats) {
            return $stats['non_teaching_staff'] === 4;
        });
    }

    /** @test */
    public function admin_dashboard_shows_zero_when_no_staff(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_administrator');

        $response = $this->actingAs($superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('staffStats', function ($stats) {
            return $stats['total_staff'] === 0
                && $stats['active_staff'] === 0
                && $stats['teaching_staff'] === 0
                && $stats['non_teaching_staff'] === 0;
        });
    }
}
