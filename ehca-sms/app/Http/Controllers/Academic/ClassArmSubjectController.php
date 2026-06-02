<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\Academic\BulkStoreClassArmSubjectRequest;
use App\Http\Requests\Academic\StoreClassArmSubjectRequest;
use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\ClassArmSubject;
use App\Models\Subject;
use App\Models\Term;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClassArmSubjectController extends Controller
{
    public function __construct(protected AuditService $audit) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('manage-subjects'), 403);

        $sessions  = AcademicSession::orderByDesc('label')->get();
        $terms     = Term::with('academicSession')->orderByDesc('created_at')->get();
        $classArms = ClassArm::with(['schoolClass', 'arm'])->get();
        $subjects  = Subject::where('is_active', true)->orderBy('name')->get();

        $assignments = ClassArmSubject::with(['classArm.schoolClass', 'classArm.arm', 'subject', 'academicSession', 'term'])
            ->when($request->session_id, fn ($q) => $q->where('academic_session_id', $request->session_id))
            ->when($request->term_id, fn ($q) => $q->where('term_id', $request->term_id))
            ->paginate(20)
            ->withQueryString();

        return view('academic.subjects.assign', compact('sessions', 'terms', 'classArms', 'subjects', 'assignments'));
    }

    public function store(StoreClassArmSubjectRequest $request): RedirectResponse
    {
        $exists = ClassArmSubject::where([
            'class_arm_id'        => $request->class_arm_id,
            'subject_id'          => $request->subject_id,
            'academic_session_id' => $request->academic_session_id,
            'term_id'             => $request->term_id,
        ])->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'This subject is already assigned to this class-arm for the selected session and term.');
        }

        $assignment = ClassArmSubject::create($request->validated());

        $this->audit->log('subject_assigned_to_class_arm', $assignment, [], $assignment->toArray());

        return redirect()->route('academic.class-arm-subjects.index')
            ->with('success', 'Subject assigned successfully.');
    }

    public function destroy(ClassArmSubject $classArmSubject): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-subjects'), 403);

        $before = $classArmSubject->toArray();
        $classArmSubject->delete();

        $this->audit->log('subject_unassigned_from_class_arm', $classArmSubject, $before, []);

        return redirect()->route('academic.class-arm-subjects.index')
            ->with('success', 'Subject assignment removed.');
    }

    public function bulkStore(BulkStoreClassArmSubjectRequest $request): RedirectResponse
    {
        $created = 0;
        $skipped = 0;

        DB::transaction(function () use ($request, &$created, &$skipped) {
            foreach ($request->assignments as $data) {
                $exists = ClassArmSubject::where([
                    'class_arm_id'        => $data['class_arm_id'],
                    'subject_id'          => $data['subject_id'],
                    'academic_session_id' => $data['academic_session_id'],
                    'term_id'             => $data['term_id'],
                ])->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                $assignment = ClassArmSubject::create($data);
                $this->audit->log('subject_assigned_to_class_arm', $assignment, [], $assignment->toArray());
                $created++;
            }
        });

        $message = "{$created} subject(s) assigned.";
        if ($skipped > 0) {
            $message .= " {$skipped} duplicate(s) skipped.";
        }

        return redirect()->route('academic.class-arm-subjects.index')
            ->with('success', $message);
    }
}
