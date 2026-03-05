<?php

namespace App\Traits;

use App\Models\Permission;
use App\Models\Role;

trait HasRolesAndPermissions
{
    /**
     * Cache for permission checks to avoid repeated queries
     */
    protected ?array $permissionCache = null;

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permissions');
    }

    public function hasRole(string $role): bool
    {
        // Load roles if not already loaded
        if (!$this->relationLoaded('roles')) {
            $this->load('roles');
        }

        return $this->roles->contains('name', $role);
    }

    public function hasAnyRole(array $roles): bool
    {
        // Load roles if not already loaded
        if (!$this->relationLoaded('roles')) {
            $this->load('roles');
        }

        return $this->roles->whereIn('name', $roles)->isNotEmpty();
    }

    public function hasPermission(string $permission): bool
    {
        // Check cache first
        if ($this->permissionCache !== null && isset($this->permissionCache[$permission])) {
            return $this->permissionCache[$permission];
        }

        // Load relations if not already loaded
        if (!$this->relationLoaded('permissions')) {
            $this->load('permissions');
        }
        if (!$this->relationLoaded('roles')) {
            $this->load(['roles.permissions']);
        }

        // Direct permissions
        if ($this->permissions->contains('name', $permission)) {
            $this->cachePermission($permission, true);
            return true;
        }

        // Role permissions
        foreach ($this->roles as $role) {
            if ($role->permissions->contains('name', $permission)) {
                $this->cachePermission($permission, true);
                return true;
            }
        }

        $this->cachePermission($permission, false);
        return false;
    }

    /**
     * Cache a permission check result
     */
    protected function cachePermission(string $permission, bool $result): void
    {
        if ($this->permissionCache === null) {
            $this->permissionCache = [];
        }
        $this->permissionCache[$permission] = $result;
    }

    /**
     * Clear the permission cache
     */
    public function clearPermissionCache(): void
    {
        $this->permissionCache = null;
    }

    public function hasAccess(string $permission): bool
    {
        // Super-admin has all permissions
        if ($this->hasRole('super-admin')) {
            return true;
        }

        return $this->hasPermission($permission);
    }

    // Don't override Laravel's can() method - use hasAccess() instead
    public function userCan(string $permission): bool
    {
        return $this->hasAccess($permission);
    }

    public function assignRole(string $role): void
    {
        $roleModel = Role::where('name', $role)->first();
        if ($roleModel && !$this->hasRole($role)) {
            $this->roles()->attach($roleModel);
            $this->clearPermissionCache();
        }
    }

    public function removeRole(string $role): void
    {
        $roleModel = Role::where('name', $role)->first();
        if ($roleModel) {
            $this->roles()->detach($roleModel);
            $this->clearPermissionCache();
        }
    }

    public function givePermission(string $permission): void
    {
        $permissionModel = Permission::where('name', $permission)->first();
        if ($permissionModel && !$this->hasPermission($permission)) {
            $this->permissions()->attach($permissionModel);
            $this->clearPermissionCache();
        }
    }

    public function revokePermission(string $permission): void
    {
        $permissionModel = Permission::where('name', $permission)->first();
        if ($permissionModel) {
            $this->permissions()->detach($permissionModel);
            $this->clearPermissionCache();
        }
    }
}