<?php

namespace App\Services;

use App\Models\Examination;
use App\Models\ExaminationSchedule;
use Illuminate\Support\Collection;

class ExaminationService
{
    /**
     * Create a new examination.
     */
    public function createExamination(array $data): Examination
    {
        return Examination::create($data);
    }

    /**
     * Update an examination.
     */
    public function updateExamination(Examination $examination, array $data): Examination
    {
        $examination->update($data);
        return $examination->fresh();
    }

    /**
     * Delete an examination.
     */
    public function deleteExamination(Examination $examination): bool
    {
        return $examination->delete();
    }

    /**
     * Publish an examination.
     */
    public function publishExamination(Examination $examination): Examination
    {
        $examination->update(['is_published' => true]);
        return $examination->fresh();
    }

    /**
     * Unpublish an examination.
     */
    public function unpublishExamination(Examination $examination): Examination
    {
        $examination->update(['is_published' => false]);
        return $examination->fresh();
    }

    /**
     * Create an examination schedule.
     */
    public function createSchedule(array $data): ExaminationSchedule
    {
        return ExaminationSchedule::create($data);
    }

    /**
     * Update an examination schedule.
     */
    public function updateSchedule(ExaminationSchedule $schedule, array $data): ExaminationSchedule
    {
        $schedule->update($data);
        return $schedule->fresh();
    }

    /**
     * Delete an examination schedule.
     */
    public function deleteSchedule(ExaminationSchedule $schedule): bool
    {
        return $schedule->delete();
    }

    /**
     * Get examination schedules for a specific examination.
     */
    public function getExaminationSchedules(Examination $examination): Collection
    {
        return $examination->schedules()
            ->with(['subject', 'classArm.schoolClass', 'classArm.arm'])
            ->orderBy('scheduled_date')
            ->get();
    }

    /**
     * Get examination schedules for a class arm.
     */
    public function getClassArmSchedules(string $classArmId, string $examinationId): Collection
    {
        return ExaminationSchedule::where('class_arm_id', $classArmId)
            ->where('examination_id', $examinationId)
            ->with(['subject', 'examination'])
            ->orderBy('scheduled_date')
            ->get();
    }

    /**
     * Check if examination schedule conflicts exist.
     */
    public function hasScheduleConflict(array $data, ?string $excludeScheduleId = null): bool
    {
        $query = ExaminationSchedule::where('examination_id', $data['examination_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('class_arm_id', $data['class_arm_id']);

        if ($excludeScheduleId) {
            $query->where('id', '!=', $excludeScheduleId);
        }

        return $query->exists();
    }
}
