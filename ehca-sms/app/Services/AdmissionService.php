<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentClassAssignment;
use App\Models\StudentGuardian;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdmissionService
{
    public function __construct(
        protected AdmissionNumberGeneratorService $admissionNumberGenerator,
        protected AuditService $audit
    ) {}

    /**
     * Admit a new student with all details
     */
    public function admitStudent(array $studentData, array $guardianData, ?UploadedFile $photo = null): Student
    {
        return DB::transaction(function () use ($studentData, $guardianData, $photo) {
            // Generate admission number if not provided
            if (empty($studentData['admission_number'])) {
                $studentData['admission_number'] = $this->admissionNumberGenerator->generate();
            }

            // Handle passport photo upload
            if ($photo) {
                $studentData['passport_photo'] = $this->storePassportPhoto($photo);
            }

            // Create student record
            $student = Student::create($studentData);

            // Create guardian record
            $guardian = $student->guardian()->create($guardianData);

            // Create class assignment if session, term, and class are provided
            if (!empty($studentData['academic_session_id']) && 
                !empty($studentData['term_id']) && 
                !empty($studentData['class_arm_id'])) {
                
                StudentClassAssignment::create([
                    'student_id' => $student->id,
                    'class_arm_id' => $studentData['class_arm_id'],
                    'academic_session_id' => $studentData['academic_session_id'],
                    'term_id' => $studentData['term_id'],
                    'is_current' => true,
                ]);
            }

            // Audit log
            $this->audit->log('student_admitted', $student, [], $student->toArray());

            return $student->load(['guardian', 'currentClassAssignment']);
        });
    }

    /**
     * Update student profile
     */
    public function updateStudent(Student $student, array $studentData, ?array $guardianData = null, ?UploadedFile $photo = null): Student
    {
        return DB::transaction(function () use ($student, $studentData, $guardianData, $photo) {
            $before = $student->toArray();

            // Handle passport photo upload
            if ($photo) {
                // Delete old photo if exists
                if ($student->passport_photo) {
                    Storage::disk('public')->delete($student->passport_photo);
                }
                $studentData['passport_photo'] = $this->storePassportPhoto($photo);
            }

            // Update student
            $student->update($studentData);

            // Update guardian if guardian data is provided
            if ($guardianData) {
                $student->guardian()->updateOrCreate(
                    ['student_id' => $student->id],
                    $guardianData
                );
            }

            // Audit log
            $this->audit->log('student_updated', $student, $before, $student->fresh()->toArray());

            return $student->load(['guardian', 'currentClassAssignment']);
        });
    }

    /**
     * Change student status
     */
    public function changeStatus(Student $student, string $newStatus, ?string $reason = null): Student
    {
        $before = ['status' => $student->status];
        
        $student->update(['status' => $newStatus]);

        $this->audit->log('student_status_changed', $student, $before, [
            'status' => $newStatus,
            'reason' => $reason,
        ]);

        return $student;
    }

    /**
     * Assign student to a class
     */
    public function assignToClass(Student $student, string $classArmId, string $sessionId, string $termId): StudentClassAssignment
    {
        return DB::transaction(function () use ($student, $classArmId, $sessionId, $termId) {
            // Mark all previous assignments as not current
            StudentClassAssignment::where('student_id', $student->id)
                ->update(['is_current' => false]);

            // Create new assignment
            $assignment = StudentClassAssignment::create([
                'student_id' => $student->id,
                'class_arm_id' => $classArmId,
                'academic_session_id' => $sessionId,
                'term_id' => $termId,
                'is_current' => true,
            ]);

            $this->audit->log('student_class_assigned', $student, [], [
                'class_arm_id' => $classArmId,
                'session_id' => $sessionId,
                'term_id' => $termId,
            ]);

            return $assignment;
        });
    }

    /**
     * Transfer student to another class
     */
    public function transferClass(Student $student, string $newClassArmId, string $sessionId, string $termId, ?string $reason = null): StudentClassAssignment
    {
        $currentAssignment = $student->currentClassAssignment;
        
        $assignment = $this->assignToClass($student, $newClassArmId, $sessionId, $termId);

        $this->audit->log('student_transferred', $student, [
            'from_class' => $currentAssignment?->class_arm_id,
        ], [
            'to_class' => $newClassArmId,
            'reason' => $reason,
        ]);

        return $assignment;
    }

    /**
     * Store passport photo
     */
    protected function storePassportPhoto(UploadedFile $photo): string
    {
        // Store in public disk under student_photos directory
        return $photo->store('student_photos', 'public');
    }

    /**
     * Delete student (hard delete)
     */
    public function deleteStudent(Student $student): bool
    {
        return DB::transaction(function () use ($student) {
            $before = $student->toArray();

            // Delete photo if exists
            if ($student->passport_photo) {
                Storage::disk('public')->delete($student->passport_photo);
            }

            // Delete related records first
            $student->guardian()?->delete();
            $student->classAssignments()->delete();

            // Delete student
            $deleted = $student->delete();

            if ($deleted) {
                $this->audit->log('student_deleted', $student, $before, []);
            }

            return (bool) $deleted;
        });
    }
}
