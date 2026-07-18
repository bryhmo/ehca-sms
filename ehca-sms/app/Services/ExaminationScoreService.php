<?php

namespace App\Services;

use App\Models\ExaminationScore;
use App\Models\Examination;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ExaminationScoreService
{
    /**
     * Create a new examination score.
     */
    public function createScore(array $data): ExaminationScore
    {
        // Set entered_by to current user if not provided
        if (!isset($data['entered_by'])) {
            $data['entered_by'] = auth()->id();
        }
        
        // Set default status to draft if not provided
        if (!isset($data['status'])) {
            $data['status'] = 'draft';
        }
        
        $score = ExaminationScore::create($data);
        $score->computeResults();
        
        return $score->fresh();
    }

    /**
     * Update an examination score.
     */
    public function updateScore(ExaminationScore $score, array $data): ExaminationScore
    {
        $score->update($data);
        $score->computeResults();
        
        return $score->fresh();
    }

    /**
     * Delete an examination score.
     */
    public function deleteScore(ExaminationScore $score): bool
    {
        return (bool) $score->delete();
    }

    /**
     * Submit a score for approval.
     */
    public function submitScore(ExaminationScore $score): ExaminationScore
    {
        $score->submit();
        return $score->fresh();
    }

    /**
     * Approve a score.
     */
    public function approveScore(ExaminationScore $score, string $approverId): ExaminationScore
    {
        $score->approve($approverId);
        return $score->fresh();
    }

    /**
     * Return a score to draft status.
     */
    public function returnScoreToDraft(ExaminationScore $score): ExaminationScore
    {
        $score->returnToDraft();
        return $score->fresh();
    }

    /**
     * Get scores for a specific examination.
     */
    public function getExaminationScores(string $examinationId, array $filters = []): Collection
    {
        $query = ExaminationScore::where('examination_id', $examinationId)
            ->with(['student', 'subject', 'classArm', 'enteredBy']);

        if (!empty($filters['class_arm_id'])) {
            $query->where('class_arm_id', $filters['class_arm_id']);
        }

        if (!empty($filters['subject_id'])) {
            $query->where('subject_id', $filters['subject_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('total_score', 'desc')->get();
    }

    /**
     * Get scores for a specific student in an examination.
     */
    public function getStudentScores(string $studentId, string $examinationId): Collection
    {
        return ExaminationScore::where('student_id', $studentId)
            ->where('examination_id', $examinationId)
            ->with(['subject', 'examination'])
            ->orderBy('subject_id')
            ->get();
    }

    /**
     * Calculate subject average for an examination.
     */
    public function getSubjectAverage(string $examinationId, string $subjectId, ?string $classArmId = null): float
    {
        $query = ExaminationScore::where('examination_id', $examinationId)
            ->where('subject_id', $subjectId)
            ->where('status', 'approved');

        if ($classArmId) {
            $query->where('class_arm_id', $classArmId);
        }

        return round($query->avg('total_score') ?? 0, 2);
    }

    /**
     * Calculate class average for an examination.
     */
    public function getClassAverage(string $examinationId, string $classArmId): float
    {
        $average = ExaminationScore::where('examination_id', $examinationId)
            ->where('class_arm_id', $classArmId)
            ->where('status', 'approved')
            ->avg('total_score');

        return round($average ?? 0, 2);
    }

    /**
     * Get highest score in a subject.
     */
    public function getHighestScore(string $examinationId, string $subjectId, ?string $classArmId = null): ?float
    {
        $query = ExaminationScore::where('examination_id', $examinationId)
            ->where('subject_id', $subjectId)
            ->where('status', 'approved');

        if ($classArmId) {
            $query->where('class_arm_id', $classArmId);
        }

        $max = $query->max('total_score');
        return $max ? round($max, 2) : null;
    }

    /**
     * Get lowest score in a subject.
     */
    public function getLowestScore(string $examinationId, string $subjectId, ?string $classArmId = null): ?float
    {
        $query = ExaminationScore::where('examination_id', $examinationId)
            ->where('subject_id', $subjectId)
            ->where('status', 'approved');

        if ($classArmId) {
            $query->where('class_arm_id', $classArmId);
        }

        $min = $query->min('total_score');
        return $min ? round($min, 2) : null;
    }

    /**
     * Calculate pass rate for a subject.
     */
    public function getPassRate(string $examinationId, string $subjectId, ?string $classArmId = null, float $passMark = 40.0): float
    {
        $query = ExaminationScore::where('examination_id', $examinationId)
            ->where('subject_id', $subjectId)
            ->where('status', 'approved');

        if ($classArmId) {
            $query->where('class_arm_id', $classArmId);
        }

        $total = $query->count();
        if ($total === 0) {
            return 0;
        }

        $passed = $query->where('total_score', '>=', $passMark)->count();

        return round(($passed / $total) * 100, 2);
    }

    /**
     * Get examination analytics.
     */
    public function getExaminationAnalytics(string $examinationId, ?string $classArmId = null): array
    {
        $query = ExaminationScore::where('examination_id', $examinationId)
            ->where('status', 'approved');

        if ($classArmId) {
            $query->where('class_arm_id', $classArmId);
        }

        $scores = $query->get();

        if ($scores->isEmpty()) {
            return [
                'total_students' => 0,
                'average_score' => 0,
                'highest_score' => 0,
                'lowest_score' => 0,
                'pass_rate' => 0,
                'grade_distribution' => [],
            ];
        }

        $gradeDistribution = $scores->groupBy('grade')->map(fn ($group) => $group->count())->toArray();

        return [
            'total_students' => $scores->count(),
            'average_score' => round($scores->avg('total_score'), 2),
            'highest_score' => round($scores->max('total_score'), 2),
            'lowest_score' => round($scores->min('total_score'), 2),
            'pass_rate' => round(($scores->where('total_score', '>=', 40)->count() / $scores->count()) * 100, 2),
            'grade_distribution' => $gradeDistribution,
        ];
    }

    /**
     * Bulk submit scores for a teacher.
     */
    public function bulkSubmitScores(array $scoreIds, string $teacherId): int
    {
        return ExaminationScore::whereIn('id', $scoreIds)
            ->where('entered_by', $teacherId)
            ->where('status', 'draft')
            ->get()
            ->each(fn ($score) => $score->submit())
            ->count();
    }

    /**
     * Bulk approve scores.
     */
    public function bulkApproveScores(array $scoreIds, string $approverId): int
    {
        return ExaminationScore::whereIn('id', $scoreIds)
            ->where('status', 'submitted')
            ->get()
            ->each(fn ($score) => $score->approve($approverId))
            ->count();
    }
}
