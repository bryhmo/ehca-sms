<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EmploymentStatus;
use App\Http\Controllers\Controller;
use App\Models\StaffProfile;
use App\Services\StaffStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Enum;

class StaffStatusController extends Controller
{
    public function __construct(protected StaffStatusService $statusService)
    {
    }

    /**
     * Store a new status change
     */
    public function store(Request $request, StaffProfile $staffProfile): RedirectResponse
    {
        $this->authorize('changeStatus', $staffProfile);

        $validated = $request->validate([
            'new_status' => ['required', new Enum(EmploymentStatus::class)],
            'reason' => ['nullable', 'string', 'max:1000'],
            'effective_date' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        try {
            $newStatus = EmploymentStatus::from($validated['new_status']);
            
            $this->statusService->changeStatus(
                $staffProfile,
                $newStatus,
                $validated['reason'] ?? null,
                $validated['effective_date'] ?? null
            );

            return back()->with('success', 'Staff status updated successfully.');
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['new_status' => $e->getMessage()]);
        }
    }

    /**
     * Show status history for a staff member
     */
    public function history(StaffProfile $staffProfile)
    {
        $this->authorize('view', $staffProfile);

        $history = $staffProfile->statusHistory()
            ->with('changedBy')
            ->orderByDesc('effective_date')
            ->paginate(20);

        return view('admin.staff.status-history', compact('staffProfile', 'history'));
    }
}
