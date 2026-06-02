<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDepartmentRequest;
use App\Http\Requests\Admin\UpdateDepartmentRequest;
use App\Models\Department;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function __construct(
        protected AuditService $audit
    ) {}

    /**
     * Display a listing of departments
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('department.view'), 403);

        $query = Department::with(['headOfDepartment', 'staffProfiles']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $departments = $query->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new department
     */
    public function create(): View
    {
        abort_unless(auth()->user()->can('department.manage'), 403);

        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('admin.departments.create', compact('users'));
    }

    /**
     * Store a newly created department
     */
    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('department.manage'), 403);

        $department = Department::create($request->validated());

        // Audit log
        $this->audit->log('department_created', $department, [], [
            'name' => $department->name,
            'code' => $department->code,
        ]);

        return redirect()->route('admin.departments.index')
            ->with('success', "Department {$department->name} created successfully.");
    }

    /**
     * Display the specified department
     */
    public function show(Department $department): View
    {
        abort_unless(auth()->user()->can('department.view'), 403);

        $department->load([
            'headOfDepartment',
            'staffProfiles.user',
        ]);

        return view('admin.departments.show', compact('department'));
    }

    /**
     * Show the form for editing the specified department
     */
    public function edit(Department $department): View
    {
        abort_unless(auth()->user()->can('department.manage'), 403);

        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('admin.departments.edit', compact('department', 'users'));
    }

    /**
     * Update the specified department
     */
    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        abort_unless(auth()->user()->can('department.manage'), 403);

        $oldData = [
            'name' => $department->name,
            'code' => $department->code,
            'head_of_department_id' => $department->head_of_department_id,
            'is_active' => $department->is_active,
        ];

        $department->update($request->validated());

        $newData = [
            'name' => $department->name,
            'code' => $department->code,
            'head_of_department_id' => $department->head_of_department_id,
            'is_active' => $department->is_active,
        ];

        // Audit log
        $this->audit->log('department_updated', $department, $oldData, $newData);

        return redirect()->route('admin.departments.show', $department)
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department
     */
    public function destroy(Department $department): RedirectResponse
    {
        abort_unless(auth()->user()->can('department.manage'), 403);

        // Check if department has staff
        if ($department->staffProfiles()->count() > 0) {
            return redirect()->back()
                ->withErrors(['department' => 'Cannot delete department with assigned staff members.']);
        }

        $departmentData = [
            'name' => $department->name,
            'code' => $department->code,
        ];

        $department->delete();

        // Audit log
        $this->audit->log('department_deleted', $department, $departmentData, []);

        return redirect()->route('admin.departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
