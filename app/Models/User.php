<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the roles assigned to this admin.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)
            ->withTimestamps();
    }

    /**
     * Get permissions assigned directly to this admin.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class)
            ->withTimestamps();
    }

    /**
     * Interviews assigned to this admin as interviewer.
     */
    public function assignedInterviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'interviewer_id');
    }

    /**
     * Interviews scheduled by this admin.
     */
    public function createdInterviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'created_by');
    }

    /**
     * Check whether this admin has a specific permission.
     */
    public function hasPermissionTo(string $permission): bool
    {
        if (! $this->is_admin || ! $this->is_active) {
            return false;
        }

        $this->loadMissing(['roles.permissions', 'permissions']);

        if ($this->roles->contains(
            fn (Role $role): bool => $role->name === 'Super Admin'
        )) {
            return true;
        }

        return $this->permissions->contains(
            fn (Permission $assignedPermission): bool => $assignedPermission->name === $permission
        ) || $this->roles->contains(
            fn (Role $role): bool => $role->permissions->contains(
                fn (Permission $assignedPermission): bool => $assignedPermission->name === $permission
            )
        );
    }

    /**
     * Check whether this admin is a Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->is_admin
            && ($this->relationLoaded('roles')
                ? $this->roles->contains(
                    fn (Role $role): bool => $role->name === 'Super Admin'
                )
                : $this->roles()->where('name', 'Super Admin')->exists());
    }
}
