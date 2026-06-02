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

class ParentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected User $parent1;
    protected User $parent2;
    protected Student $child1;
    protected Student $child2;
    protected AcademicSession $session;
    protected Term $term;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        $this->seed(\Database\Seeders\ClassArmSeeder::class);

        // Create two parent users
        $this->parent1 = User::factory()->create();
        $this->parent1->assignRole('parent');

        $this->parent2 = User::factory()->create();
        $this->parent2->assignRole('parent');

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

        // Link child1 to parent1, child2 to parent2
        ParentAccount::create([
            'user_id' => $this->parent1->id,
            'student_id' => $this->child1->id,
            'is_primary' => true,
        ]);

        ParentAccount::create([
            'user_id' => $this->parent2->id,
            'student_id' => $this->child2->id,
            'is_primary' => true,
        ]);
    }

    /** @test */
    public function parent_can_view_own_linked_child()
    {
        $response = $this->actingAs($this->parent1)->get(route('parent.children.show', $this->child1));

        $response->assertOk();
        $response->assertViewIs('parent.children.show');
        $response->assertViewHas('student');
        $response->assertSee($this->child1->full_name);
    }

    /** @test */
    public function parent_cannot_view_unlinked_child()
    {
        $response = $this->actingAs($this->parent1)->get(route('parent.children.show', $this->child2));

        $response->assertForbidden();
    }

    /** @test */
    public function parent_can_view_children_index()
    {
        $response = $this->actingAs($this->parent1)->get(route('parent.children'));

        $response->assertOk();
        $response->assertViewIs('parent.children.index');
        $response->assertSee($this->child1->full_name);
        $response->assertDontSee($this->child2->full_name);
    }

    /** @test */
    public function parent_only_sees_own_children_in_index()
    {
        $response = $this->actingAs($this->parent1)->get(route('parent.children'));

        $response->assertOk();
        $response->assertSee($this->child1->student_id);
        $response->assertDontSee($this->child2->student_id);
    }

    /** @test */
    public function parent_with_multiple_children_sees_all_their_children()
    {
        // Link child2 to parent1 as well
        ParentAccount::create([
            'user_id' => $this->parent1->id,
            'student_id' => $this->child2->id,
            'is_primary' => false,
        ]);

        $response = $this->actingAs($this->parent1)->get(route('parent.children'));

        $response->assertOk();
        $response->assertSee($this->child1->full_name);
        $response->assertSee($this->child2->full_name);
    }

    /** @test */
    public function non_parent_cannot_access_children_routes()
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)->get(route('parent.children'));
        $response->assertForbidden();

        $response = $this->actingAs($teacher)->get(route('parent.children.show', $this->child1));
        $response->assertForbidden();
    }

    /** @test */
    public function unauthenticated_user_cannot_access_parent_routes()
    {
        $response = $this->get(route('parent.children'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('parent.children.show', $this->child1));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function parent_can_view_child_with_transfer_history()
    {
        // Create transfer history for child1
        $oldClassArm = ClassArm::skip(1)->first();
        $newClassArm = ClassArm::first();

        $this->child1->transferHistory()->create([
            'old_class_arm_id' => $oldClassArm->id,
            'new_class_arm_id' => $newClassArm->id,
            'old_session_id' => $this->session->id,
            'new_session_id' => $this->session->id,
            'old_term_id' => $this->term->id,
            'new_term_id' => $this->term->id,
            'transfer_date' => now(),
            'transfer_reason' => 'Test reason',
            'transferred_by' => User::factory()->create()->id,
        ]);

        $response = $this->actingAs($this->parent1)->get(route('parent.children.show', $this->child1));

        $response->assertOk();
        $response->assertSee('Transfer History');
        $response->assertSee('Test reason');
    }

    /** @test */
    public function parent_can_view_child_with_promotion_history()
    {
        // Create promotion history for child1
        $fromClassArm = ClassArm::first();
        $toClassArm = ClassArm::skip(1)->first();

        $this->child1->promotionHistory()->create([
            'from_class_arm_id' => $fromClassArm->id,
            'to_class_arm_id' => $toClassArm->id,
            'academic_session_id' => $this->session->id,
            'promotion_status' => \App\Enums\PromotionStatus::Promoted,
            'promotion_outcome' => \App\Enums\PromotionOutcome::Promoted,
            'promotion_date' => now(),
            'promoted_by' => User::factory()->create()->id,
        ]);

        $response = $this->actingAs($this->parent1)->get(route('parent.children.show', $this->child1));

        $response->assertOk();
        $response->assertSee('Promotion History');
    }
}
