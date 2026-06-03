<?php

namespace App\Exports;

use App\Models\StaffQualification;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QualificationReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = StaffQualification::with('staffProfile.user');
        
        if (!empty($this->filters['qualification_type'])) {
            $query->where('qualification_type', $this->filters['qualification_type']);
        }
        
        if (!empty($this->filters['year'])) {
            $query->where('year', $this->filters['year']);
        }
        
        return $query->latest('year')->get();
    }

    public function headings(): array
    {
        return [
            'Staff ID',
            'Staff Name',
            'Qualification Type',
            'Qualification Name',
            'Institution',
            'Year',
            'Grade/Class',
            'Field of Study',
        ];
    }

    public function map($qualification): array
    {
        return [
            $qualification->staffProfile->staff_id,
            $qualification->staffProfile->first_name . ' ' . $qualification->staffProfile->last_name,
            $qualification->qualification_type->value,
            $qualification->qualification_name,
            $qualification->institution,
            $qualification->year,
            $qualification->grade ?? 'N/A',
            $qualification->field_of_study ?? 'N/A',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
