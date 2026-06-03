<?php

namespace Tests\Feature\Admin;

use App\Enums\QualificationType;
use App\Models\Department;
use App\Models\StaffProfile;
use App\Models\StaffQualification;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StaffQualificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $principal;
    protected User $teacher;
    protected StaffProfile $staffProfile;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed roles and permissions
        $this->seed(RolesAndPermissionsSeeder::class);

        // Create super admin
        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('super_administrator');

        // Create principal
        $this->principal = User::factory()->create();
        $this->principal->assignRole('principal');

        // Create teacher with staff profile
        $this->teacher = User::factory()->create();
        $this->teacher->assignRole('teacher');

        $department = Department::factory()->create();
        $this->staffProfile = StaffProfile::factory()->for($this->teacher)->create([
            'department_id' => $department->id,
        ]);
    }

    // -------------------------------------------------------------------------
    // Authorization Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_view_qualifications_list(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('admin.qualifications.index'));

        $response->assertOk();
        $response->assertViewIs('admin.qualifications.index');
    }

    /** @test */
    public function principal_can_view_qualifications_list(): void
    {
        $response = $this->actingAs($this->principal)->get(route('admin.qualifications.index'));

        $response->assertOk();
    }

    /** @test */
    public function teacher_cannot_view_qualifications_list(): void
    {
        $response = $this->actingAs($this->teacher)->get(route('admin.qualifications.index'));

        $response->assertForbidden();
    }

    // -------------------------------------------------------------------------
    // Create Qualification Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_create_qualification(): void
    {
        Storage::fake('public');

        $certificate = UploadedFile::fake()->create('certificate.pdf', 1024);

        $qualificationData = [
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_type' => QualificationType::BSc->value,
            'qualification_name' => 'Bachelor of Science in Computer Science',
            'institution' => 'University of Lagos',
            'course_of_study' => 'Computer Science',
            'year_obtained' => 2020,
            'grade' => 'First Class',
            'certificate_number' => 'UNILAG/2020/CS/001',
            'certificate_file' => $certificate,
            'remarks' => 'Excellent performance',
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.qualifications.store'), $qualificationData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('staff_qualifications', [
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_type' => QualificationType::BSc->value,
            'qualification_name' => 'Bachelor of Science in Computer Science',
            'institution' => 'University of Lagos',
            'year_obtained' => 2020,
        ]);

        Storage::disk('public')->assertExists('staff/certificates/' . $certificate->hashName());
    }

    /** @test */
    public function qualification_can_be_created_without_certificate(): void
    {
        $qualificationData = [
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_type' => QualificationType::MSc->value,
            'qualification_name' => 'Master of Science in Education',
            'institution' => 'University of Ibadan',
            'year_obtained' => 2022,
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.qualifications.store'), $qualificationData);

        $response->assertRedirect();

        $this->assertDatabaseHas('staff_qualifications', [
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_name' => 'Master of Science in Education',
            'certificate_file' => null,
        ]);
    }

    /** @test */
    public function validation_fails_for_invalid_qualification_type(): void
    {
        $qualificationData = [
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_type' => 'InvalidType',
            'qualification_name' => 'Bachelor Degree',
            'institution' => 'Some University',
            'year_obtained' => 2020,
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.qualifications.store'), $qualificationData);

        $response->assertSessionHasErrors('qualification_type');
    }

    /** @test */
    public function validation_fails_for_invalid_year(): void
    {
        $qualificationData = [
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_type' => QualificationType::BSc->value,
            'qualification_name' => 'Bachelor Degree',
            'institution' => 'Some University',
            'year_obtained' => 2030, // Future year
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.qualifications.store'), $qualificationData);

        $response->assertSessionHasErrors('year_obtained');
    }

    /** @test */
    public function validation_fails_for_invalid_certificate_file_type(): void
    {
        Storage::fake('public');

        $certificate = UploadedFile::fake()->create('certificate.exe', 1024);

        $qualificationData = [
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_type' => QualificationType::BSc->value,
            'qualification_name' => 'Bachelor Degree',
            'institution' => 'Some University',
            'year_obtained' => 2020,
            'certificate_file' => $certificate,
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.qualifications.store'), $qualificationData);

        $response->assertSessionHasErrors('certificate_file');
    }

    // -------------------------------------------------------------------------
    // Update Qualification Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_update_qualification(): void
    {
        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $updateData = [
            'qualification_type' => QualificationType::PhD->value,
            'qualification_name' => 'Doctor of Philosophy',
            'institution' => 'Oxford University',
            'course_of_study' => 'Educational Psychology',
            'year_obtained' => 2025,
            'grade' => 'Distinction',
            'certificate_number' => 'OXF/2025/PhD/001',
            'remarks' => 'Updated remarks',
        ];

        $response = $this->actingAs($this->superAdmin)
            ->put(route('admin.qualifications.update', $qualification), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('staff_qualifications', [
            'id' => $qualification->id,
            'qualification_type' => QualificationType::PhD->value,
            'qualification_name' => 'Doctor of Philosophy',
            'institution' => 'Oxford University',
        ]);
    }

    /** @test */
    public function updating_qualification_with_new_certificate_deletes_old_one(): void
    {
        Storage::fake('public');

        $oldCertificate = UploadedFile::fake()->create('old_cert.pdf', 1024);
        Storage::disk('public')->put('staff/certificates/old_cert.pdf', $oldCertificate);

        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'certificate_file' => 'staff/certificates/old_cert.pdf',
        ]);

        $newCertificate = UploadedFile::fake()->create('new_cert.pdf', 1024);

        $updateData = [
            'qualification_type' => $qualification->qualification_type->value,
            'qualification_name' => $qualification->qualification_name,
            'institution' => $qualification->institution,
            'year_obtained' => $qualification->year_obtained,
            'certificate_file' => $newCertificate,
        ];

        $response = $this->actingAs($this->superAdmin)
            ->put(route('admin.qualifications.update', $qualification), $updateData);

        $response->assertRedirect();

        Storage::disk('public')->assertMissing('staff/certificates/old_cert.pdf');
        Storage::disk('public')->assertExists('staff/certificates/' . $newCertificate->hashName());
    }

    // -------------------------------------------------------------------------
    // View Qualification Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_view_qualification_details(): void
    {
        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.qualifications.show', $qualification));

        $response->assertOk();
        $response->assertViewIs('admin.qualifications.show');
        $response->assertViewHas('qualification');
    }

    /** @test */
    public function teacher_can_view_own_qualifications(): void
    {
        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->get(route('admin.qualifications.show', $qualification));

        $response->assertOk();
    }

    /** @test */
    public function teacher_cannot_view_other_staff_qualifications(): void
    {
        $otherStaff = StaffProfile::factory()->for(User::factory())->create();
        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $otherStaff->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->get(route('admin.qualifications.show', $qualification));

        $response->assertForbidden();
    }

    // -------------------------------------------------------------------------
    // Delete Qualification Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function super_admin_can_delete_qualification(): void
    {
        Storage::fake('public');

        $certificate = UploadedFile::fake()->create('certificate.pdf', 1024);
        Storage::disk('public')->put('staff/certificates/certificate.pdf', $certificate);

        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'certificate_file' => 'staff/certificates/certificate.pdf',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->delete(route('admin.qualifications.destroy', $qualification));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertModelMissing($qualification);
        Storage::disk('public')->assertMissing('staff/certificates/certificate.pdf');
    }

    /** @test */
    public function principal_can_delete_qualification(): void
    {
        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->principal)
            ->delete(route('admin.qualifications.destroy', $qualification));

        $response->assertRedirect();
        $this->assertModelMissing($qualification);
    }

    /** @test */
    public function teacher_cannot_delete_qualifications(): void
    {
        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
        ]);

        $response = $this->actingAs($this->teacher)
            ->delete(route('admin.qualifications.destroy', $qualification));

        $response->assertForbidden();
        $this->assertModelExists($qualification);
    }

    // -------------------------------------------------------------------------
    // Search and Filter Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_search_qualifications_by_name(): void
    {
        StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_name' => 'Bachelor of Science',
        ]);

        StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_name' => 'Master of Arts',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.qualifications.index', ['search' => 'Science']));

        $response->assertOk();
        $response->assertSee('Bachelor of Science');
        $response->assertDontSee('Master of Arts');
    }

    /** @test */
    public function can_filter_qualifications_by_type(): void
    {
        StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_type' => QualificationType::BSc,
        ]);

        StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'qualification_type' => QualificationType::MSc,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.qualifications.index', ['qualification_type' => QualificationType::BSc->value]));

        $response->assertOk();
    }

    /** @test */
    public function can_filter_qualifications_by_year(): void
    {
        StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'year_obtained' => 2020,
        ]);

        StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'year_obtained' => 2022,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.qualifications.index', ['year_obtained' => 2020]));

        $response->assertOk();
    }

    // -------------------------------------------------------------------------
    // Certificate Management Tests
    // -------------------------------------------------------------------------

    /** @test */
    public function can_download_certificate(): void
    {
        Storage::fake('public');

        $certificate = UploadedFile::fake()->create('certificate.pdf', 1024);
        $certificatePath = $certificate->store('staff/certificates', 'public');

        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'certificate_file' => $certificatePath,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.qualifications.download', $qualification));

        $response->assertOk();
        $response->assertDownload();
    }

    /** @test */
    public function cannot_download_non_existent_certificate(): void
    {
        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'certificate_file' => null,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.qualifications.download', $qualification));

        $response->assertNotFound();
    }

    /** @test */
    public function can_delete_certificate_file_only(): void
    {
        Storage::fake('public');

        $certificate = UploadedFile::fake()->create('certificate.pdf', 1024);
        $certificatePath = $certificate->store('staff/certificates', 'public');

        $qualification = StaffQualification::factory()->create([
            'staff_profile_id' => $this->staffProfile->id,
            'certificate_file' => $certificatePath,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->delete(route('admin.qualifications.certificate.delete', $qualification));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $qualification->refresh();
        $this->assertNull($qualification->certificate_file);
        Storage::disk('public')->assertMissing($certificatePath);
    }
}
