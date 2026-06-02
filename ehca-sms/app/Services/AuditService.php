<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditService
{
    /**
     * Write an entry to the audit_logs table.
     *
     * @param  string       $action      A short descriptor, e.g. "login", "account_locked"
     * @param  Model|null   $record      The Eloquent model being acted upon (optional)
     * @param  array        $before      Snapshot of values before the change
     * @param  array        $after       Snapshot of values after the change
     * @param  string|null  $userId      Override the acting user ID (defaults to auth()->id())
     */
    public function log(
        string $action,
        ?Model $record = null,
        array $before = [],
        array $after = [],
        ?string $userId = null
    ): void {
        AuditLog::create([
            'user_id'       => $userId ?? (auth()->check() ? auth()->id() : null),
            'action'        => $action,
            'model_type'    => $record ? get_class($record) : null,
            'model_id'      => $record ? $record->getKey() : null,
            'before_values' => $before ?: null,
            'after_values'  => $after ?: null,
            'ip_address'    => request()->ip() ?? '0.0.0.0',
            'user_agent'    => request()->userAgent(),
            'created_at'    => now(),
        ]);
    }
}
