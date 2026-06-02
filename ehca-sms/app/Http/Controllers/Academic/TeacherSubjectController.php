<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\Academic\AssignTeacherToSubjectRequest;
use App\Models\ClassArmSubject;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherSubjectController extends Controller
{
    public function __construct(protected AuditService $audit) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('manage-subjects'), 403);

        $assignments = ClassArmSubject::with([
            'classArm.schoolClass',
            'classArm.arm',
            'subject',
            'academicSession',
            'term',
            'teacher',
        ])
            ->paginate(20)
            ->withQueryString();

        $teachers = User::role('teacher')->orderBy('name')->get();

        return view('academic.subjects.teacher-assign', compact('assignments', 'teachers'));
    }

    public function store(AssignTeacherToSubjectRequest $request): RedirectResponse
    {
        $assignment = ClassArmSubject::findOrFail($request->class_arm_subject_id);

        $before = ['teacher_user_id' => $assignment->teacher_user_id];
        $assignment->update(['teacher_user_id' => $request->teacher_user_id]);

        $this->audit->log('teacher_assigned_to_subject', $assignment, $before, ['teacher_user_id' => $request->teacher_user_id]);

        return redirect()->route('academic.teacher-subjects.index')
            ->with('success', 'Teacher assigned to subject successfully.');
    }

    public function destroy(ClassArmSubject $teacherSubject): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-subjects'), 403);

        $before = ['teacher_user_id' => $teacherSubject->teacher_user_id];
        $teacherSubject->update(['teacher_user_id' => null]);

        $this->audit->log('teacher_unassigned_from_subject', $teacherSubject, $before, ['teacher_user_id' => null]);

        return redirect()->route('academic.teacher-subjects.index')
            ->with('success', 'Teacher removed from subject.');
    }
}
