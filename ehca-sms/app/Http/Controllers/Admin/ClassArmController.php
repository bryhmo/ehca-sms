<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignClassTeacherRequest;
use App\Http\Requests\Admin\StoreClassArmRequest;
use App\Models\AcademicSession;
use App\Models\Arm;
use App\Models\ClassArm;
use App\Models\ClassArmTeacher;
use App\Models\SchoolClass;
use App\Models\Term;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassArmController extends Controller
{
    public function __construct(protected AuditService $audit) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('manage-classes'), 403);

        $classArms = ClassArm::with(['schoolClass', 'arm', 'classArmTeachers.teacher'])
            ->orderBy('school_class_id')
            ->paginate(15)
            ->withQueryString();

        $classes  = SchoolClass::all();
        $arms     = Arm::all();
        $sessions = AcademicSession::orderByDesc('label')->get();
        $terms    = Term::with('academicSession')->orderByDesc('created_at')->get();
        $teachers = User::role('teacher')->orderBy('name')->get();

        return view('admin.class-arms.index', compact('classArms', 'classes', 'arms', 'sessions', 'terms', 'teachers'));
    }

    public function store(StoreClassArmRequest $request): RedirectResponse
    {
        $classArm = ClassArm::create([
            'school_class_id' => $request->school_class_id,
            'arm_id'          => $request->arm_id,
        ]);

        $this->audit->log('class_arm_created', $classArm, [], $classArm->toArray());

        return redirect()->route('admin.class-arms.index')
            ->with('success', 'Class-arm created successfully.');
    }

    public function destroy(ClassArm $classArm): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-classes'), 403);

        if ($classArm->studentClassAssignments()->exists() || $classArm->classArmSubjects()->exists()) {
            return redirect()->route('admin.class-arms.index')
                ->with('error', 'This class-arm cannot be deleted because it has linked records.');
        }

        $before = $classArm->toArray();
        $classArm->delete();

        $this->audit->log('class_arm_deleted', $classArm, $before, []);

        return redirect()->route('admin.class-arms.index')
            ->with('success', 'Class-arm deleted successfully.');
    }

    public function assignTeacher(AssignClassTeacherRequest $request, ClassArm $classArm): RedirectResponse
    {
        // Upsert: one class teacher per class-arm per session/term
        $assignment = ClassArmTeacher::updateOrCreate(
            [
                'class_arm_id'        => $classArm->id,
                'academic_session_id' => $request->academic_session_id,
                'term_id'             => $request->term_id,
            ],
            [
                'teacher_user_id' => $request->teacher_user_id,
            ]
        );

        $this->audit->log('class_teacher_assigned', $assignment, [], $assignment->toArray());

        return redirect()->route('admin.class-arms.index')
            ->with('success', 'Class teacher assigned successfully.');
    }

    public function updateTeacher(AssignClassTeacherRequest $request, ClassArm $classArm): RedirectResponse
    {
        return $this->assignTeacher($request, $classArm);
    }
}
