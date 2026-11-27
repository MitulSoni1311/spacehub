<?php

use App\Enums\Permission;
use App\Services\RolePermissionService;

it('denies staff utilization when permission is not granted', function (): void {
    signInAsStaff();

    $this->get(route('utilization.index'))->assertForbidden();
});

it('allows admin to manage staff permissions', function (): void {
    signInAsAdmin();

    $this->get(route('admin.roles.edit'))
        ->assertOk()
        ->assertSee('Roles & permissions');

    app(RolePermissionService::class)->syncStaffPermissions([
        Permission::DashboardView->value,
        Permission::UtilizationView->value,
    ]);

    signInAsStaff();

    $this->get(route('utilization.index'))->assertOk();
});

it('denies staff access to the roles screen', function (): void {
    signInAsStaff();

    $this->get(route('admin.roles.edit'))->assertForbidden();
});
