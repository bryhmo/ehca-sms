<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudentTransferRequest;
use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\Student;
use App\Services\StudentTransferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentTransferController extends Controller
{
    public function __construct(
        protected StudentTransferService $transferService
    ) {}

    /**
     * Show the transfer form
     */
    public function create(Student $student): View
    {
        abort_unless(auth()->user()->can('student.transfer'), 403);

        return view('admin.students.transfer-create', [
            'student' => $student->load([
                'currentClassAssignment.classArm.schoolClass',
                'currentClassAssignment.classArm.arm',
                'currentClassAssignment.academicSession',
                'currentClassAssignment.term',
            ]),
            'classArms' => ClassArm::with('schoolClass', 'arm')->get(),
            'sessions' => AcademicSession::orderByDesc('label')->get(),
        ]);
    }

    /**
     * Store a new transfer
     */
    public function store(StoreStudentTransferRequest $request, Student $student): RedirectResponse
    {
        try {
            $classArm = ClassArm::findOrFail($request->new_class_arm_id);

            $this->transferService->transferStudent(
                student: $student,
                newClassArm: $classArm,
                newSessionId: $request->new_session_id,
                reason: $request->transfer_reason,
                transferDate: $request->transfer_date
            );

            return redirect()
                ->route('admin.admissions.show', $student)
                ->with('success', "Student {$student->full_name} has been transferred successfully.");

        } catch (\InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['transfer' => $e->getMessage()]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['transfer' => 'An error occurred while transferring the student.']);
        }
    }

    /**
     * Show transfer history
     */
    public function index(): View
    {
        abort_unless(auth()->user()->can('student.transfer'), 403);

        $transfers = \App\Models\StudentTransferHistory::with([
            'student',
            'oldClassArm.schoolClass',
            'oldClassArm.arm',
            'newClassArm.schoolClass',
            'newClassArm.arm',
            'oldSession',
            'newSession',
            'transferredBy'
        ])
        ->orderByDesc('transfer_date')
        ->paginate(20);

        return view('admin.students.transfers-index', compact('transfers'));
    }
}
