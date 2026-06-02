<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PromotionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudentPromotionRequest;
use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\Student;
use App\Services\StudentPromotionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentPromotionController extends Controller
{
    public function __construct(
        protected StudentPromotionService $promotionService
    ) {}

    /**
     * Show the promotion form
     */
    public function create(Student $student): View
    {
        abort_unless(auth()->user()->can('student.promote'), 403);

        return view('admin.students.promote-create', [
            'student' => $student->load('currentClassAssignment.classArm.schoolClass', 'currentClassAssignment.classArm.arm', 'currentClassAssignment.academicSession', 'currentClassAssignment.term'),
            'classArms' => ClassArm::with('schoolClass', 'arm')->get(),
            'sessions' => AcademicSession::orderByDesc('label')->get(),
            'promotionStatuses' => PromotionStatus::cases(),
        ]);
    }

    /**
     * Store a new promotion
     */
    public function store(StoreStudentPromotionRequest $request, Student $student): RedirectResponse
    {
        try {
            $toClassArm = ClassArm::findOrFail($request->to_class_arm_id);
            $promotionStatus = PromotionStatus::from($request->promotion_status);

            $this->promotionService->promoteStudent(
                student: $student,
                toClassArm: $toClassArm,
                sessionId: $request->academic_session_id,
                promotionStatus: $promotionStatus,
                remarks: $request->remarks,
                promotionDate: $request->promotion_date
            );

            return redirect()
                ->route('admin.admissions.show', $student)
                ->with('success', 'Student promoted successfully.');

        } catch (\InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['promotion' => $e->getMessage()]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['promotion' => 'An error occurred while promoting the student.']);
        }
    }

    /**
     * Show promotion history
     */
    public function index(): View
    {
        abort_unless(auth()->user()->can('student.promote'), 403);

        $promotions = \App\Models\PromotionHistory::with([
            'student',
            'fromClassArm.schoolClass',
            'fromClassArm.arm',
            'toClassArm.schoolClass',
            'toClassArm.arm',
            'academicSession',
            'promotedBy'
        ])
        ->orderByDesc('promotion_date')
        ->paginate(20);

        return view('admin.students.promotions-index', compact('promotions'));
    }
}
