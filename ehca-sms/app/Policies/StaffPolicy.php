<?php

namespace App\Policies;

use App\Models\User;

class StaffPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'vp_administration']);
    }

    public function view(User $user, User $staff): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'vp_administration']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('super_administrator');
    }

    public function update(User $user, User $staff): bool
    {
        return $user->hasRole('super_administrator');
    }

    public function toggleActive(User $user, User $staff): bool
    {
        return $user->hasRole('super_administrator');
    }
}
