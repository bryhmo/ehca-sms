<?php

namespace App\Policies;

use App\Models\PromotionRecord;
use App\Models\User;

class PromotionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'vp_academics']);
    }

    public function view(User $user, PromotionRecord $promotionRecord): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'vp_academics']);
    }

    public function approve(User $user, PromotionRecord $promotionRecord): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal']);
    }

    public function override(User $user, PromotionRecord $promotionRecord): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal']);
    }
}
