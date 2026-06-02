<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'principal', 'bursar', 'parent']);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->hasAnyRole(['super_administrator', 'principal', 'bursar'])) {
            return true;
        }

        // Parent can only view their own child's invoice
        if ($user->hasRole('parent')) {
            return $user->parentAccounts()->where('student_id', $invoice->student_id)->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_administrator', 'bursar']);
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->hasAnyRole(['super_administrator', 'bursar']);
    }
}
