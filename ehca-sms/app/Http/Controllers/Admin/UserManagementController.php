<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;

class UserManagementController extends Controller
{
    public function __construct(protected AuditService $audit) {}

    /**
     * Unlock a locked user account.
     */
    public function unlock(User $user): RedirectResponse
    {
        $before = [
            'locked_at'          => $user->locked_at?->toDateTimeString(),
            'failed_login_count' => $user->failed_login_count,
        ];

        $user->update([
            'locked_at'          => null,
            'failed_login_count' => 0,
        ]);

        $this->audit->log(
            'account_unlocked',
            $user,
            $before,
            ['locked_at' => null, 'failed_login_count' => 0]
        );

        return back()->with('success', "Account for {$user->name} has been unlocked.");
    }

    /**
     * Toggle a user's active status.
     */
    public function toggleActive(User $user): RedirectResponse
    {
        $before = ['is_active' => $user->is_active];

        $user->update(['is_active' => ! $user->is_active]);

        $this->audit->log(
            $user->is_active ? 'account_activated' : 'account_deactivated',
            $user,
            $before,
            ['is_active' => $user->is_active]
        );

        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Account for {$user->name} has been {$status}.");
    }
}
