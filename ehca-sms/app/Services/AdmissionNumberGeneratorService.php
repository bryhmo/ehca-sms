<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Facades\DB;

class AdmissionNumberGeneratorService
{
    /**
     * Generate a unique admission number in format: EHCA-YYYY-0001
     */
    public function generate(): string
    {
        $year = now()->year;
        $prefix = "EHCA-{$year}-";

        // Get the last admission number for this year
        $lastStudent = Student::where('admission_number', 'like', "{$prefix}%")
            ->orderByDesc('admission_number')
            ->lockForUpdate()
            ->first();

        if ($lastStudent) {
            // Extract the sequence number and increment
            $lastNumber = (int) substr($lastStudent->admission_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            // First admission for this year
            $newNumber = 1;
        }

        // Format with leading zeros (4 digits)
        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Check if an admission number already exists
     */
    public function exists(string $admissionNumber): bool
    {
        return Student::where('admission_number', $admissionNumber)->exists();
    }

    /**
     * Validate admission number format
     */
    public function isValidFormat(string $admissionNumber): bool
    {
        return preg_match('/^EHCA-\d{4}-\d{4}$/', $admissionNumber) === 1;
    }
}
