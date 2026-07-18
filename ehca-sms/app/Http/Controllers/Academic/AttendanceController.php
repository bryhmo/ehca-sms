<?php

namespace App\Http\Controllers\Academic;

use App\Enums\AttendanceStatus;
use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\AttendanceRecord;
use App\Models\ClassArm;
use App\Models\Student;
use App\Models\Term;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(protected AuditService $auditService)
    {
        //
    }

    /**
     * Display a listing of attendance records.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AttendanceRecord::class);

        $query = AttendanceRecord::with(['student', 'classArm', 'academicSession', 'term', 'recorder']);

        // Filter by class arm
        if ($request->filled('class_arm_id')) {
            $query->where('class_arm_id', $request->class_arm_id);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by session
        if ($request->filled('academic_session_id')) {
            $query->where('academic_session_id', $request->academic_session_id);
        }

        // Filter by term
        if ($request->filled('term_id')) {
            $query->where('term_id', $request->term_id);
        }

        $attendanceRecords = $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $classArms = ClassArm::with(['schoolClass', 'arm'])->get();
        $sessions = AcademicSession::orderBy('label', 'desc')->get();
        $terms = Term::with('academicSession')->orderBy('opening_date', 'desc')->get();

        return view('academic.attendance.index', compact(
            'attendanceRecords',
            'classArms',
            'sessions',
            'terms'
        ));
    }

    /**
     * Show the form for bulk attendance entry.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', AttendanceRecord::class);

        $classArmId = $request->query('class_arm_id');
        $date = $request->query('date', now()->toDateString());

        $classArms = ClassArm::with(['schoolClass', 'arm'])->get();

        // If class arm is selected, get students and check authorization
        $students = null;
        $existingAttendance = collect();
        $classArm = null;

        if ($classArmId) {
            $classArm = ClassArm::with(['schoolClass', 'arm'])->findOrFail($classArmId);
            $this->authorize('createForClassArm', [AttendanceRecord::class, $classArm]);

            // Get active students in this class arm
            $students = Student::whereHas('currentClassAssignment', function ($query) use ($classArmId) {
                $query->where('class_arm_id', $classArmId)
                    ->where('is_current', true);
            })
                ->where('status', 'Active')
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get();

            // Get existing attendance for this date
            $existingAttendance = AttendanceRecord::where('class_arm_id', $classArmId)
                ->whereDate('date', $date)
                ->get()
                ->keyBy('student_id');
        }

        $activeSession = AcademicSession::where('is_active', true)->first();
        $activeTerm = Term::where('is_active', true)->first();

        return view('academic.attendance.create', compact(
            'classArms',
            'students',
            'existingAttendance',
            'classArm',
            'date',
            'activeSession',
            'activeTerm'
        ));
    }

    /**
     * Store bulk attendance records.
     */
    public function storeBulk(Request $request): RedirectResponse
    {
        $this->authorize('create', AttendanceRecord::class);

        $validated = $request->validate([
            'class_arm_id'        => 'required|exists:class_arms,id',
            'date'                => 'required|date|before_or_equal:today',
            'academic_session_id' => 'required|exists:academic_sessions,id',
            'term_id'             => 'required|exists:terms,id',
            'attendance'          => 'required|array',
            'attendance.*'        => 'required|in:Present,Absent,Late,Excused',
        ]);

        $classArm = ClassArm::findOrFail($validated['class_arm_id']);
        $this->authorize('createForClassArm', [AttendanceRecord::class, $classArm]);

        DB::beginTransaction();

        try {
            $recordedCount = 0;
            $updatedCount = 0;

            foreach ($validated['attendance'] as $studentId => $status) {
                // Check if attendance already exists for this student and date
                $existingRecord = AttendanceRecord::where('student_id', $studentId)
                    ->whereDate('date', $validated['date'])
                    ->first();

                if ($existingRecord) {
                    // Update existing record
                    $before = $existingRecord->toArray();
                    $existingRecord->update([
                        'status'      => $status,
                        'recorded_by' => auth()->id(),
                    ]);
                    $updatedCount++;

                    $this->auditService->log(
                        action: 'update',
                        record: $existingRecord,
                        before: $before,
                        after: $existingRecord->fresh()->toArray()
                    );
                } else {
                    // Create new record
                    $record = AttendanceRecord::create([
                        'student_id'          => $studentId,
                        'class_arm_id'        => $validated['class_arm_id'],
                        'academic_session_id' => $validated['academic_session_id'],
                        'term_id'             => $validated['term_id'],
                        'date'                => $validated['date'],
                        'status'              => $status,
                        'recorded_by'         => auth()->id(),
                    ]);
                    $recordedCount++;

                    $this->auditService->log(
                        action: 'create',
                        record: $record,
                        after: $record->toArray()
                    );
                }
            }

            DB::commit();

            $message = "Attendance recorded successfully. ";
            if ($recordedCount > 0) {
                $message .= "{$recordedCount} new records created. ";
            }
            if ($updatedCount > 0) {
                $message .= "{$updatedCount} records updated.";
            }

            return redirect()
                ->route('academic.attendance.create', [
                    'class_arm_id' => $validated['class_arm_id'],
                    'date'         => $validated['date'],
                ])
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to record attendance: '.$e->getMessage());
        }
    }

    /**
     * Display attendance statistics for a class.
     */
    public function classStats(Request $request, ClassArm $classArm): View
    {
        $this->authorize('view', [AttendanceRecord::class, new AttendanceRecord()]);

        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        // Get all students in the class
        $students = Student::whereHas('currentClassAssignment', function ($query) use ($classArm) {
            $query->where('class_arm_id', $classArm->id)
                ->where('is_current', true);
        })
            ->with(['attendanceRecords' => function ($query) use ($startDate, $endDate, $classArm) {
                $query->where('class_arm_id', $classArm->id)
                    ->whereBetween('date', [$startDate, $endDate]);
            }])
            ->get();

        // Calculate statistics for each student
        $statistics = $students->map(function ($student) {
            $records = $student->attendanceRecords;
            $total = $records->count();

            return [
                'student'           => $student,
                'total_days'        => $total,
                'present_count'     => $records->where('status', AttendanceStatus::Present)->count(),
                'absent_count'      => $records->where('status', AttendanceStatus::Absent)->count(),
                'late_count'        => $records->where('status', AttendanceStatus::Late)->count(),
                'excused_count'     => $records->where('status', AttendanceStatus::Excused)->count(),
                'attendance_rate'   => $total > 0 ? round(($records->whereIn('status', [AttendanceStatus::Present, AttendanceStatus::Late])->count() / $total) * 100, 2) : 0,
            ];
        });

        // Calculate class-wide statistics
        $classStats = [
            'total_students'    => $students->count(),
            'average_attendance_rate' => $statistics->avg('attendance_rate'),
            'total_present'     => $statistics->sum('present_count'),
            'total_absent'      => $statistics->sum('absent_count'),
            'total_late'        => $statistics->sum('late_count'),
            'total_excused'     => $statistics->sum('excused_count'),
        ];

        return view('academic.attendance.class-stats', compact(
            'classArm',
            'statistics',
            'classStats',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Display attendance history for a student.
     */
    public function studentHistory(Student $student): View
    {
        // Check authorization - admins and teachers can view, parents can view their own children
        if (auth()->user()->hasRole('parent')) {
            $this->authorize('view', $student);
        } else {
            $this->authorize('view', [AttendanceRecord::class, new AttendanceRecord()]);
        }

        $attendanceRecords = AttendanceRecord::where('student_id', $student->id)
            ->with(['classArm', 'academicSession', 'term', 'recorder'])
            ->orderBy('date', 'desc')
            ->paginate(50);

        // Calculate statistics
        $allRecords = AttendanceRecord::where('student_id', $student->id)->get();
        $totalDays = $allRecords->count();

        $statistics = [
            'total_days'        => $totalDays,
            'present_count'     => $allRecords->where('status', AttendanceStatus::Present)->count(),
            'absent_count'      => $allRecords->where('status', AttendanceStatus::Absent)->count(),
            'late_count'        => $allRecords->where('status', AttendanceStatus::Late)->count(),
            'excused_count'     => $allRecords->where('status', AttendanceStatus::Excused)->count(),
            'attendance_rate'   => $totalDays > 0 ? round(($allRecords->whereIn('status', [AttendanceStatus::Present, AttendanceStatus::Late])->count() / $totalDays) * 100, 2) : 0,
        ];

        return view('academic.attendance.student-history', compact(
            'student',
            'attendanceRecords',
            'statistics'
        ));
    }

    /**
     * Delete an attendance record.
     */
    public function destroy(AttendanceRecord $attendanceRecord): RedirectResponse
    {
        $this->authorize('delete', $attendanceRecord);

        DB::beginTransaction();

        try {
            $before = $attendanceRecord->toArray();
            
            $this->auditService->log(
                action: 'delete',
                record: $attendanceRecord,
                before: $before
            );

            $attendanceRecord->delete();

            DB::commit();

            return redirect()
                ->route('academic.attendance.index')
                ->with('success', 'Attendance record deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Failed to delete attendance record: '.$e->getMessage());
        }
    }
}
