<?php

namespace App\Services;

use App\Enums\EmploymentStatus;
use App\Models\StaffProfile;
use App\Models\StaffStatusHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StaffStatusService
{
    /**
     * Valid status transitions
     */
    protected const VALID_TRANSITIONS = [
        'Active' => ['On Leave', 'Suspended', 'Retired', 'Resigned'],
        'On Leave' => ['Active', 'Resigned'],
        'Suspended' => ['Active', 'Resigned'],
        'Retired' => [], // Terminal status
        'Resigned' => [], // Terminal status
    ];

    /**
     * Change staff status with validation
     *
     * @param StaffProfile $staffProfile
     * @param EmploymentStatus $newStatus
     * @param string|null $reason
     * @param string|null $effectiveDate
     * @param int|null $changedBy
     * @return StaffStatusHistory
     * @throws InvalidArgumentException
     */
    public function changeStatus(
        StaffProfile $staffProfile,
        EmploymentStatus $newStatus,
        ?string $reason = null,
        ?string $effectiveDate = null,
        ?int $changedBy = null
    ): StaffStatusHistory {
        $oldStatus = $staffProfile->employment_status;
        
        // Validate transition
        if (!$this->isValidTransition($oldStatus, $newStatus)) {
            throw new InvalidArgumentException(
                "Invalid status transition from {$oldStatus->value} to {$newStatus->value}"
            );
        }

        // If no effective date provided, use today
        $effectiveDate = $effectiveDate ? Carbon::parse($effectiveDate) : now();

        // Use authenticated user if no changedBy specified
        $changedBy = $changedBy ?? Auth::id();

        return DB::transaction(function () use ($staffProfile, $oldStatus, $newStatus, $reason, $effectiveDate, $changedBy) {
            // Update staff profile
            $staffProfile->update(['employment_status' => $newStatus]);

            // Create history record
            $history = StaffStatusHistory::create([
                'staff_profile_id' => $staffProfile->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'reason' => $reason,
                'effective_date' => $effectiveDate,
                'changed_by' => $changedBy,
            ]);

            // Audit log
            app(AuditService::class)->log(
                'staff_status_changed',
                $staffProfile,
                [
                    'old_status' => $oldStatus->value,
                    'reason' => $reason ?? 'No reason provided',
                ],
                [
                    'new_status' => $newStatus->value,
                    'effective_date' => $effectiveDate->format('Y-m-d'),
                ]
            );

            return $history;
        });
    }

    /**
     * Check if a status transition is valid
     *
     * @param EmploymentStatus $oldStatus
     * @param EmploymentStatus $newStatus
     * @return bool
     */
    public function isValidTransition(EmploymentStatus $oldStatus, EmploymentStatus $newStatus): bool
    {
        // Cannot transition to the same status
        if ($oldStatus === $newStatus) {
            return false;
        }

        $allowedTransitions = self::VALID_TRANSITIONS[$oldStatus->value] ?? [];
        
        return in_array($newStatus->value, $allowedTransitions);
    }

    /**
     * Get all valid transitions for a given status
     *
     * @param EmploymentStatus $status
     * @return array
     */
    public function getValidTransitionsFor(EmploymentStatus $status): array
    {
        $allowedValues = self::VALID_TRANSITIONS[$status->value] ?? [];
        
        return array_map(
            fn($value) => EmploymentStatus::from($value),
            $allowedValues
        );
    }

    /**
     * Check if a status is terminal (no transitions allowed)
     *
     * @param EmploymentStatus $status
     * @return bool
     */
    public function isTerminalStatus(EmploymentStatus $status): bool
    {
        return empty(self::VALID_TRANSITIONS[$status->value] ?? []);
    }
}
