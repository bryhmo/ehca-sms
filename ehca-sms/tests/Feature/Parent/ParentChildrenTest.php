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

class ParentChildrenTest extends TestCase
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
            'status' => StudentStatus::Graduated,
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
    public function parent_can_view_children_list()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.children'));

        $response->assertOk();
        $response->assertViewIs('parent.children.index');
        $response->assertViewHas('children');
        $response->assertSee($this->child1->full_name);
        $response->assertSee($this->child2->full_name);
    }

    /** @test */
    public function children_list_shows_student_information()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.children'));

        $response->assertSee($this->child1->student_id);
        $response->assertSee($this->child2->student_id);
        $response->assertSee('Active');
        $response->assertSee('Graduated');
    }

    /** @test */
    public function children_list_shows_current_class_information()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.children'));

        $classArm = $this->child1->currentClassAssignment->classArm;
        $response->assertSee($classArm->schoolClass->name->value);
    }

    /** @test */
    public function children_list_shows_empty_state_when_no_children()
    {
        // Create new parent with no children
        $newParent = User::factory()->create();
        $newParent->assignRole('parent');

        $response = $this->actingAs($newParent)->get(route('parent.children'));

        $response->assertSee('No children linked yet');
    }

    /** @test */
    public function parent_can_view_individual_child_profile()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.children.show', $this->child1));

        $response->assertOk();
        $response->assertViewIs('parent.children.show');
        $response->assertViewHas('student');
        $response->assertSee($this->child1->full_name);
        $response->assertSee($this->child1->student_id);
    }

    /** @test */
    public function child_profile_shows_basic_information()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.children.show', $this->child1));

        $response->assertSee($this->child1->full_name);
        $response->assertSee($this->child1->gender->value);
        $response->assertSee($this->child1->student_id);
    }

    /** @test */
    public function child_profile_shows_current_class_assignment()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.children.show', $this->child1));

        $classArm = $this->child1->currentClassAssignment->classArm;
        $response->assertSee($classArm->schoolClass->name->value);
        $response->assertSee($this->session->label);
        $response->assertSee($this->term->name->value);
    }

    /** @test */
    public function parent_can_navigate_from_dashboard_to_child_profile()
    {
        // Visit dashboard
        $dashboardResponse = $this->actingAs($this->parent)->get(route('dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee($this->child1->full_name);

        // Click through to child profile
        $childResponse = $this->actingAs($this->parent)->get(route('parent.children.show', $this->child1));
        $childResponse->assertOk();
        $childResponse->assertSee($this->child1->full_name);
    }

    /** @test */
    public function parent_children_count_is_accurate()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.children'));

        $response->assertSee('2');  // Two children
        $response->assertSee('children');
    }
}
