<?php

namespace App\Policies;

use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class StaffProfilePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'vp_academics', 'vp_administration']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, StaffProfile $staffProfile): bool
    {
        // Super admin, principal, and VPs can view any staff profile
        if ($user->hasAnyRole(['super_administrator', 'principal', 'vp_academics', 'vp_administration'])) {
            return true;
        }

        // Staff can view their own profile
        return $user->id === $staffProfile->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('super_administrator');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, StaffProfile $staffProfile): bool
    {
        return $user->hasRole('super_administrator');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, StaffProfile $staffProfile): bool
    {
        return $user->hasRole('super_administrator');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, StaffProfile $staffProfile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, StaffProfile $staffProfile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can change staff status.
     */
    public function changeStatus(User $user, StaffProfile $staffProfile): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal']);
    }
}
