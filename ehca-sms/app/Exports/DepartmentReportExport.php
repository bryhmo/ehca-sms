<?php

namespace App\Exports;

use App\Models\Department;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DepartmentReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected ?string $departmentId;

    public function __construct(?string $departmentId = null)
    {
        $this->departmentId = $departmentId;
    }

    public function collection()
    {
        $query = Department::withCount('staff')->with('headOfDepartment.user');
        
        if ($this->departmentId) {
            $query->where('id', $this->departmentId);
        }
        
        return $query->orderBy('name')->get();
    }

    public function headings(): array
    {
        return [
            'Department Name',
            'Code',
            'Total Staff',
            'Head of Department',
            'Status',
            'Description',
        ];
    }

    public function map($department): array
    {
        return [
            $department->name,
            $department->code,
            $department->staff_count,
            $department->headOfDepartment 
                ? $department->headOfDepartment->first_name . ' ' . $department->headOfDepartment->last_name
                : 'Not Assigned',
            $department->is_active ? 'Active' : 'Inactive',
            $department->description ?? 'N/A',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
