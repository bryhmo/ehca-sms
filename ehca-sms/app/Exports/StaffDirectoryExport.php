<?php

namespace App\Exports;

use App\Models\StaffProfile;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StaffDirectoryExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = StaffProfile::with(['user', 'department']);
        
        if (!empty($this->filters['department_id'])) {
            $query->where('department_id', $this->filters['department_id']);
        }
        
        if (!empty($this->filters['employment_status'])) {
            $query->where('employment_status', $this->filters['employment_status']);
        }
        
        if (!empty($this->filters['staff_type'])) {
            $query->where('staff_type', $this->filters['staff_type']);
        }
        
        if (!empty($this->filters['search'])) {
            $query->where(function ($q) {
                $q->where('staff_id', 'like', "%{$this->filters['search']}%")
                    ->orWhere('first_name', 'like', "%{$this->filters['search']}%")
                    ->orWhere('last_name', 'like', "%{$this->filters['search']}%")
                    ->orWhere('email', 'like', "%{$this->filters['search']}%");
            });
        }
        
        return $query->orderBy('first_name')->get();
    }

    public function headings(): array
    {
        return [
            'Staff ID',
            'Full Name',
            'Email',
            'Phone',
            'Department',
            'Designation',
            'Staff Type',
            'Employment Status',
            'Date of Birth',
            'Gender',
            'Address',
        ];
    }

    public function map($staff): array
    {
        return [
            $staff->staff_id,
            $staff->first_name . ' ' . $staff->last_name,
            $staff->email,
            $staff->phone_number,
            $staff->department?->name ?? 'N/A',
            $staff->designation,
            $staff->staff_type,
            $staff->employment_status->value,
            $staff->date_of_birth?->format('Y-m-d'),
            $staff->gender->value,
            $staff->address,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
