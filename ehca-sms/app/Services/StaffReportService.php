<?php

namespace App\Services;

use App\Models\Department;
use App\Models\EmploymentHistory;
use App\Models\StaffProfile;
use App\Models\StaffQualification;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StaffDirectoryExport;
use App\Exports\DepartmentReportExport;
use App\Exports\EmploymentReportExport;
use App\Exports\QualificationReportExport;

class StaffReportService
{
    /**
     * Generate Staff Directory Report
     */
    public function generateStaffDirectoryPDF(array $filters = []): \Illuminate\Http\Response
    {
        $staff = $this->getFilteredStaff($filters);
        
        $pdf = PDF::loadView('reports.staff-directory', [
            'staff' => $staff,
            'filters' => $filters,
            'generatedAt' => now(),
        ]);
        
        return $pdf->download('staff-directory-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate Staff Directory Excel Report
     */
    public function generateStaffDirectoryExcel(array $filters = []): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return Excel::download(
            new StaffDirectoryExport($filters),
            'staff-directory-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Generate Department Report PDF
     */
    public function generateDepartmentReportPDF(?string $departmentId = null): \Illuminate\Http\Response
    {
        $query = Department::withCount('staff')->with('headOfDepartment.user');
        
        if ($departmentId) {
            $query->where('id', $departmentId);
        }
        
        $departments = $query->get();
        
        $pdf = PDF::loadView('reports.department-report', [
            'departments' => $departments,
            'generatedAt' => now(),
        ]);
        
        return $pdf->download('department-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate Department Report Excel
     */
    public function generateDepartmentReportExcel(?string $departmentId = null): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return Excel::download(
            new DepartmentReportExport($departmentId),
            'department-report-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Generate Employment Report PDF
     */
    public function generateEmploymentReportPDF(array $filters = []): \Illuminate\Http\Response
    {
        $employments = $this->getFilteredEmployments($filters);
        
        $pdf = PDF::loadView('reports.employment-report', [
            'employments' => $employments,
            'filters' => $filters,
            'generatedAt' => now(),
        ]);
        
        return $pdf->download('employment-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate Employment Report Excel
     */
    public function generateEmploymentReportExcel(array $filters = []): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return Excel::download(
            new EmploymentReportExport($filters),
            'employment-report-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Generate Qualification Report PDF
     */
    public function generateQualificationReportPDF(array $filters = []): \Illuminate\Http\Response
    {
        $qualifications = $this->getFilteredQualifications($filters);
        
        $pdf = PDF::loadView('reports.qualification-report', [
            'qualifications' => $qualifications,
            'filters' => $filters,
            'generatedAt' => now(),
        ]);
        
        return $pdf->download('qualification-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate Qualification Report Excel
     */
    public function generateQualificationReportExcel(array $filters = []): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return Excel::download(
            new QualificationReportExport($filters),
            'qualification-report-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Get filtered staff for reports
     */
    protected function getFilteredStaff(array $filters): \Illuminate\Database\Eloquent\Collection
    {
        $query = StaffProfile::with(['user', 'department']);
        
        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }
        
        if (!empty($filters['employment_status'])) {
            $query->where('employment_status', $filters['employment_status']);
        }
        
        if (!empty($filters['staff_type'])) {
            $query->where('staff_type', $filters['staff_type']);
        }
        
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('staff_id', 'like', "%{$filters['search']}%")
                    ->orWhere('first_name', 'like', "%{$filters['search']}%")
                    ->orWhere('last_name', 'like', "%{$filters['search']}%")
                    ->orWhere('email', 'like', "%{$filters['search']}%");
            });
        }
        
        return $query->orderBy('first_name')->get();
    }

    /**
     * Get filtered employments for reports
     */
    protected function getFilteredEmployments(array $filters): \Illuminate\Database\Eloquent\Collection
    {
        $query = EmploymentHistory::with(['staffProfile.user', 'department']);
        
        if (!empty($filters['employment_type'])) {
            $query->where('employment_type', $filters['employment_type']);
        }
        
        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }
        
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'active') {
                $query->where(function ($q) {
                    $q->whereNull('end_date')
                        ->orWhere('end_date', '>=', now());
                });
            } else {
                $query->where('end_date', '<', now());
            }
        }
        
        return $query->latest('start_date')->get();
    }

    /**
     * Get filtered qualifications for reports
     */
    protected function getFilteredQualifications(array $filters): \Illuminate\Database\Eloquent\Collection
    {
        $query = StaffQualification::with('staffProfile.user');
        
        if (!empty($filters['qualification_type'])) {
            $query->where('qualification_type', $filters['qualification_type']);
        }
        
        if (!empty($filters['year'])) {
            $query->where('year', $filters['year']);
        }
        
        return $query->latest('year')->get();
    }
}
