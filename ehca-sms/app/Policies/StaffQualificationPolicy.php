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
        // Check if user is viewing their own qualification
        $isOwnQualification = $user->staffProfile?->id === $staffQualification->staff_profile_id;
        
        // If they have broader view permission (Super Admin, Principal, VP Academics), allow
        if ($user->can('qualification.view')) {
            // But if they're ONLY a teacher (have qualification.view but no create/update/delete),
            // restrict them to only their own qualifications
            $canManageQualifications = $user->can('qualification.create') 
                || $user->can('qualification.update') 
                || $user->can('qualification.delete');
            
            if (!$canManageQualifications) {
                return $isOwnQualification;
            }
            
            return true;
        }
        
        // Users without any qualification permissions can still view their own
        return $isOwnQualification;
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
