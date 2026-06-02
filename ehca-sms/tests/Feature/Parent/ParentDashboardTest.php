<?php

namespace Tests\Feature\Parent;

use App\Enums\StudentStatus;
use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\ParentAccount;
use App\Models\Student;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $parent;
    protected Student $child1;
    protected Student $child2;
    protected AcademicSession $session;
    protected Term $term;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        $this->seed(\Database\Seeders\ClassArmSeeder::class);

        // Create parent user
        $this->parent = User::factory()->create();
        $this->parent->assignRole('parent');

        // Create academic data
        $this->session = AcademicSession::factory()->create(['is_active' => true]);
        $this->term = Term::factory()->create([
            'academic_session_id' => $this->session->id,
            'is_active' => true
        ]);

        $classArm = ClassArm::first();

        // Create children
        $this->child1 = Student::factory()->create([
            'status' => StudentStatus::Active,
        ]);

        $this->child1->classAssignments()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'class_arm_id' => $classArm->id,
            'is_current' => true,
        ]);

        $this->child2 = Student::factory()->create([
            'status' => StudentStatus::Active,
        ]);

        $this->child2->classAssignments()->create([
            'academic_session_id' => $this->session->id,
            'term_id' => $this->term->id,
            'class_arm_id' => $classArm->id,
            'is_current' => true,
        ]);

        // Link children to parent
        ParentAccount::create([
            'user_id' => $this->parent->id,
            'student_id' => $this->child1->id,
            'is_primary' => true,
        ]);

        ParentAccount::create([
            'user_id' => $this->parent->id,
            'student_id' => $this->child2->id,
            'is_primary' => true,
        ]);
    }

    /** @test */
    public function parent_can_access_dashboard()
    {
        $response = $this->actingAs($this->parent)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.parent');
    }

    /** @test */
    public function parent_dashboard_shows_correct_statistics()
    {
        $response = $this->actingAs($this->parent)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('parentStats');
        
        $stats = $response->viewData('parentStats');
        
        $this->assertEquals(2, $stats['total_children']);
        $this->assertEquals(2, $stats['active_children']);
        $this->assertEquals(0, $stats['graduated_children']);
    }

    /** @test */
    public function parent_dashboard_displays_linked_children()
    {
        $response = $this->actingAs($this->parent)->get(route('dashboard'));

        $response->assertSee($this->child1->full_name);
        $response->assertSee($this->child2->full_name);
        $response->assertSee($this->child1->student_id);
        $response->assertSee($this->child2->student_id);
    }

    /** @test */
    public function parent_dashboard_shows_empty_state_when_no_children()
    {
        // Create a new parent with no children
        $newParent = User::factory()->create();
        $newParent->assignRole('parent');

        $response = $this->actingAs($newParent)->get(route('dashboard'));

        $response->assertSee('No children linked yet');
    }

    /** @test */
    public function non_parent_cannot_access_parent_dashboard()
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.teacher');
        $response->assertViewMissing('parentStats');
    }

    /** @test */
    public function graduated_children_are_counted_correctly()
    {
        $this->child1->update(['status' => StudentStatus::Graduated]);

        $response = $this->actingAs($this->parent)->get(route('dashboard'));

        $stats = $response->viewData('parentStats');
        
        $this->assertEquals(2, $stats['total_children']);
        $this->assertEquals(1, $stats['active_children']);
        $this->assertEquals(1, $stats['graduated_children']);
    }
}

