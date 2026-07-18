<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExaminationScoreRequest;
use App\Models\ExaminationScore;
use App\Models\Examination;
use App\Services\ExaminationScoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExaminationScoreController extends Controller
{
    public function __construct(
        protected ExaminationScoreService $scoreService
    ) {}

    /**
     * Display a listing of scores for an examination.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', ExaminationScore::class);

        $filters = $request->only(['examination_id', 'class_arm_id', 'subject_id', 'status']);
        
        $scores = $this->scoreService->getExaminationScores(
            $request->input('examination_id'),
            $filters
        );

        return response()->json($scores);
    }

    /**
     * Store a newly created score.
     */
    public function store(StoreExaminationScoreRequest $request)
    {
        Gate::authorize('create', ExaminationScore::class);

        $validated = $request->validated();
        
        // Check if teacher is authorized for this subject and class
        if (auth()->user()->role === \App\Enums\UserRole::Teacher) {
            $staffProfile = auth()->user()->staffProfile;
            
            if (!$staffProfile || !$staffProfile->teacherSubjects()
                ->where('subject_id', $validated['subject_id'])
                ->where('class_arm_id', $validated['class_arm_id'])
                ->exists()) {
                abort(403, 'You are not assigned to teach this subject for this class.');
            }
        }

        try {
            $score = $this->scoreService->createScore($validated);

            return response()->json([
                'message' => 'Score created successfully.',
                'score' => $score,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create score.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified score.
     */
    public function show(ExaminationScore $score)
    {
        Gate::authorize('view', $score);

        $score->load(['student', 'subject', 'examination', 'classArm', 'enteredBy', 'approvedBy']);

        return response()->json($score);
    }

    /**
     * Update the specified score.
     */
    public function update(StoreExaminationScoreRequest $request, ExaminationScore $score)
    {
        // Check authorization explicitly - this throws AuthorizationException if denied
        Gate::authorize('update', $score);
        
        $validated = $request->validated();

        $updatedScore = $this->scoreService->updateScore($score, $validated);

        return response()->json([
            'message' => 'Score updated successfully.',
            'score' => $updatedScore,
        ]);
    }

    /**
     * Remove the specified score.
     */
    public function destroy(ExaminationScore $score)
    {
        // Check authorization - throws AuthorizationException if denied
        Gate::authorize('delete', $score);

        $this->scoreService->deleteScore($score);

        return response()->json([
            'message' => 'Score deleted successfully.',
        ]);
    }

    /**
     * Submit a score for approval.
     */
    public function submit(ExaminationScore $score)
    {
        Gate::authorize('submit', $score);

        try {
            $submittedScore = $this->scoreService->submitScore($score);

            return response()->json([
                'message' => 'Score submitted for approval successfully.',
                'score' => $submittedScore,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to submit score.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Approve a score.
     */
    public function approve(ExaminationScore $score)
    {
        Gate::authorize('approve', $score);

        try {
            $approvedScore = $this->scoreService->approveScore($score, auth()->id());

            return response()->json([
                'message' => 'Score approved successfully.',
                'score' => $approvedScore,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to approve score.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Return a score to draft status.
     */
    public function returnToDraft(ExaminationScore $score)
    {
        Gate::authorize('returnToDraft', $score);

        try {
            $draftScore = $this->scoreService->returnScoreToDraft($score);

            return response()->json([
                'message' => 'Score returned to draft successfully.',
                'score' => $draftScore,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to return score to draft.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get analytics for an examination.
     */
    public function analytics(Request $request, Examination $examination)
    {
        Gate::authorize('viewAny', ExaminationScore::class);

        $classArmId = $request->input('class_arm_id');
        $analytics = $this->scoreService->getExaminationAnalytics($examination->id, $classArmId);

        return response()->json($analytics);
    }

    /**
     * Get subject statistics.
     */
    public function subjectStats(Request $request)
    {
        Gate::authorize('viewAny', ExaminationScore::class);

        $examinationId = $request->input('examination_id');
        $subjectId = $request->input('subject_id');
        $classArmId = $request->input('class_arm_id');

        $stats = [
            'average' => $this->scoreService->getSubjectAverage($examinationId, $subjectId, $classArmId),
            'highest' => $this->scoreService->getHighestScore($examinationId, $subjectId, $classArmId),
            'lowest' => $this->scoreService->getLowestScore($examinationId, $subjectId, $classArmId),
            'pass_rate' => $this->scoreService->getPassRate($examinationId, $subjectId, $classArmId),
        ];

        return response()->json($stats);
    }

    /**
     * Bulk submit scores.
     */
    public function bulkSubmit(Request $request)
    {
        Gate::authorize('create', ExaminationScore::class);

        $validated = $request->validate([
            'score_ids' => 'required|array',
            'score_ids.*' => 'exists:examination_scores,id',
        ]);

        try {
            $count = $this->scoreService->bulkSubmitScores(
                $validated['score_ids'],
                auth()->id()
            );

            return response()->json([
                'message' => "{$count} scores submitted successfully.",
                'count' => $count,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to bulk submit scores.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk approve scores.
     */
    public function bulkApprove(Request $request)
    {
        Gate::authorize('viewAny', ExaminationScore::class);

        $validated = $request->validate([
            'score_ids' => 'required|array',
            'score_ids.*' => 'exists:examination_scores,id',
        ]);

        try {
            $count = $this->scoreService->bulkApproveScores(
                $validated['score_ids'],
                auth()->id()
            );

            return response()->json([
                'message' => "{$count} scores approved successfully.",
                'count' => $count,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to bulk approve scores.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
