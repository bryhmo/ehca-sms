<?php

namespace App\Exports;

use App\Models\EmploymentHistory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmploymentReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = EmploymentHistory::with(['staffProfile.user', 'department']);
        
        if (!empty($this->filters['employment_type'])) {
            $query->where('employment_type', $this->filters['employment_type']);
        }
        
        if (!empty($this->filters['department_id'])) {
            $query->where('department_id', $this->filters['department_id']);
        }
        
        if (!empty($this->filters['status'])) {
            if ($this->filters['status'] === 'active') {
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

    public function headings(): array
    {
        return [
            'Staff ID',
            'Staff Name',
            'Position',
            'Employment Type',
            'Department',
            'Employment Grade',
            'Salary Grade',
            'Start Date',
            'End Date',
            'Status',
        ];
    }

    public function map($employment): array
    {
        return [
            $employment->staffProfile->staff_id,
            $employment->staffProfile->first_name . ' ' . $employment->staffProfile->last_name,
            $employment->position,
            $employment->employment_type->value,
            $employment->department?->name ?? 'N/A',
            $employment->employment_grade ?? 'N/A',
            $employment->salary_grade ?? 'N/A',
            $employment->start_date->format('Y-m-d'),
            $employment->end_date?->format('Y-m-d') ?? 'Ongoing',
            $employment->isActive() ? 'Active' : 'Ended',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
