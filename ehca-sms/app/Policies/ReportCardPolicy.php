<?php

namespace App\Policies;

use App\Models\ReportCard;
use App\Models\User;

class ReportCardPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'vp_academics', 'teacher', 'parent']);
    }

    public function view(User $user, ReportCard $reportCard): bool
    {
        if ($user->hasAnyRole(['super_administrator', 'principal', 'vp_academics', 'teacher'])) {
            return true;
        }

        // Parent can only view their own child's report card
        if ($user->hasRole('parent')) {
            return $user->parentAccounts()->where('student_id', $reportCard->student_id)->exists();
        }

        return false;
    }

    public function generate(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'vp_academics']);
    }

    public function approve(User $user, ReportCard $reportCard): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal']);
    }

    public function download(User $user, ReportCard $reportCard): bool
    {
        if ($user->hasAnyRole(['super_administrator', 'principal', 'vp_academics'])) {
            return true;
        }

        if ($user->hasRole('parent') && $reportCard->is_approved) {
            return $user->parentAccounts()->where('student_id', $reportCard->student_id)->exists();
        }

        return false;
    }
}
