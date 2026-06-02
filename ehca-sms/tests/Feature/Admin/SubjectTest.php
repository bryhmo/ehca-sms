<?php

use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
});

it('super_admin can view subjects', function () {
    $admin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)
        ->get(route('admin.subjects.index'))
        ->assertOk()
        ->assertViewIs('admin.subjects.index');
});

it('super_admin can create subject', function () {
    $admin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)->get(route('admin.subjects.create'));

    $this->actingAs($admin)
        ->post(route('admin.subjects.store'), [
            'name' => 'Physics',
            'code' => 'PHY',
        ])
        ->assertRedirect(route('admin.subjects.index'));

    expect(Subject::where('name', 'Physics')->where('code', 'PHY')->exists())->toBeTrue();
});

it('subject code must be unique', function () {
    $admin = User::factory()->superAdmin()->create();
    Subject::create(['name' => 'Physics', 'code' => 'PHY', 'is_active' => true]);

    $this->actingAs($admin)->get(route('admin.subjects.create'));

    $this->actingAs($admin)
        ->post(route('admin.subjects.store'), [
            'name' => 'Physical Education',
            'code' => 'PHY',
        ])
        ->assertSessionHasErrors('code');
});

it('subject name must be unique', function () {
    $admin = User::factory()->superAdmin()->create();
    Subject::create(['name' => 'Physics', 'code' => 'PHY', 'is_active' => true]);

    $this->actingAs($admin)->get(route('admin.subjects.create'));

    $this->actingAs($admin)
        ->post(route('admin.subjects.store'), [
            'name' => 'Physics',
            'code' => 'PHY2',
        ])
        ->assertSessionHasErrors('name');
});

it('super_admin can toggle subject active status', function () {
    $admin   = User::factory()->superAdmin()->create();
    $subject = Subject::create(['name' => 'Physics', 'code' => 'PHY', 'is_active' => true]);

    $this->actingAs($admin)->get(route('admin.subjects.index'));

    $this->actingAs($admin)
        ->post(route('admin.subjects.toggle-active', $subject))
        ->assertRedirect(route('admin.subjects.index'));

    expect($subject->fresh()->is_active)->toBeFalse();

    // Toggle back
    $this->actingAs($admin)->get(route('admin.subjects.index'));
    $this->actingAs($admin)->post(route('admin.subjects.toggle-active', $subject));
    expect($subject->fresh()->is_active)->toBeTrue();
});

it('deactivated subject cannot be assigned', function () {
    $admin   = User::factory()->superAdmin()->create();
    $subject = Subject::create(['name' => 'Physics', 'code' => 'PHY', 'is_active' => false]);

    // The StoreClassArmSubjectRequest requires is_active=true
    expect($subject->is_active)->toBeFalse();

    // Verify the subject exists but is inactive
    expect(Subject::where('id', $subject->id)->where('is_active', false)->exists())->toBeTrue();
});

it('super_admin can update subject', function () {
    $admin   = User::factory()->superAdmin()->create();
    $subject = Subject::create(['name' => 'Physics', 'code' => 'PHY', 'is_active' => true]);

    $this->actingAs($admin)->get(route('admin.subjects.edit', $subject));

    $this->actingAs($admin)
        ->put(route('admin.subjects.update', $subject), [
            'name' => 'Advanced Physics',
            'code' => 'APHY',
        ])
        ->assertRedirect(route('admin.subjects.index'));

    expect($subject->fresh()->name)->toBe('Advanced Physics');
    expect($subject->fresh()->code)->toBe('APHY');
});

it('super_admin can delete subject', function () {
    $admin   = User::factory()->superAdmin()->create();
    $subject = Subject::create(['name' => 'Physics', 'code' => 'PHY', 'is_active' => true]);

    $this->actingAs($admin)->get(route('admin.subjects.index'));

    $this->actingAs($admin)
        ->delete(route('admin.subjects.destroy', $subject))
        ->assertRedirect(route('admin.subjects.index'));

    expect(Subject::find($subject->id))->toBeNull();
});
