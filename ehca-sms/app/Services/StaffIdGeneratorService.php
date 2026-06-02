<?php

namespace App\Services;

use App\Models\StaffProfile;

class StaffIdGeneratorService
{
    /**
     * Generate unique staff ID number
     * Format: EHCA-STF-XXXX (e.g., EHCA-STF-0001, EHCA-STF-0002)
     */
    public function generateStaffId(): string
    {
        // Get the latest staff ID number
        $latestStaff = StaffProfile::whereNotNull('staff_id_number')
            ->orderByDesc('created_at')
            ->first();

        if (!$latestStaff || !$latestStaff->staff_id_number) {
            // Start from 0001 if no staff exists
            return 'EHCA-STF-0001';
        }

        // Extract the numeric part from the latest staff ID
        // Format: EHCA-STF-XXXX
        $parts = explode('-', $latestStaff->staff_id_number);
        
        if (count($parts) !== 3 || $parts[0] !== 'EHCA' || $parts[1] !== 'STF') {
            // If format is invalid, start from 0001
            return 'EHCA-STF-0001';
        }

        $lastNumber = (int) $parts[2];
        $newNumber = $lastNumber + 1;

        // Format with leading zeros (4 digits)
        return sprintf('EHCA-STF-%04d', $newNumber);
    }

    /**
     * Check if staff ID is unique
     */
    public function isStaffIdUnique(string $staffId): bool
    {
        return !StaffProfile::where('staff_id_number', $staffId)->exists();
    }

    /**
     * Generate unique staff ID with retry logic
     */
    public function generateUniqueStaffId(int $maxAttempts = 10): string
    {
        $attempts = 0;

        do {
            $staffId = $this->generateStaffId();
            $attempts++;

            if ($this->isStaffIdUnique($staffId)) {
                return $staffId;
            }

            // If not unique, wait a moment and try again
            usleep(100000); // 100ms

        } while ($attempts < $maxAttempts);

        throw new \RuntimeException('Unable to generate unique staff ID after ' . $maxAttempts . ' attempts');
    }
}
