<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view announcements
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return true; // All authenticated users can view announcements
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal']);
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal']);
    }

    public function publish(User $user, Announcement $announcement): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal']);
    }
}
