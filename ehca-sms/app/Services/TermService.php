<?php

namespace App\Services;

use App\Models\Term;

class TermService
{
    public function __construct(protected AuditService $audit) {}

    /**
     * Activate a term: deactivate all other terms in the same session, then activate this one.
     */
    public function activate(Term $term): void
    {
        // Deactivate all other terms in the same session
        Term::where('academic_session_id', $term->academic_session_id)
            ->where('id', '!=', $term->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $before = ['is_active' => $term->is_active];
        $term->update(['is_active' => true]);

        $this->audit->log('term_activated', $term, $before, ['is_active' => true]);
    }

    /**
     * Deactivate a term.
     */
    public function deactivate(Term $term): void
    {
        $before = ['is_active' => $term->is_active];
        $term->update(['is_active' => false]);
        $this->audit->log('term_deactivated', $term, $before, ['is_active' => false]);
    }

    /**
     * Determine whether a term can be deleted.
     */
    public function canDelete(Term $term): bool
    {
        return $term->classArmSubjects()->doesntExist()
            && $term->studentClassAssignments()->doesntExist()
            && $term->feeStructures()->doesntExist()
            && $term->invoices()->doesntExist();
    }
}
