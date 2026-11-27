<?php

namespace Database\Seeders;

use App\Enums\Permission;
use App\Services\RolePermissionService;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(RolePermissionService::class)->syncStaffPermissions(
            array_map(
                static fn (Permission $permission) => $permission->value,
                Permission::defaultsForStaff(),
            ),
        );
    }
}
