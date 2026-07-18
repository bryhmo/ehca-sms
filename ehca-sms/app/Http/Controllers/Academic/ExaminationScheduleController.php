<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\ClassArm;
use App\Models\Examination;
use App\Models\ExaminationSchedule;
use App\Models\Subject;
use App\Services\ExaminationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExaminationScheduleController extends Controller
{
    public function __construct(
        protected ExaminationService $examinationService
    ) {}

    /**
     * Store a newly created examination schedule.
     */
    public function store(Request $request, Examination $examination)
    {
        Gate::authorize('update', $examination);

        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class_arm_id' => 'required|exists:class_arms,id',
            'exam_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $validated['examination_id'] = $examination->id;
        $validated['scheduled_date'] = $validated['exam_date'];
        unset($validated['exam_date']);

        // Calculate duration in minutes from start_time and end_time
        $startTime = \Carbon\Carbon::parse($validated['start_time']);
        $endTime = \Carbon\Carbon::parse($validated['end_time']);
        $validated['duration_minutes'] = $startTime->diffInMinutes($endTime);

        try {
            $schedule = $this->examinationService->createSchedule($validated);

            return back()->with('success', 'Examination schedule added successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified examination schedule.
     */
    public function update(Request $request, Examination $examination, ExaminationSchedule $schedule)
    {
        Gate::authorize('update', $examination);

        $validated = $request->validate([
            'exam_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $validated['scheduled_date'] = $validated['exam_date'];
        unset($validated['exam_date']);

        // Calculate duration in minutes from start_time and end_time
        $startTime = \Carbon\Carbon::parse($validated['start_time']);
        $endTime = \Carbon\Carbon::parse($validated['end_time']);
        $validated['duration_minutes'] = $startTime->diffInMinutes($endTime);

        try {
            $updatedSchedule = $this->examinationService->updateSchedule(
                $schedule,
                $validated
            );

            return back()->with('success', 'Examination schedule updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified examination schedule.
     */
    public function destroy(Examination $examination, ExaminationSchedule $schedule)
    {
        Gate::authorize('update', $examination);

        try {
            $this->examinationService->deleteSchedule($schedule);

            return back()->with('success', 'Examination schedule removed successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
