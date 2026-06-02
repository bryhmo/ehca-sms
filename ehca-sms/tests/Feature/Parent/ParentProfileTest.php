<?php

namespace Tests\Feature\Parent;

use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\ParentAccount;
use App\Models\Student;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentProfileTest extends TestCase
{
    use RefreshDatabase;

    protected User $parent;
    protected Student $child;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        $this->seed(\Database\Seeders\ClassArmSeeder::class);

        // Create parent user
        $this->parent = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);
        $this->parent->assignRole('parent');

        // Create academic data
        $session = AcademicSession::factory()->create(['is_active' => true]);
        $term = Term::factory()->create([
            'academic_session_id' => $session->id,
            'is_active' => true
        ]);

        $classArm = ClassArm::first();

        // Create child
        $this->child = Student::factory()->create();
        $this->child->classAssignments()->create([
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'is_current' => true,
        ]);

        // Link child to parent
        ParentAccount::create([
            'user_id' => $this->parent->id,
            'student_id' => $this->child->id,
            'is_primary' => true,
        ]);
    }

    /** @test */
    public function parent_can_view_profile_page()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.profile'));

        $response->assertOk();
        $response->assertViewIs('parent.profile.show');
        $response->assertViewHas('user');
        $response->assertViewHas('children');
        $response->assertSee($this->parent->name);
        $response->assertSee($this->parent->email);
    }

    /** @test */
    public function parent_can_view_edit_profile_page()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.profile.edit'));

        $response->assertOk();
        $response->assertViewIs('parent.profile.edit');
        $response->assertSee($this->parent->name);
        $response->assertSee($this->parent->email);
    }

    /** @test */
    public function parent_can_update_profile()
    {
        $response = $this->actingAs($this->parent)->put(route('parent.profile.update'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
        ]);

        $response->assertRedirect(route('parent.profile'));
        $response->assertSessionHas('success', 'Profile updated successfully.');

        $this->parent->refresh();
        $this->assertEquals('Jane Doe', $this->parent->name);
        $this->assertEquals('jane@example.com', $this->parent->email);
    }

    /** @test */
    public function parent_profile_update_validates_name()
    {
        $response = $this->actingAs($this->parent)->put(route('parent.profile.update'), [
            'name' => '',
            'email' => $this->parent->email,
        ]);

        $response->assertSessionHasErrors('name');
    }

    /** @test */
    public function parent_profile_update_validates_email_format()
    {
        $response = $this->actingAs($this->parent)->put(route('parent.profile.update'), [
            'name' => $this->parent->name,
            'email' => 'invalid-email',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function parent_profile_update_validates_unique_email()
    {
        $otherUser = User::factory()->create(['email' => 'other@example.com']);

        $response = $this->actingAs($this->parent)->put(route('parent.profile.update'), [
            'name' => $this->parent->name,
            'email' => 'other@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function parent_can_keep_same_email_when_updating()
    {
        $response = $this->actingAs($this->parent)->put(route('parent.profile.update'), [
            'name' => 'Updated Name',
            'email' => $this->parent->email,  // Same email
        ]);

        $response->assertRedirect(route('parent.profile'));
        $response->assertSessionHasNoErrors();
    }

    /** @test */
    public function parent_profile_shows_linked_children()
    {
        $response = $this->actingAs($this->parent)->get(route('parent.profile'));

        $response->assertSee($this->child->full_name);
        $response->assertSee($this->child->student_id);
    }

    /** @test */
    public function non_parent_cannot_access_profile()
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)->get(route('parent.profile'));

        $response->assertForbidden();
    }
}
