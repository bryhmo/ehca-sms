<?php

namespace App\Services;

use App\Models\AcademicSession;

class AcademicSessionService
{
    public function __construct(protected AuditService $audit) {}

    /**
     * Activate a session: deactivate all others, then activate this one.
     */
    public function activate(AcademicSession $session): void
    {
        // Deactivate all other sessions (even if it fails, proceed)
        try {
            AcademicSession::where('id', '!=', $session->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);
        } catch (\Throwable) {
            // Intentionally swallowed — requirement 2.5
        }

        $before = ['is_active' => $session->is_active];
        $session->update(['is_active' => true]);

        $this->audit->log('session_activated', $session, $before, ['is_active' => true]);
    }

    /**
     * Deactivate a session.
     */
    public function deactivate(AcademicSession $session): void
    {
        $before = ['is_active' => $session->is_active];
        $session->update(['is_active' => false]);
        $this->audit->log('session_deactivated', $session, $before, ['is_active' => false]);
    }

    /**
     * Determine whether a session can be deleted.
     * Returns false if the session has terms with linked records.
     */
    public function canDelete(AcademicSession $session): bool
    {
        return $session->terms()
            ->whereHas('classArmSubjects')
            ->orWhereHas('studentClassAssignments')
            ->orWhereHas('feeStructures')
            ->orWhereHas('invoices')
            ->doesntExist();
    }
}
