<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StudentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdmissionRequest;
use App\Http\Requests\Admin\UpdateAdmissionRequest;
use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\Student;
use App\Models\Term;
use App\Services\AdmissionService;
use App\Services\StudentStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    public function __construct(
        protected AdmissionService $admissionService,
        protected StudentStatusService $statusService
    ) {}

    /**
     * Display a listing of students
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('student.view'), 403);

        $query = Student::with(['guardian', 'currentClassAssignment.classArm.schoolClass', 'currentClassAssignment.classArm.arm']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('admission_number', 'like', "%{$search}%")
                  ->orWhere('student_id_number', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by class
        if ($request->filled('class_arm_id')) {
            $query->whereHas('currentClassAssignment', function ($q) use ($request) {
                $q->where('class_arm_id', $request->class_arm_id);
            });
        }

        // Filter by session
        if ($request->filled('session_id')) {
            $query->whereHas('currentClassAssignment', function ($q) use ($request) {
                $q->where('academic_session_id', $request->session_id);
            });
        }

        $students = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        $classArms = ClassArm::with(['schoolClass', 'arm'])->get();
        $sessions = AcademicSession::orderByDesc('label')->get();

        return view('admin.admissions.index', compact('students', 'classArms', 'sessions'));
    }

    /**
     * Show the form for creating a new student
     */
    public function create(): View
    {
        abort_unless(auth()->user()->can('student.create'), 403);

        $sessions = AcademicSession::orderByDesc('label')->get();
        $terms = Term::with('academicSession')->orderByDesc('created_at')->get();
        $classArms = ClassArm::with(['schoolClass', 'arm'])->get();

        return view('admin.admissions.create', compact('sessions', 'terms', 'classArms'));
    }

    /**
     * Store a newly created student
     */
    public function store(StoreAdmissionRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('student.create'), 403);

        $studentData = $request->only([
            'admission_number',
            'student_id_number',
            'full_name',
            'gender',
            'date_of_birth',
            'nationality',
            'state_of_origin',
            'lga',
            'religion',
            'home_address',
            'blood_group',
            'genotype',
            'allergies',
            'medical_conditions',
            'previous_school',
            'last_class_completed',
            'status',
        ]);

        // Add class assignment data
        $studentData['academic_session_id'] = $request->academic_session_id;
        $studentData['term_id'] = $request->term_id;
        $studentData['class_arm_id'] = $request->class_arm_id;

        $guardianData = $request->only([
            'father_name',
            'father_occupation',
            'mother_name',
            'mother_occupation',
            'guardian_name',
            'guardian_phone',
            'parent_phone',
            'parent_email',
        ]);

        $photo = $request->file('passport_photo');

        $student = $this->admissionService->admitStudent($studentData, $guardianData, $photo);

        return redirect()->route('admin.admissions.show', $student)
            ->with('success', "Student {$student->full_name} admitted successfully with admission number {$student->admission_number}.");
    }

    /**
     * Display the specified student
     */
    public function show(Student $admission): View
    {
        abort_unless(auth()->user()->can('student.view'), 403);

        $admission->load([
            'guardian',
            'currentClassAssignment.classArm.schoolClass',
            'currentClassAssignment.classArm.arm',
            'currentClassAssignment.academicSession',
            'currentClassAssignment.term',
            'classAssignments.classArm.schoolClass',
            'classAssignments.classArm.arm',
            'classAssignments.academicSession',
            'classAssignments.term',
            'statusHistory.changedBy',
            'transferHistory.oldClassArm.schoolClass',
            'transferHistory.oldClassArm.arm',
            'transferHistory.newClassArm.schoolClass',
            'transferHistory.newClassArm.arm',
            'transferHistory.oldSession',
            'transferHistory.newSession',
            'transferHistory.transferredBy',
            'promotionHistory.fromClassArm.schoolClass',
            'promotionHistory.fromClassArm.arm',
            'promotionHistory.toClassArm.schoolClass',
            'promotionHistory.toClassArm.arm',
            'promotionHistory.academicSession',
            'promotionHistory.promotedBy',
        ]);

        return view('admin.admissions.show', compact('admission'));
    }

    /**
     * Show the form for editing the specified student
     */
    public function edit(Student $admission): View
    {
        abort_unless(auth()->user()->can('student.update'), 403);

        $admission->load('guardian');
        $sessions = AcademicSession::orderByDesc('label')->get();
        $terms = Term::with('academicSession')->orderByDesc('created_at')->get();
        $classArms = ClassArm::with(['schoolClass', 'arm'])->get();

        return view('admin.admissions.edit', compact('admission', 'sessions', 'terms', 'classArms'));
    }

    /**
     * Update the specified student
     */
    public function update(UpdateAdmissionRequest $request, Student $admission): RedirectResponse
    {
        abort_unless(auth()->user()->can('student.update'), 403);

        // DIAGNOSTIC LOGGING - Verify route model binding works
        \Log::info('=== AdmissionController::update - Route Model Binding Verification ===');
        \Log::info('$admission->id: ' . ($admission->id ?? 'NULL'));
        \Log::info('$admission->exists: ' . ($admission->exists ? 'TRUE' : 'FALSE'));
        \Log::info('$admission->getKey(): ' . ($admission->getKey() ?? 'NULL'));

        $studentData = $request->only([
            'student_id_number',
            'full_name',
            'gender',
            'date_of_birth',
            'nationality',
            'state_of_origin',
            'lga',
            'religion',
            'home_address',
            'blood_group',
            'genotype',
            'allergies',
            'medical_conditions',
            'previous_school',
            'last_class_completed',
            'status',
        ]);

        $guardianData = $request->only([
            'father_name',
            'father_occupation',
            'mother_name',
            'mother_occupation',
            'guardian_name',
            'guardian_phone',
            'parent_phone',
            'parent_email',
        ]);

        $photo = $request->file('passport_photo');

        $admission = $this->admissionService->updateStudent($admission, $studentData, $guardianData, $photo);

        return redirect()->route('admin.admissions.show', $admission)
            ->with('success', 'Student profile updated successfully.');
    }

    /**
     * Remove the specified student
     */
    public function destroy(Student $admission): RedirectResponse
    {
        abort_unless(auth()->user()->can('student.delete'), 403);

        $this->admissionService->deleteStudent($admission);

        return redirect()->route('admin.admissions.index')
            ->with('success', 'Student deleted successfully.');
    }

    /**
     * Change student status
     */
    public function changeStatus(Request $request, Student $admission): RedirectResponse
    {
        abort_unless(auth()->user()->can('student.change_status'), 403);

        $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', array_column(StudentStatus::cases(), 'value'))],
            'reason' => ['nullable', 'string', 'max:500'],
            'effective_date' => ['nullable', 'date'],
        ]);

        try {
            $newStatus = StudentStatus::from($request->status);
            
            $this->statusService->changeStatus(
                $admission,
                $newStatus,
                $request->reason,
                $request->effective_date,
                auth()->id()
            );

            return redirect()->route('admin.admissions.show', $admission)
                ->with('success', "Student status changed to {$newStatus->value} successfully.");
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()
                ->withErrors(['status' => $e->getMessage()])
                ->withInput();
        }
    }
}
