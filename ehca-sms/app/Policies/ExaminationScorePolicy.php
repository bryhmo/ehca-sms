<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\ExaminationScore;
use App\Models\User;

class ExaminationScorePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            UserRole::SuperAdministrator,
            UserRole::Principal,
            UserRole::VpAcademics,
            UserRole::Teacher,
        ]);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ExaminationScore $examinationScore): bool
    {
        if (in_array($user->role, [UserRole::SuperAdministrator, UserRole::Principal, UserRole::VpAcademics])) {
            return true;
        }

        if ($user->role === UserRole::Teacher) {
            return $examinationScore->entered_by === $user->id
                || $this->canAccessSubjectAndClass($user, $examinationScore);
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [
            UserRole::SuperAdministrator,
            UserRole::Principal,
            UserRole::VpAcademics,
            UserRole::Teacher,
        ]);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ExaminationScore $examinationScore): bool
    {
        // Approved scores are immutable
        if ($examinationScore->isApproved()) {
            return false;
        }

        // Super admin, principal, and VP academics can update draft/submitted scores
        if (in_array($user->role, [UserRole::SuperAdministrator, UserRole::Principal, UserRole::VpAcademics])) {
            return true;
        }

        // Teachers can only update their own draft scores for assigned subjects/classes
        if ($user->role === UserRole::Teacher) {
            if (!$user->relationLoaded('staffProfile')) {
                $user->load('staffProfile');
            }

            return $examinationScore->isDraft()
                && $examinationScore->entered_by === $user->id
                && $this->canAccessSubjectAndClass($user, $examinationScore);
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ExaminationScore $examinationScore): bool
    {
        // Approved scores are immutable
        if ($examinationScore->isApproved()) {
            return false;
        }

        // Super admin, principal, and VP academics can delete draft/submitted scores
        if (in_array($user->role, [UserRole::SuperAdministrator, UserRole::Principal, UserRole::VpAcademics])) {
            return true;
        }

        // Teachers can only delete their own draft scores
        if ($user->role === UserRole::Teacher) {
            return $examinationScore->isDraft()
                && $examinationScore->entered_by === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can submit the score for approval.
     */
    public function submit(User $user, ExaminationScore $examinationScore): bool
    {
        if ($user->role === UserRole::Teacher) {
            return $examinationScore->isDraft()
                && $examinationScore->entered_by === $user->id
                && $this->canAccessSubjectAndClass($user, $examinationScore);
        }

        return in_array($user->role, [UserRole::SuperAdministrator, UserRole::Principal, UserRole::VpAcademics]);
    }

    /**
     * Determine whether the user can approve the score.
     */
    public function approve(User $user, ExaminationScore $examinationScore): bool
    {
        return $examinationScore->isSubmitted()
            && in_array($user->role, [UserRole::SuperAdministrator, UserRole::Principal, UserRole::VpAcademics]);
    }

    /**
     * Determine whether the user can return the score to draft.
     */
    public function returnToDraft(User $user, ExaminationScore $examinationScore): bool
    {
        return $examinationScore->isSubmitted()
            && in_array($user->role, [UserRole::SuperAdministrator, UserRole::Principal, UserRole::VpAcademics]);
    }

    /**
     * Helper: Check if teacher has access to the subject and class.
     */
    private function canAccessSubjectAndClass(User $user, ExaminationScore $examinationScore): bool
    {
        $staffProfile = $user->staffProfile;

        if (!$staffProfile) {
            return false;
        }

        if (!$examinationScore->relationLoaded('examination')) {
            $examinationScore->load('examination');
        }

        $examination = $examinationScore->examination;

        if (!$examination) {
            return false;
        }

        return $staffProfile->teacherSubjects()
            ->where('subject_id', $examinationScore->subject_id)
            ->where('class_arm_id', $examinationScore->class_arm_id)
            ->where('academic_session_id', $examination->academic_session_id)
            ->where('term_id', $examination->term_id)
            ->exists();
    }
}
