<?php

namespace Tests\Feature\Admin;

use App\Enums\Gender;
use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\Student;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PassportPhotoManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $this->artisan('db:seed', ['--class' => 'ClassArmSeeder']);
    }

    public function test_student_can_be_admitted_with_photo(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::first();

        $photo = UploadedFile::fake()->image('student.jpg')->size(1024);

        $data = [
            'full_name' => 'Student With Photo',
            'gender' => Gender::Male->value,
            'date_of_birth' => '2012-01-15',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Test Guardian',
            'guardian_phone' => '08012345678',
            'passport_photo' => $photo,
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertRedirect();
        
        $student = Student::where('full_name', 'Student With Photo')->first();
        $this->assertNotNull($student);
        $this->assertNotNull($student->passport_photo);
        
        Storage::disk('public')->assertExists($student->passport_photo);
    }

    public function test_student_can_be_admitted_without_photo(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::first();

        $data = [
            'full_name' => 'Student Without Photo',
            'gender' => Gender::Female->value,
            'date_of_birth' => '2012-05-20',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Test Guardian',
            'guardian_phone' => '08012345678',
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertRedirect();
        
        $student = Student::where('full_name', 'Student Without Photo')->first();
        $this->assertNotNull($student);
        $this->assertNull($student->passport_photo);
    }

    public function test_photo_can_be_updated(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        $student = Student::factory()->create();

        $newPhoto = UploadedFile::fake()->image('new_photo.jpg')->size(1024);

        $data = [
            'full_name' => $student->full_name,
            'gender' => $student->gender->value,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'guardian_name' => 'Guardian',
            'guardian_phone' => '08012345678',
            'passport_photo' => $newPhoto,
        ];

        $response = $this->actingAs($admin)->put(route('admin.admissions.update', $student), $data);

        $response->assertRedirect();
        
        $student->refresh();
        $this->assertNotNull($student->passport_photo);
        Storage::disk('public')->assertExists($student->passport_photo);
    }

    public function test_old_photo_is_deleted_when_new_photo_uploaded(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        
        // Create student with photo
        $oldPhoto = UploadedFile::fake()->image('old_photo.jpg')->size(1024);
        $oldPhotoPath = $oldPhoto->store('student_photos', 'public');
        
        $student = Student::factory()->create([
            'passport_photo' => $oldPhotoPath,
        ]);

        Storage::disk('public')->assertExists($oldPhotoPath);

        // Update with new photo
        $newPhoto = UploadedFile::fake()->image('new_photo.jpg')->size(1024);

        $data = [
            'full_name' => $student->full_name,
            'gender' => $student->gender->value,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'guardian_name' => 'Guardian',
            'guardian_phone' => '08012345678',
            'passport_photo' => $newPhoto,
        ];

        $this->actingAs($admin)->put(route('admin.admissions.update', $student), $data);

        $student->refresh();
        
        // Old photo should be deleted
        Storage::disk('public')->assertMissing($oldPhotoPath);
        // New photo should exist
        Storage::disk('public')->assertExists($student->passport_photo);
        $this->assertNotEquals($oldPhotoPath, $student->passport_photo);
    }

    public function test_photo_is_deleted_when_student_deleted(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        
        $photo = UploadedFile::fake()->image('student.jpg')->size(1024);
        $photoPath = $photo->store('student_photos', 'public');
        
        $student = Student::factory()->create([
            'passport_photo' => $photoPath,
        ]);

        Storage::disk('public')->assertExists($photoPath);

        $this->actingAs($admin)->delete(route('admin.admissions.destroy', $student));

        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_photo_rejects_invalid_file_types(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::first();

        // Try to upload PDF as photo
        $invalidFile = UploadedFile::fake()->create('document.pdf', 1024);

        $data = [
            'full_name' => 'Test Student',
            'gender' => Gender::Male->value,
            'date_of_birth' => '2012-01-15',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Guardian',
            'guardian_phone' => '08012345678',
            'passport_photo' => $invalidFile,
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertSessionHasErrors('passport_photo');
    }

    public function test_photo_rejects_files_over_2mb(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::first();

        // 3MB photo (over limit)
        $largePhoto = UploadedFile::fake()->image('large.jpg')->size(3072);

        $data = [
            'full_name' => 'Test Student',
            'gender' => Gender::Female->value,
            'date_of_birth' => '2012-01-15',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Guardian',
            'guardian_phone' => '08012345678',
            'passport_photo' => $largePhoto,
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertSessionHasErrors('passport_photo');
    }

    public function test_photo_accepts_jpg_png_webp_formats(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::first();

        $formats = ['jpg', 'png', 'webp'];

        foreach ($formats as $format) {
            $photo = UploadedFile::fake()->image("student.{$format}")->size(1024);

            $data = [
                'full_name' => "Test Student {$format}",
                'gender' => Gender::Male->value,
                'date_of_birth' => '2012-01-15',
                'academic_session_id' => $session->id,
                'term_id' => $term->id,
                'class_arm_id' => $classArm->id,
                'guardian_name' => 'Guardian',
                'guardian_phone' => '08012345678',
                'passport_photo' => $photo,
            ];

            $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

            $response->assertRedirect();
            
            $student = Student::where('full_name', "Test Student {$format}")->first();
            $this->assertNotNull($student->passport_photo);
            Storage::disk('public')->assertExists($student->passport_photo);
        }
    }

    public function test_student_update_without_photo_keeps_existing_photo(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        
        $photo = UploadedFile::fake()->image('original.jpg')->size(1024);
        $photoPath = $photo->store('student_photos', 'public');
        
        $student = Student::factory()->create([
            'passport_photo' => $photoPath,
        ]);

        Storage::disk('public')->assertExists($photoPath);

        // Update without providing new photo
        $data = [
            'full_name' => 'Updated Name',
            'gender' => $student->gender->value,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'guardian_name' => 'Guardian',
            'guardian_phone' => '08012345678',
        ];

        $response = $this->actingAs($admin)->put(route('admin.admissions.update', $student), $data);

        $response->assertRedirect();
        
        $student->refresh();
        $this->assertEquals($photoPath, $student->passport_photo);
        Storage::disk('public')->assertExists($photoPath);
    }
}
