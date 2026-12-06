<?php

namespace App\Models\Auth;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Auth\Role;
use App\Models\HR\Employee;
use App\Models\Student\Student;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $casts = [
        'email_verified_at' => 'datetime',
        'role_id'           => 'integer',
        'is_active'         => 'boolean',
        'failed_attempts'   => 'integer',
        'locked_until'      => 'datetime',
        'last_login_at'     => 'datetime',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $fillable = [
        'username', 'name', 'email', 'email_verified_at',
        'password', 'remember_token', 'role_id', 'is_active',
        'failed_attempts', 'locked_until', 'last_login_at',
    ];

    // ─────────────────────────────────────────
    // Relations
    // ─────────────────────────────────────────

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /** Single employee profile linked to this user */
    public function employee()
    {
        return $this->hasOne(Employee::class, 'user_id');
    }

    /** Student profile (future phase) */
    public function student()
    {
        return $this->hasOne(Student::class, 'user_id');
    }

    // ─────────────────────────────────────────
    // Role helpers  — match exact DB role_names
    // ─────────────────────────────────────────

    public function hasRole(string $roleName): bool
    {
        return $this->role && $this->role->role_name === $roleName;
    }

    public function isAdmin(): bool    { return $this->hasRole('Admin'); }

    public function branchIsInactive(): bool
    {
        if ($this->isAdmin()) {
            return false;
        }

        return \Illuminate\Support\Facades\DB::table('employee')
            ->join('branch', 'branch.branch_id', '=', 'employee.branch_id')
            ->where('employee.user_id', $this->id)
            ->where('branch.is_active', false)
            ->exists();
    }

    public function isCS(): bool       { return $this->hasRole('Customer Service'); }
    public function isCsLeader(): bool { return $this->hasRole('CS Leader'); }
    public function isSC(): bool       { return $this->hasRole('Student Care'); }
    public function isTeacher(): bool  { return $this->hasRole('Teacher'); }
    public function isStudent(): bool  { return $this->hasRole('Student'); }

    /**
     * Anyone who works the Customer Service panel — a normal CS or a CS Leader.
     * Use this wherever CS behaviour is gated by role (the leader is a CS in
     * every respect, just with extra oversight views).
     */
    public function worksCs(): bool    { return $this->isCS() || $this->isCsLeader(); }

    /**
     * The panel layout this user's shared pages (e.g. the Students view)
     * should render inside, so one Blade view serves every role in its
     * own panel chrome.
     */
    public function panelLayout(): string
    {
        if ($this->isAdmin())  return 'admin.layouts.app';
        if ($this->worksCs())  return 'layouts.leads';
        if ($this->isSC())     return 'student-care.layouts.app';
        return 'admin.layouts.app';
    }

    /** Human label for the current panel (used in page eyebrows). */
    public function panelLabel(): string
    {
        if ($this->isAdmin())    return 'Admin Panel';
        if ($this->isCsLeader()) return 'CS Leader';
        if ($this->isCS())       return 'Customer Service';
        if ($this->isSC())       return 'Student Care';
        return 'Panel';
    }

    // ─────────────────────────────────────────
    // Permission check — always fresh load
    // ─────────────────────────────────────────

    /**
     * Check if this user's role has a given permission key.
     * Always ensures role + permissions are loaded.
     */
    public function canDo(string $permissionKey): bool
    {
        // Admin bypass — always allowed
        if ($this->isAdmin()) return true;

        // Ensure role with permissions is loaded
        if (!$this->relationLoaded('role') || !$this->role?->relationLoaded('permissions')) {
            $this->load('role.permissions');
        }

        return $this->role?->permissions
            ->contains('permission_key', $permissionKey) ?? false;
    }

    // ─────────────────────────────────────────
    // Account state helpers
    // ─────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    public const MAX_LOGIN_ATTEMPTS = 10;
    public const LOCK_MINUTES = 15;

    public function recordFailedLogin(): void
    {
        if ($this->locked_until && $this->locked_until->isPast()) {
            $this->update(['failed_attempts' => 0, 'locked_until' => null]);
        }

        $this->increment('failed_attempts');

        if ($this->fresh()->failed_attempts >= self::MAX_LOGIN_ATTEMPTS) {
            $this->update(['locked_until' => now()->addMinutes(self::LOCK_MINUTES)]);
        }
    }

    public function lockMinutesLeft(): int
    {
        return $this->isLocked() ? max(1, (int) ceil(now()->diffInSeconds($this->locked_until, false) / 60)) : 0;
    }

    // ─────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}