<?php

namespace App\Services;

use App\Enums\Permission;
use App\Enums\UserRole;
use App\Models\RolePermission;

class RolePermissionService
{
    /**
     * @return list<string>
     */
    public function permissionKeysForRole(UserRole $role): array
    {
        if ($role === UserRole::Admin) {
            return array_map(
                static fn (Permission $permission) => $permission->value,
                Permission::cases(),
            );
        }

        return RolePermission::query()
            ->where('role', $role->value)
            ->orderBy('permission')
            ->pluck('permission')
            ->all();
    }

    /**
     * @param  list<string>  $permissionKeys
     */
    public function syncStaffPermissions(array $permissionKeys): void
    {
        $valid = collect($permissionKeys)
            ->unique()
            ->filter(fn (string $key) => Permission::tryFrom($key) !== null
                && $key !== Permission::AdminManageRoles->value)
            ->values();

        RolePermission::query()->where('role', UserRole::Staff->value)->delete();

        foreach ($valid as $key) {
            RolePermission::query()->create([
                'role' => UserRole::Staff->value,
                'permission' => $key,
            ]);
        }
    }

    /**
     * @return list<Permission>
     */
    public function staffAssignablePermissions(): array
    {
        return array_values(array_filter(
            Permission::cases(),
            static fn (Permission $permission): bool => $permission !== Permission::AdminManageRoles,
        ));
    }
}
