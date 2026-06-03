<?php

namespace App\Services;

use App\Models\StaffQualification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StaffQualificationService
{
    public function __construct(
        protected AuditService $audit
    ) {}

    /**
     * Create a new staff qualification
     */
    public function createQualification(array $qualificationData, ?UploadedFile $certificate = null): StaffQualification
    {
        return DB::transaction(function () use ($qualificationData, $certificate) {
            // Handle certificate upload
            $certificatePath = null;
            if ($certificate) {
                $certificatePath = $certificate->store('staff/certificates', 'public');
            }

            // Create qualification
            $qualification = StaffQualification::create([
                'staff_profile_id' => $qualificationData['staff_profile_id'],
                'qualification_type' => $qualificationData['qualification_type'],
                'qualification_name' => $qualificationData['qualification_name'],
                'institution' => $qualificationData['institution'],
                'course_of_study' => $qualificationData['course_of_study'] ?? null,
                'year_obtained' => $qualificationData['year_obtained'],
                'grade' => $qualificationData['grade'] ?? null,
                'certificate_number' => $qualificationData['certificate_number'] ?? null,
                'certificate_file' => $certificatePath,
                'remarks' => $qualificationData['remarks'] ?? null,
            ]);

            // Audit log
            $this->audit->log('qualification_created', $qualification, [], [
                'staff_profile_id' => $qualificationData['staff_profile_id'],
                'qualification_type' => $qualificationData['qualification_type'],
                'qualification_name' => $qualificationData['qualification_name'],
                'institution' => $qualificationData['institution'],
                'year_obtained' => $qualificationData['year_obtained'],
            ]);

            return $qualification->load('staffProfile');
        });
    }

    /**
     * Update existing staff qualification
     */
    public function updateQualification(
        StaffQualification $qualification,
        array $qualificationData,
        ?UploadedFile $certificate = null
    ): StaffQualification {
        return DB::transaction(function () use ($qualification, $qualificationData, $certificate) {
            $oldData = [
                'qualification_type' => $qualification->qualification_type,
                'qualification_name' => $qualification->qualification_name,
                'institution' => $qualification->institution,
                'year_obtained' => $qualification->year_obtained,
            ];

            // Handle certificate upload
            if ($certificate) {
                // Delete old certificate if exists
                if ($qualification->certificate_file) {
                    Storage::disk('public')->delete($qualification->certificate_file);
                }
                $qualificationData['certificate_file'] = $certificate->store('staff/certificates', 'public');
            }

            // Update qualification
            $qualification->update([
                'qualification_type' => $qualificationData['qualification_type'],
                'qualification_name' => $qualificationData['qualification_name'],
                'institution' => $qualificationData['institution'],
                'course_of_study' => $qualificationData['course_of_study'] ?? null,
                'year_obtained' => $qualificationData['year_obtained'],
                'grade' => $qualificationData['grade'] ?? null,
                'certificate_number' => $qualificationData['certificate_number'] ?? null,
                'certificate_file' => $qualificationData['certificate_file'] ?? $qualification->certificate_file,
                'remarks' => $qualificationData['remarks'] ?? null,
            ]);

            $newData = [
                'qualification_type' => $qualification->qualification_type,
                'qualification_name' => $qualification->qualification_name,
                'institution' => $qualification->institution,
                'year_obtained' => $qualification->year_obtained,
            ];

            // Audit log
            $this->audit->log('qualification_updated', $qualification, $oldData, $newData);

            return $qualification->fresh('staffProfile');
        });
    }

    /**
     * Delete staff qualification
     */
    public function deleteQualification(StaffQualification $qualification): void
    {
        DB::transaction(function () use ($qualification) {
            $qualificationData = [
                'staff_profile_id' => $qualification->staff_profile_id,
                'qualification_type' => $qualification->qualification_type,
                'qualification_name' => $qualification->qualification_name,
                'institution' => $qualification->institution,
            ];

            // Delete certificate file if exists
            if ($qualification->certificate_file) {
                Storage::disk('public')->delete($qualification->certificate_file);
            }

            // Delete qualification
            $qualification->delete();

            // Audit log
            $this->audit->log('qualification_deleted', $qualification, $qualificationData, []);
        });
    }

    /**
     * Delete certificate file only
     */
    public function deleteCertificate(StaffQualification $qualification): void
    {
        DB::transaction(function () use ($qualification) {
            if ($qualification->certificate_file) {
                Storage::disk('public')->delete($qualification->certificate_file);
                
                $oldData = ['certificate_file' => $qualification->certificate_file];
                
                $qualification->update(['certificate_file' => null]);

                // Audit log
                $this->audit->log('qualification_certificate_deleted', $qualification, $oldData, ['certificate_file' => null]);
            }
        });
    }

    /**
     * Get qualification statistics for dashboard
     */
    public function getQualificationStatistics(): array
    {
        $totalQualifications = StaffQualification::count();
        $staffWithQualifications = StaffQualification::distinct('staff_profile_id')->count('staff_profile_id');
        
        // Get total staff count
        $totalStaff = \App\Models\StaffProfile::count();
        $staffWithoutQualifications = $totalStaff - $staffWithQualifications;

        // Get qualification type distribution
        $qualificationDistribution = StaffQualification::select('qualification_type', DB::raw('count(*) as count'))
            ->groupBy('qualification_type')
            ->pluck('count', 'qualification_type')
            ->toArray();

        return [
            'total_qualifications' => $totalQualifications,
            'staff_with_qualifications' => $staffWithQualifications,
            'staff_without_qualifications' => $staffWithoutQualifications,
            'qualification_distribution' => $qualificationDistribution,
        ];
    }
}
