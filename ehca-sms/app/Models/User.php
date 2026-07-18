<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, HasUuids, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
        'failed_login_count',
        'locked_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'locked_at'         => 'datetime',
            'is_active'         => 'boolean',
            'password'          => 'hashed',
            'role'              => UserRole::class,
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function staffProfile(): HasOne
    {
        return $this->hasOne(StaffProfile::class);
    }

    public function parentAccounts(): HasMany
    {
        return $this->hasMany(ParentAccount::class);
    }

    public function createdSessions(): HasMany
    {
        return $this->hasMany(AcademicSession::class, 'created_by');
    }

    public function recordedAttendance(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class, 'recorded_by');
    }

    public function submittedScores(): HasMany
    {
        return $this->hasMany(StudentScore::class, 'submitted_by');
    }

    public function approvedScores(): HasMany
    {
        return $this->hasMany(StudentScore::class, 'approved_by');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'author_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // -------------------------------------------------------------------------
    // Role Helpers
    // -------------------------------------------------------------------------

    /**
     * Check if the user has a specific role.
     * This method overrides Spatie's hasRole to work with our enum-based role field.
     *
     * For string role names: checks Spatie roles table first (primary), then the
     * enum field as fallback. This ensures both old-style tests (assignRole only)
     * and new-style tests (enum + assignRole) work correctly.
     *
     * For non-string types (Role models, collections, int IDs): delegates to
     * Spatie's internal logic, which is required for hasPermissionViaRole.
     *
     * @param string|UserRole|\Spatie\Permission\Contracts\Role|int|array|\Illuminate\Support\Collection $role
     * @return bool
     */
    public function hasRole($role, $guardName = null): bool
    {
        // Handle enum instances — direct comparison only
        if ($role instanceof UserRole) {
            return $this->role === $role;
        }

        // Handle string role names — Spatie roles table is authoritative
        // The enum field is only used as a fallback when no Spatie role matches,
        // to support RoleMiddleware checks for users created without assignRole.
        if (is_string($role)) {
            // Spatie primary check
            if ($this->roles->contains('name', $role)) {
                return true;
            }
            // Enum fallback: only applies if Spatie roles are empty (e.g., user
            // created with enum field but without assignRole, as in RoleMiddleware
            // context for most application users)
            if ($this->roles->isEmpty()) {
                return $this->role->value === $role;
            }
            return false;
        }

        // Handle collections (Spatie passes $permission->roles as a collection
        // via hasPermissionViaRole — required for permission resolution)
        if ($role instanceof \Illuminate\Support\Collection) {
            foreach ($role as $r) {
                if ($this->hasRole($r, $guardName)) {
                    return true;
                }
            }
            return false;
        }

        // Handle arrays
        if (is_array($role)) {
            foreach ($role as $r) {
                if ($this->hasRole($r, $guardName)) {
                    return true;
                }
            }
            return false;
        }

        // Handle Spatie Role model instances
        if ($role instanceof \Spatie\Permission\Contracts\Role) {
            return $this->roles->contains('id', $role->getKey());
        }

        // Handle integer role IDs
        if (is_int($role)) {
            return $this->roles->contains('id', $role);
        }

        return false;
    }
}
