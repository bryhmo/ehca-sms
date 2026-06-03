<?php

namespace App\Policies;

use App\Models\EmploymentHistory;
use App\Models\User;

class EmploymentHistoryPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('employment.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EmploymentHistory $employmentHistory): bool
    {
        // Can view if has permission OR is viewing own employment history
        if ($user->can('employment.view')) {
            return true;
        }

        // Staff can view only their own employment history
        return $user->staffProfile?->id === $employmentHistory->staff_profile_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('employment.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, EmploymentHistory $employmentHistory): bool
    {
        return $user->can('employment.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EmploymentHistory $employmentHistory): bool
    {
        return $user->can('employment.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, EmploymentHistory $employmentHistory): bool
    {
        return $user->can('employment.delete');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, EmploymentHistory $employmentHistory): bool
    {
        return $user->can('employment.delete');
    }
}
