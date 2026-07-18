<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffProfileRequest;
use App\Http\Requests\Admin\UpdateStaffProfileRequest;
use App\Models\Department;
use App\Models\StaffProfile;
use App\Services\StaffProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffProfileController extends Controller
{
    public function __construct(
        protected StaffProfileService $staffProfileService
    ) {}

    /**
     * Display a listing of staff profiles
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('staff.view'), 403);

        $query = StaffProfile::with(['user', 'department']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('staff_id_number', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by employment status
        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }

        // Filter by staff type
        if ($request->filled('staff_type')) {
            $query->where('staff_type', $request->staff_type);
        }

        // Filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if ($sortBy === 'name') {
            $query->orderBy('first_name', $sortOrder)
                  ->orderBy('last_name', $sortOrder);
        } elseif ($sortBy === 'employment_date') {
            $query->orderBy('employment_date', $sortOrder);
        } elseif ($sortBy === 'department') {
            $query->join('departments', 'staff_profiles.department_id', '=', 'departments.id')
                  ->orderBy('departments.name', $sortOrder)
                  ->select('staff_profiles.*');
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $staffProfiles = $query->paginate(20)->withQueryString();
        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('admin.staff.index', compact('staffProfiles', 'departments'));
    }

    /**
     * Show the form for creating a new staff profile
     */
    public function create(): View
    {
        abort_unless(auth()->user()->can('staff.create'), 403);

        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('admin.staff.create', compact('departments'));
    }

    /**
     * Store a newly created staff profile
     */
    public function store(StoreStaffProfileRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('staff.create'), 403);

        $staffData = $request->except(['password', 'password_confirmation', 'passport_photo']);
        $password = $request->password;
        $photo = $request->file('passport_photo');

        $staffProfile = $this->staffProfileService->createStaff($staffData, $password, $photo);

        return redirect()->route('admin.staff-profiles.show', $staffProfile)
            ->with('success', "Staff {$staffProfile->full_name} created successfully with Staff ID {$staffProfile->staff_id_number}.");
    }

    /**
     * Display the specified staff profile
     */
    public function show(StaffProfile $staffProfile): View
    {
        abort_unless(auth()->user()->can('staff.view'), 403);

        $staffProfile->load([
            'user',
            'department.headOfDepartment',
            'qualifications',
            'employmentHistory',
            'statusHistory.changedBy',
        ]);

        return view('admin.staff.show', compact('staffProfile'));
    }

    /**
     * Show the form for editing the specified staff profile
     */
    public function edit(StaffProfile $staffProfile): View
    {
        abort_unless(auth()->user()->can('staff.update'), 403);

        $staffProfile->load('user', 'department');
        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('admin.staff.edit', compact('staffProfile', 'departments'));
    }

    /**
     * Update the specified staff profile
     */
    public function update(UpdateStaffProfileRequest $request, StaffProfile $staffProfile): RedirectResponse
    {
        abort_unless(auth()->user()->can('staff.update'), 403);

        $staffData = $request->except(['passport_photo']);
        $photo = $request->file('passport_photo');

        $staffProfile = $this->staffProfileService->updateStaff($staffProfile, $staffData, $photo);

        return redirect()->route('admin.staff-profiles.show', $staffProfile)
            ->with('success', 'Staff profile updated successfully.');
    }

    /**
     * Remove the specified staff profile
     */
    public function destroy(StaffProfile $staffProfile): RedirectResponse
    {
        abort_unless(auth()->user()->can('staff.delete'), 403);

        $this->staffProfileService->deleteStaff($staffProfile);

        return redirect()->route('admin.staff-profiles.index')
            ->with('success', 'Staff profile deleted successfully.');
    }
}
