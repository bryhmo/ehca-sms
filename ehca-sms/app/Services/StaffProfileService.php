<?php

namespace App\Services;

use App\Enums\EmploymentStatus;
use App\Enums\UserRole;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StaffProfileService
{
    public function __construct(
        protected StaffIdGeneratorService $staffIdGenerator,
        protected AuditService $audit
    ) {}

    /**
     * Create a new staff profile with user account
     */
    public function createStaff(array $staffData, ?string $password = null, ?UploadedFile $photo = null): StaffProfile
    {
        return DB::transaction(function () use ($staffData, $password, $photo) {
            // Generate unique staff ID
            $staffIdNumber = $this->staffIdGenerator->generateUniqueStaffId();

            // Handle passport photo upload
            $photoPath = null;
            if ($photo) {
                $photoPath = $photo->store('staff/passports', 'public');
            }

            // Create user account
            $user = User::create([
                'name' => trim("{$staffData['first_name']} {$staffData['last_name']}"),
                'email' => $staffData['email'],
                'password' => Hash::make($password ?? 'password123'),
                'is_active' => true,
            ]);

            // Assign role based on staff type
            $role = $this->determineRoleFromStaffType($staffData['staff_type']);
            $user->assignRole($role);

            // Create staff profile
            $staffProfile = StaffProfile::create([
                'user_id' => $user->id,
                'staff_id_number' => $staffIdNumber,
                'first_name' => $staffData['first_name'],
                'middle_name' => $staffData['middle_name'] ?? null,
                'last_name' => $staffData['last_name'],
                'gender' => $staffData['gender'],
                'date_of_birth' => $staffData['date_of_birth'] ?? null,
                'phone_number' => $staffData['phone_number'] ?? null,
                'address' => $staffData['address'] ?? null,
                'state_of_origin' => $staffData['state_of_origin'] ?? null,
                'nationality' => $staffData['nationality'] ?? 'Nigerian',
                'passport_photo' => $photoPath,
                'employment_date' => $staffData['employment_date'],
                'designation' => $staffData['designation'],
                'department_id' => $staffData['department_id'] ?? null,
                'employment_status' => $staffData['employment_status'] ?? EmploymentStatus::Active,
                'staff_type' => $staffData['staff_type'],
                'highest_qualification' => $staffData['highest_qualification'] ?? null,
            ]);

            // Audit log
            $this->audit->log('staff_created', $staffProfile, [], [
                'staff_id_number' => $staffIdNumber,
                'full_name' => $staffProfile->full_name,
                'email' => $user->email,
                'staff_type' => $staffData['staff_type'],
                'designation' => $staffData['designation'],
            ]);

            return $staffProfile->load('user', 'department');
        });
    }

    /**
     * Update existing staff profile
     */
    public function updateStaff(StaffProfile $staffProfile, array $staffData, ?UploadedFile $photo = null): StaffProfile
    {
        return DB::transaction(function () use ($staffProfile, $staffData, $photo) {
            $oldData = [
                'full_name' => $staffProfile->full_name,
                'email' => $staffProfile->user->email,
                'designation' => $staffProfile->designation,
                'department_id' => $staffProfile->department_id,
                'employment_status' => $staffProfile->employment_status,
            ];

            // Handle passport photo upload
            if ($photo) {
                // Delete old photo if exists
                if ($staffProfile->passport_photo) {
                    Storage::disk('public')->delete($staffProfile->passport_photo);
                }
                $staffData['passport_photo'] = $photo->store('staff/passports', 'public');
            }

            // Update staff profile
            $staffProfile->update([
                'first_name' => $staffData['first_name'],
                'middle_name' => $staffData['middle_name'] ?? null,
                'last_name' => $staffData['last_name'],
                'gender' => $staffData['gender'],
                'date_of_birth' => $staffData['date_of_birth'] ?? null,
                'phone_number' => $staffData['phone_number'] ?? null,
                'address' => $staffData['address'] ?? null,
                'state_of_origin' => $staffData['state_of_origin'] ?? null,
                'nationality' => $staffData['nationality'] ?? 'Nigerian',
                'passport_photo' => $staffData['passport_photo'] ?? $staffProfile->passport_photo,
                'employment_date' => $staffData['employment_date'],
                'designation' => $staffData['designation'],
                'department_id' => $staffData['department_id'] ?? null,
                'employment_status' => $staffData['employment_status'],
                'staff_type' => $staffData['staff_type'],
                'highest_qualification' => $staffData['highest_qualification'] ?? null,
            ]);

            // Update user account
            $staffProfile->user->update([
                'name' => $staffProfile->full_name,
                'email' => $staffData['email'],
            ]);

            // Update role if staff type changed
            if (isset($staffData['staff_type']) && $staffProfile->wasChanged('staff_type')) {
                $newRole = $this->determineRoleFromStaffType($staffData['staff_type']);
                $staffProfile->user->syncRoles([$newRole]);
            }

            $newData = [
                'full_name' => $staffProfile->full_name,
                'email' => $staffData['email'],
                'designation' => $staffData['designation'],
                'department_id' => $staffData['department_id'] ?? null,
                'employment_status' => $staffData['employment_status'],
            ];

            // Audit log
            $this->audit->log('staff_updated', $staffProfile, $oldData, $newData);

            return $staffProfile->fresh(['user', 'department']);
        });
    }

    /**
     * Delete staff profile
     */
    public function deleteStaff(StaffProfile $staffProfile): void
    {
        DB::transaction(function () use ($staffProfile) {
            $staffData = [
                'staff_id_number' => $staffProfile->staff_id_number,
                'full_name' => $staffProfile->full_name,
                'email' => $staffProfile->user->email,
            ];

            // Delete passport photo if exists
            if ($staffProfile->passport_photo) {
                Storage::disk('public')->delete($staffProfile->passport_photo);
            }

            // Delete user account (this will cascade delete the staff profile via foreign key)
            $user = $staffProfile->user;
            $staffProfile->delete();
            $user->delete();

            // Audit log
            $this->audit->log('staff_deleted', $staffProfile, $staffData, []);
        });
    }

    /**
     * Determine user role from staff type
     */
    protected function determineRoleFromStaffType(string $staffType): string
    {
        return match ($staffType) {
            'Teaching' => UserRole::Teacher->value,
            'Administrative' => UserRole::Principal->value, // Default administrative staff to Principal role
            'Non-Teaching' => UserRole::Teacher->value, // Default to Teacher role, can be changed manually
            default => UserRole::Teacher->value,
        };
    }

    /**
     * Get staff statistics for dashboard
     */
    public function getStaffStatistics(): array
    {
        return [
            'total_staff' => StaffProfile::count(),
            'active_staff' => StaffProfile::where('employment_status', EmploymentStatus::Active)->count(),
            'teaching_staff' => StaffProfile::where('staff_type', 'Teaching')->count(),
            'non_teaching_staff' => StaffProfile::where('staff_type', 'Non-Teaching')->count(),
            'administrative_staff' => StaffProfile::where('staff_type', 'Administrative')->count(),
            'staff_on_leave' => StaffProfile::where('employment_status', EmploymentStatus::OnLeave)->count(),
            'suspended_staff' => StaffProfile::where('employment_status', EmploymentStatus::Suspended)->count(),
        ];
    }
}
