<?php

namespace Tests\Feature\Admin;

use App\Enums\EmploymentStatus;
use App\Models\StaffProfile;
use App\Models\StaffStatusHistory;
use App\Models\User;
use App\Services\StaffStatusService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffStatusManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $principal;
    protected User $vpAcademics;
    protected User $teacher;
    protected StaffProfile $staffProfile;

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

        $this->staffProfile = StaffProfile::factory()->create([
            'employment_status' => EmploymentStatus::Active,
        ]);
    }

    // -------------------------------------------------------------------------
    // Valid Transitions Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function active_staff_can_go_on_leave(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::OnLeave->value,
                'reason' => 'Medical leave',
                'effective_date' => now()->format('Y-m-d'),
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::OnLeave, $this->staffProfile->employment_status);

        $this->assertDatabaseHas('staff_status_histories', [
            'staff_profile_id' => $this->staffProfile->id,
            'old_status' => EmploymentStatus::Active->value,
            'new_status' => EmploymentStatus::OnLeave->value,
        ]);
    }

    /** @test */
    public function active_staff_can_be_suspended(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Suspended->value,
                'reason' => 'Disciplinary action',
            ]
        );

        $response->assertRedirect();
        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::Suspended, $this->staffProfile->employment_status);
    }

    /** @test */
    public function active_staff_can_retire(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Retired->value,
                'reason' => 'Reached retirement age',
            ]
        );

        $response->assertRedirect();
        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::Retired, $this->staffProfile->employment_status);
    }

    /** @test */
    public function active_staff_can_resign(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Resigned->value,
                'reason' => 'New opportunity',
            ]
        );

        $response->assertRedirect();
        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::Resigned, $this->staffProfile->employment_status);
    }

    /** @test */
    public function on_leave_staff_can_return_to_active(): void
    {
        $this->staffProfile->update(['employment_status' => EmploymentStatus::OnLeave]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Active->value,
                'reason' => 'Returned from leave',
            ]
        );

        $response->assertRedirect();
        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::Active, $this->staffProfile->employment_status);
    }

    /** @test */
    public function on_leave_staff_can_resign(): void
    {
        $this->staffProfile->update(['employment_status' => EmploymentStatus::OnLeave]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Resigned->value,
                'reason' => 'Decided not to return',
            ]
        );

        $response->assertRedirect();
        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::Resigned, $this->staffProfile->employment_status);
    }

    /** @test */
    public function suspended_staff_can_return_to_active(): void
    {
        $this->staffProfile->update(['employment_status' => EmploymentStatus::Suspended]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Active->value,
                'reason' => 'Suspension lifted',
            ]
        );

        $response->assertRedirect();
        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::Active, $this->staffProfile->employment_status);
    }

    /** @test */
    public function suspended_staff_can_resign(): void
    {
        $this->staffProfile->update(['employment_status' => EmploymentStatus::Suspended]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Resigned->value,
                'reason' => 'Resigned during suspension',
            ]
        );

        $response->assertRedirect();
        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::Resigned, $this->staffProfile->employment_status);
    }

    // -------------------------------------------------------------------------
    // Invalid Transitions Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function cannot_transition_to_same_status(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Active->value,
                'reason' => 'Should fail',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('new_status');
    }

    /** @test */
    public function retired_staff_cannot_change_status(): void
    {
        $this->staffProfile->update(['employment_status' => EmploymentStatus::Retired]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Active->value,
                'reason' => 'Trying to return from retirement',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('new_status');
        
        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::Retired, $this->staffProfile->employment_status);
    }

    /** @test */
    public function resigned_staff_cannot_change_status(): void
    {
        $this->staffProfile->update(['employment_status' => EmploymentStatus::Resigned]);

        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::Active->value,
                'reason' => 'Trying to return after resignation',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHasErrors('new_status');
        
        $this->staffProfile->refresh();
        $this->assertEquals(EmploymentStatus::Resigned, $this->staffProfile->employment_status);
    }

    /** @test */
    public function active_cannot_directly_go_to_active_after_suspended(): void
    {
        // This tests that we don't allow invalid transitions through the service
        $service = app(StaffStatusService::class);
        
        $this->expectException(\InvalidArgumentException::class);
        
        $service->changeStatus(
            $this->staffProfile,
            EmploymentStatus::Active,
            'Invalid'
        );
    }

    // -------------------------------------------------------------------------
    // Authorization Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_change_staff_status(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::OnLeave->value,
                'reason' => 'Medical leave',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    /** @test */
    public function principal_can_change_staff_status(): void
    {
        $response = $this->actingAs($this->principal)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::OnLeave->value,
                'reason' => 'Medical leave',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    /** @test */
    public function vp_academics_cannot_change_staff_status(): void
    {
        $response = $this->actingAs($this->vpAcademics)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::OnLeave->value,
                'reason' => 'Medical leave',
            ]
        );

        $response->assertStatus(403);
    }

    /** @test */
    public function teacher_cannot_change_staff_status(): void
    {
        $response = $this->actingAs($this->teacher)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::OnLeave->value,
                'reason' => 'Medical leave',
            ]
        );

        $response->assertStatus(403);
    }

    // -------------------------------------------------------------------------
    // History Tracking Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function status_change_is_recorded_in_history(): void
    {
        $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::OnLeave->value,
                'reason' => 'Medical leave',
                'effective_date' => '2026-06-01',
            ]
        );

        $history = StaffStatusHistory::where('staff_profile_id', $this->staffProfile->id)->first();
        
        $this->assertNotNull($history);
        $this->assertEquals(EmploymentStatus::Active, $history->old_status);
        $this->assertEquals(EmploymentStatus::OnLeave, $history->new_status);
        $this->assertEquals('Medical leave', $history->reason);
        $this->assertEquals('2026-06-01', $history->effective_date->format('Y-m-d'));
        $this->assertEquals($this->superAdmin->id, $history->changed_by);
    }

    /** @test */
    public function multiple_status_changes_create_history_trail(): void
    {
        // First change: Active -> On Leave
        $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            ['new_status' => EmploymentStatus::OnLeave->value, 'reason' => 'Medical leave']
        );

        // Second change: On Leave -> Active
        $this->staffProfile->refresh();
        $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            ['new_status' => EmploymentStatus::Active->value, 'reason' => 'Returned from leave']
        );

        // Third change: Active -> Suspended
        $this->staffProfile->refresh();
        $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            ['new_status' => EmploymentStatus::Suspended->value, 'reason' => 'Disciplinary']
        );

        $history = StaffStatusHistory::where('staff_profile_id', $this->staffProfile->id)
            ->orderBy('created_at')
            ->get();

        $this->assertCount(3, $history);
        
        $this->assertEquals(EmploymentStatus::Active, $history[0]->old_status);
        $this->assertEquals(EmploymentStatus::OnLeave, $history[0]->new_status);
        
        $this->assertEquals(EmploymentStatus::OnLeave, $history[1]->old_status);
        $this->assertEquals(EmploymentStatus::Active, $history[1]->new_status);
        
        $this->assertEquals(EmploymentStatus::Active, $history[2]->old_status);
        $this->assertEquals(EmploymentStatus::Suspended, $history[2]->new_status);
    }

    /** @test */
    public function can_view_status_history(): void
    {
        StaffStatusHistory::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.staff-profiles.status.history', $this->staffProfile));

        $response->assertOk();
        $response->assertViewIs('admin.staff.status-history');
        $response->assertViewHas('staffProfile');
        $response->assertViewHas('history');
    }

    // -------------------------------------------------------------------------
    // Audit Logging Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function status_change_is_audited(): void
    {
        $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::OnLeave->value,
                'reason' => 'Medical leave',
            ]
        );

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->superAdmin->id,
            'action' => 'staff_status_changed',
            'model_type' => StaffProfile::class,
            'model_id' => $this->staffProfile->id,
        ]);
    }

    // -------------------------------------------------------------------------
    // Validation Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function new_status_is_required(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            ['reason' => 'Some reason']
        );

        $response->assertSessionHasErrors('new_status');
    }

    /** @test */
    public function new_status_must_be_valid_employment_status(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            ['new_status' => 'InvalidStatus']
        );

        $response->assertSessionHasErrors('new_status');
    }

    /** @test */
    public function effective_date_cannot_be_in_future(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            [
                'new_status' => EmploymentStatus::OnLeave->value,
                'effective_date' => now()->addDays(5)->format('Y-m-d'),
            ]
        );

        $response->assertSessionHasErrors('effective_date');
    }

    /** @test */
    public function effective_date_defaults_to_today_if_not_provided(): void
    {
        $this->actingAs($this->superAdmin)->post(
            route('admin.staff-profiles.status.store', $this->staffProfile),
            ['new_status' => EmploymentStatus::OnLeave->value]
        );

        $history = StaffStatusHistory::where('staff_profile_id', $this->staffProfile->id)->first();
        
        $this->assertEquals(now()->format('Y-m-d'), $history->effective_date->format('Y-m-d'));
    }
}
