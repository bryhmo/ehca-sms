<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\AccountLockedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyAdminsOfLockout implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected User $lockedUser,
        protected string $ipAddress
    ) {}

    /**
     * Execute the job.
     * Finds all super_administrator users and dispatches AccountLockedNotification to each.
     */
    public function handle(): void
    {
        $admins = User::role('super_administrator')->get();

        foreach ($admins as $admin) {
            $admin->notify(new AccountLockedNotification($this->lockedUser, $this->ipAddress));
        }
    }
}
