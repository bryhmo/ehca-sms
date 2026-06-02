<?php

namespace Tests\Feature\Admin;

use App\Enums\Gender;
use App\Enums\StudentStatus;
use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\Student;
use App\Models\Term;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_super_admin_can_view_admissions_index(): void
    {
        $admin = User::factory()->superAdmin()->create();
        Student::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get(route('admin.admissions.index'));

        $response->assertOk();
        $response->assertViewIs('admin.admissions.index');
        $response->assertViewHas('students');
    }

    public function test_teacher_cannot_access_admissions(): void
    {
        $teacher = User::factory()->teacher()->create();

        $response = $this->actingAs($teacher)->get(route('admin.admissions.index'));

        $response->assertForbidden();
    }

    public function test_super_admin_can_create_student(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::factory()->create();

        $photo = UploadedFile::fake()->image('student.jpg', 600, 600)->size(1024);

        $data = [
            'full_name' => 'John Doe',
            'gender' => Gender::Male->value,
            'date_of_birth' => '2010-01-15',
            'nationality' => 'Nigerian',
            'state_of_origin' => 'Lagos',
            'home_address' => '123 Test Street',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Jane Doe',
            'guardian_phone' => '08012345678',
            'passport_photo' => $photo,
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('students', [
            'full_name' => 'John Doe',
            'gender' => Gender::Male->value,
        ]);
        
        $student = Student::where('full_name', 'John Doe')->first();
        $this->assertNotNull($student->admission_number);
        $this->assertMatchesRegularExpression('/^EHCA-\d{4}-\d{4}$/', $student->admission_number);
        
        Storage::disk('public')->assertExists($student->passport_photo);
    }

    public function test_admission_number_is_auto_generated(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::factory()->create();

        $data = [
            'full_name' => 'Test Student',
            'gender' => Gender::Female->value,
            'date_of_birth' => '2011-05-20',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Test Guardian',
            'guardian_phone' => '08098765432',
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertRedirect();
        
        $student = Student::where('full_name', 'Test Student')->first();
        $this->assertNotNull($student->admission_number);
        $this->assertStringStartsWith('EHCA-' . now()->year . '-', $student->admission_number);
    }

    public function test_admission_number_must_be_unique(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::factory()->create();

        $existingStudent = Student::factory()->create([
            'admission_number' => 'EHCA-2024-0001',
        ]);

        $data = [
            'admission_number' => 'EHCA-2024-0001',
            'full_name' => 'Duplicate Student',
            'gender' => Gender::Male->value,
            'date_of_birth' => '2010-03-10',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Guardian Name',
            'guardian_phone' => '08011112222',
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertSessionHasErrors('admission_number');
    }

    public function test_student_id_number_must_be_unique(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::factory()->create();

        $existingStudent = Student::factory()->create([
            'student_id_number' => 'STU2024001',
        ]);

        $data = [
            'student_id_number' => 'STU2024001',
            'full_name' => 'Duplicate ID Student',
            'gender' => Gender::Female->value,
            'date_of_birth' => '2011-07-15',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Guardian Name',
            'guardian_phone' => '08033334444',
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertSessionHasErrors('student_id_number');
    }

    public function test_date_of_birth_is_required(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::factory()->create();

        $data = [
            'full_name' => 'No DOB Student',
            'gender' => Gender::Male->value,
            // date_of_birth missing
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Guardian Name',
            'guardian_phone' => '08055556666',
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertSessionHasErrors('date_of_birth');
    }

    public function test_gender_is_required(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::factory()->create();

        $data = [
            'full_name' => 'No Gender Student',
            // gender missing
            'date_of_birth' => '2010-06-20',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Guardian Name',
            'guardian_phone' => '08077778888',
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertSessionHasErrors('gender');
    }

    public function test_guardian_name_is_required(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::factory()->create();

        $data = [
            'full_name' => 'No Guardian Student',
            'gender' => Gender::Male->value,
            'date_of_birth' => '2011-09-10',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            // guardian_name missing
            'guardian_phone' => '08099990000',
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertSessionHasErrors('guardian_name');
    }

    public function test_super_admin_can_update_student(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $student = Student::factory()->create(['full_name' => 'Old Name']);

        $data = [
            'full_name' => 'Updated Name',
            'gender' => $student->gender->value,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'guardian_name' => 'Updated Guardian',
            'guardian_phone' => '08011112222',
        ];

        $response = $this->actingAs($admin)->put(route('admin.admissions.update', $student), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'full_name' => 'Updated Name',
        ]);
    }

    public function test_super_admin_can_delete_student(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $student = Student::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.admissions.destroy', $student));

        $response->assertRedirect();
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_admission_is_logged_in_audit(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::factory()->create();

        $data = [
            'full_name' => 'Audit Test Student',
            'gender' => Gender::Male->value,
            'date_of_birth' => '2010-12-25',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Audit Guardian',
            'guardian_phone' => '08012341234',
        ];

        $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'student_admitted',
        ]);
    }

    public function test_passport_photo_validation(): void
    {
        Storage::fake('public');
        
        $admin = User::factory()->superAdmin()->create();
        $session = AcademicSession::factory()->create();
        $term = Term::factory()->create(['academic_session_id' => $session->id]);
        $classArm = ClassArm::factory()->create();

        // Test file too large (3MB)
        $largePhoto = UploadedFile::fake()->image('large.jpg')->size(3072);

        $data = [
            'full_name' => 'Photo Test',
            'gender' => Gender::Female->value,
            'date_of_birth' => '2011-04-10',
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'class_arm_id' => $classArm->id,
            'guardian_name' => 'Guardian',
            'guardian_phone' => '08099998888',
            'passport_photo' => $largePhoto,
        ];

        $response = $this->actingAs($admin)->post(route('admin.admissions.store'), $data);

        $response->assertSessionHasErrors('passport_photo');
    }
}
