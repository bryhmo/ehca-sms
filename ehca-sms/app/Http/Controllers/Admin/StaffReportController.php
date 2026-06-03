<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StaffReportService;
use Illuminate\Http\Request;

class StaffReportController extends Controller
{
    public function __construct(
        protected StaffReportService $reportService
    ) {}

    /**
     * Generate Staff Directory Report
     */
    public function staffDirectory(Request $request, string $format = 'pdf')
    {
        $this->authorize('staff.view');
        
        $filters = $request->only(['department_id', 'employment_status', 'staff_type', 'search']);
        
        if ($format === 'excel') {
            return $this->reportService->generateStaffDirectoryExcel($filters);
        }
        
        return $this->reportService->generateStaffDirectoryPDF($filters);
    }

    /**
     * Generate Department Report
     */
    public function departmentReport(Request $request, string $format = 'pdf')
    {
        $this->authorize('department.view');
        
        $departmentId = $request->input('department_id');
        
        if ($format === 'excel') {
            return $this->reportService->generateDepartmentReportExcel($departmentId);
        }
        
        return $this->reportService->generateDepartmentReportPDF($departmentId);
    }

    /**
     * Generate Employment Report
     */
    public function employmentReport(Request $request, string $format = 'pdf')
    {
        $this->authorize('employment.view');
        
        $filters = $request->only(['employment_type', 'department_id', 'status']);
        
        if ($format === 'excel') {
            return $this->reportService->generateEmploymentReportExcel($filters);
        }
        
        return $this->reportService->generateEmploymentReportPDF($filters);
    }

    /**
     * Generate Qualification Report
     */
    public function qualificationReport(Request $request, string $format = 'pdf')
    {
        $this->authorize('qualification.view');
        
        $filters = $request->only(['qualification_type', 'year']);
        
        if ($format === 'excel') {
            return $this->reportService->generateQualificationReportExcel($filters);
        }
        
        return $this->reportService->generateQualificationReportPDF($filters);
    }
}
