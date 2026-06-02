<?php

namespace App\Policies;

use App\Models\StudentScore;
use App\Models\User;

class ScorePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'vp_academics', 'teacher']);
    }

    public function view(User $user, StudentScore $score): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'vp_academics', 'teacher']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'teacher', 'vp_academics']);
    }

    public function update(User $user, StudentScore $score): bool
    {
        return $user->hasAnyRole(['super_administrator', 'teacher', 'vp_academics']);
    }

    public function approve(User $user, StudentScore $score): bool
    {
        return $user->hasAnyRole(['super_administrator', 'vp_academics']);
    }
}
