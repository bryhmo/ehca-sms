<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'bursar']);
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'bursar']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'bursar']);
    }

    public function reverse(User $user, Payment $payment): bool
    {
        return $user->hasAnyRole(['super_administrator', 'bursar']);
    }
}
