<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EmploymentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEmploymentHistoryRequest;
use App\Http\Requests\Admin\UpdateEmploymentHistoryRequest;
use App\Models\Department;
use App\Models\EmploymentHistory;
use App\Models\StaffProfile;
use App\Services\EmploymentHistoryService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmploymentHistoryController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        protected EmploymentHistoryService $employmentService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', EmploymentHistory::class);

        $query = EmploymentHistory::with(['staffProfile.user', 'department']);

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('position', 'like', "%{$search}%")
                    ->orWhereHas('staffProfile', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('department', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by employment type
        if ($employmentType = $request->input('employment_type')) {
            $query->where('employment_type', $employmentType);
        }

        // Filter by department
        if ($departmentId = $request->input('department_id')) {
            $query->where('department_id', $departmentId);
        }

        // Filter by staff member
        if ($staffProfileId = $request->input('staff_profile_id')) {
            $query->where('staff_profile_id', $staffProfileId);
        }

        // Filter by active/inactive
        if ($request->has('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->where(function ($q) {
                    $q->whereNull('end_date')
                        ->orWhere('end_date', '>=', now());
                });
            } elseif ($status === 'inactive') {
                $query->where('end_date', '<', now());
            }
        }

        $employments = $query->latest('start_date')->paginate(15)->withQueryString();

        // Get all staff and departments for filters
        $staffProfiles = StaffProfile::with('user')->orderBy('first_name')->get();
        $departments = Department::orderBy('name')->get();

        return view('admin.employment-history.index', compact('employments', 'staffProfiles', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', EmploymentHistory::class);

        $staffProfiles = StaffProfile::with('user')->orderBy('first_name')->get();
        $departments = Department::orderBy('name')->get();
        $employmentTypes = EmploymentType::options();

        // Pre-select staff if provided
        $selectedStaffId = $request->input('staff_profile_id');

        return view('admin.employment-history.create', compact(
            'staffProfiles',
            'departments',
            'employmentTypes',
            'selectedStaffId'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmploymentHistoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $employment = $this->employmentService->createEmploymentRecord($validated);

        return redirect()
            ->route('admin.employment-history.show', $employment)
            ->with('success', 'Employment record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EmploymentHistory $employmentHistory): View
    {
        $this->authorize('view', $employmentHistory);

        $employmentHistory->load(['staffProfile.user', 'staffProfile.department', 'department']);

        return view('admin.employment-history.show', compact('employmentHistory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmploymentHistory $employmentHistory): View
    {
        $this->authorize('update', $employmentHistory);

        $employmentHistory->load('staffProfile.user');
        $departments = Department::orderBy('name')->get();
        $employmentTypes = EmploymentType::options();

        return view('admin.employment-history.edit', compact(
            'employmentHistory',
            'departments',
            'employmentTypes'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateEmploymentHistoryRequest $request,
        EmploymentHistory $employmentHistory
    ): RedirectResponse {
        $validated = $request->validated();

        $employment = $this->employmentService->updateEmploymentRecord($employmentHistory, $validated);

        return redirect()
            ->route('admin.employment-history.show', $employment)
            ->with('success', 'Employment record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmploymentHistory $employmentHistory): RedirectResponse
    {
        $this->authorize('delete', $employmentHistory);

        $staffProfileId = $employmentHistory->staff_profile_id;

        $this->employmentService->deleteEmploymentRecord($employmentHistory);

        return redirect()
            ->route('admin.staff-profiles.show', $staffProfileId)
            ->with('success', 'Employment record deleted successfully.');
    }
}
