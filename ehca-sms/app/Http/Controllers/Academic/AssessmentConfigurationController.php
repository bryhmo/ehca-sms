<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\AssessmentConfiguration;
use App\Models\Subject;
use App\Models\Term;
use App\Services\AssessmentConfigurationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AssessmentConfigurationController extends Controller
{
    public function __construct(
        protected AssessmentConfigurationService $assessmentConfigurationService
    ) {}

    /**
     * Display a listing of assessment configurations.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', AssessmentConfiguration::class);

        $query = AssessmentConfiguration::with(['subject', 'academicSession', 'term'])
            ->latest();

        // Filter by subject
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        // Filter by session
        if ($request->filled('session_id')) {
            $query->where('academic_session_id', $request->session_id);
        }

        // Filter by term
        if ($request->filled('term_id')) {
            $query->where('term_id', $request->term_id);
        }

        $configurations = $query->paginate(15);

        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $sessions = AcademicSession::orderBy('label', 'desc')->get();
        $terms = Term::with('academicSession')->orderBy('created_at', 'desc')->get();

        return view('academic.assessment-configurations.index', compact('configurations', 'subjects', 'sessions', 'terms'));
    }

    /**
     * Show the form for creating a new assessment configuration.
     */
    public function create()
    {
        Gate::authorize('create', AssessmentConfiguration::class);

        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $sessions = AcademicSession::orderBy('label', 'desc')->get();
        $terms = Term::with('academicSession')->orderBy('created_at', 'desc')->get();

        return view('academic.assessment-configurations.create', compact('subjects', 'sessions', 'terms'));
    }

    /**
     * Store a newly created assessment configuration in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', AssessmentConfiguration::class);

        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'session_id' => 'required|exists:academic_sessions,id',
            'term_id' => 'required|exists:terms,id',
            'assignment_weight' => 'required|integer|min:0|max:100',
            'class_test_weight' => 'required|integer|min:0|max:100',
            'project_weight' => 'required|integer|min:0|max:100',
            'mid_term_weight' => 'required|integer|min:0|max:100',
            'examination_weight' => 'required|integer|min:0|max:100',
        ]);

        // Map session_id to academic_session_id for service
        $validated['academic_session_id'] = $validated['session_id'];
        unset($validated['session_id']);

        // Add configured_by field
        $validated['configured_by'] = auth()->id();

        try {
            $configuration = $this->assessmentConfigurationService->configureAssessment($validated);

            return redirect()
                ->route('academic.assessment-configurations.index')
                ->with('success', 'Assessment configuration created successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified assessment configuration.
     */
    public function show(AssessmentConfiguration $assessmentConfiguration)
    {
        Gate::authorize('view', $assessmentConfiguration);

        $assessmentConfiguration->load(['subject', 'academicSession', 'term']);

        return view('academic.assessment-configurations.show', compact('assessmentConfiguration'));
    }

    /**
     * Show the form for editing the specified assessment configuration.
     */
    public function edit(AssessmentConfiguration $assessmentConfiguration)
    {
        Gate::authorize('update', $assessmentConfiguration);

        $assessmentConfiguration->load(['subject', 'academicSession', 'term']);

        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $sessions = AcademicSession::orderBy('label', 'desc')->get();
        $terms = Term::with('academicSession')->orderBy('created_at', 'desc')->get();

        return view('academic.assessment-configurations.edit', compact('assessmentConfiguration', 'subjects', 'sessions', 'terms'));
    }

    /**
     * Update the specified assessment configuration in storage.
     */
    public function update(Request $request, AssessmentConfiguration $assessmentConfiguration)
    {
        Gate::authorize('update', $assessmentConfiguration);

        $validated = $request->validate([
            'assignment_weight' => 'required|integer|min:0|max:100',
            'class_test_weight' => 'required|integer|min:0|max:100',
            'project_weight' => 'required|integer|min:0|max:100',
            'mid_term_weight' => 'required|integer|min:0|max:100',
            'examination_weight' => 'required|integer|min:0|max:100',
        ]);

        try {
            $updatedConfiguration = $this->assessmentConfigurationService->updateConfiguration(
                $assessmentConfiguration,
                $validated
            );

            return redirect()
                ->route('academic.assessment-configurations.index')
                ->with('success', 'Assessment configuration updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified assessment configuration from storage.
     */
    public function destroy(AssessmentConfiguration $assessmentConfiguration)
    {
        Gate::authorize('delete', $assessmentConfiguration);

        try {
            $this->assessmentConfigurationService->deleteConfiguration($assessmentConfiguration);

            return redirect()
                ->route('academic.assessment-configurations.index')
                ->with('success', 'Assessment configuration deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
