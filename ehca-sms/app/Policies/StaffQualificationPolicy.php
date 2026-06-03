<?php

namespace App\Policies;

use App\Models\StaffQualification;
use App\Models\User;

class StaffQualificationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('qualification.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, StaffQualification $staffQualification): bool
    {
        // Can view if has permission OR is viewing own qualifications
        if ($user->can('qualification.view')) {
            return true;
        }

        // Teachers can view only their own qualifications
        return $user->staffProfile?->id === $staffQualification->staff_profile_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('qualification.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, StaffQualification $staffQualification): bool
    {
        return $user->can('qualification.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, StaffQualification $staffQualification): bool
    {
        return $user->can('qualification.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, StaffQualification $staffQualification): bool
    {
        return $user->can('qualification.delete');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, StaffQualification $staffQualification): bool
    {
        return $user->can('qualification.delete');
    }
}
