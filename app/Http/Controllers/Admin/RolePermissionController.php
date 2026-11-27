<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStaffPermissionsRequest;
use App\Services\RolePermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    public function __construct(
        private readonly RolePermissionService $rolePermissions,
    ) {}

    public function edit(): View
    {
        $assigned = $this->rolePermissions->permissionKeysForRole(
            UserRole::Staff,
        );

        return view('admin.roles.edit', [
            'permissions' => $this->rolePermissions->staffAssignablePermissions(),
            'assigned' => $assigned,
        ]);
    }

    public function update(UpdateStaffPermissionsRequest $request): RedirectResponse
    {
        $this->rolePermissions->syncStaffPermissions(
            $request->input('permissions', []),
        );

        return redirect()
            ->route('admin.roles.edit')
            ->with('success', 'Staff permissions updated.');
    }
}
