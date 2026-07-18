<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\Examination;
use App\Models\Subject;
use App\Models\Term;
use App\Services\ExaminationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExaminationController extends Controller
{
    public function __construct(
        protected ExaminationService $examinationService
    ) {}

    /**
     * Display a listing of examinations.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Examination::class);

        $query = Examination::with(['academicSession', 'term', 'creator'])
            ->latest();

        // Filter by session
        if ($request->filled('session_id')) {
            $query->where('academic_session_id', $request->session_id);
        }

        // Filter by term
        if ($request->filled('term_id')) {
            $query->where('term_id', $request->term_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $isPublished = $request->status === 'published';
            $query->where('is_published', $isPublished);
        }

        $examinations = $query->paginate(15);

        $sessions = AcademicSession::orderBy('label', 'desc')->get();
        $terms = Term::with('academicSession')->orderBy('created_at', 'desc')->get();

        return view('academic.examinations.index', compact('examinations', 'sessions', 'terms'));
    }

    /**
     * Show the form for creating a new examination.
     */
    public function create()
    {
        Gate::authorize('create', Examination::class);

        $sessions = AcademicSession::orderBy('label', 'desc')->get();
        $terms = Term::with('academicSession')->orderBy('created_at', 'desc')->get();

        return view('academic.examinations.create', compact('sessions', 'terms'));
    }

    /**
     * Store a newly created examination in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Examination::class);

        $validated = $request->validate([
            'session_id' => 'required|exists:academic_sessions,id',
            'term_id' => 'required|exists:terms,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
        ]);

        // Map session_id to academic_session_id for the model
        $validated['academic_session_id'] = $validated['session_id'];
        unset($validated['session_id']);

        // Add created_by field
        $validated['created_by'] = auth()->id();

        try {
            $examination = $this->examinationService->createExamination($validated);

            return redirect()
                ->route('academic.examinations.show', $examination)
                ->with('success', 'Examination created successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified examination.
     */
    public function show(Examination $examination)
    {
        Gate::authorize('view', $examination);

        $examination->load(['academicSession', 'term', 'creator', 'schedules.subject', 'schedules.classArm.schoolClass', 'schedules.classArm.arm']);

        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $classArms = ClassArm::with(['schoolClass', 'arm'])->get();

        return view('academic.examinations.show', compact('examination', 'subjects', 'classArms'));
    }

    /**
     * Show the form for editing the specified examination.
     */
    public function edit(Examination $examination)
    {
        Gate::authorize('update', $examination);

        $sessions = AcademicSession::orderBy('label', 'desc')->get();
        $terms = Term::with('academicSession')->orderBy('created_at', 'desc')->get();

        return view('academic.examinations.edit', compact('examination', 'sessions', 'terms'));
    }

    /**
     * Update the specified examination in storage.
     */
    public function update(Request $request, Examination $examination)
    {
        Gate::authorize('update', $examination);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
        ]);

        try {
            $updatedExamination = $this->examinationService->updateExamination(
                $examination,
                $validated
            );

            return redirect()
                ->route('academic.examinations.show', $updatedExamination)
                ->with('success', 'Examination updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified examination from storage.
     */
    public function destroy(Examination $examination)
    {
        Gate::authorize('delete', $examination);

        try {
            $this->examinationService->deleteExamination($examination);

            return redirect()
                ->route('academic.examinations.index')
                ->with('success', 'Examination deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Publish an examination.
     */
    public function publish(Examination $examination)
    {
        Gate::authorize('update', $examination);

        try {
            $examination->publish();

            return back()->with('success', 'Examination published successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Unpublish an examination.
     */
    public function unpublish(Examination $examination)
    {
        Gate::authorize('update', $examination);

        try {
            $examination->unpublish();

            return back()->with('success', 'Examination unpublished successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
