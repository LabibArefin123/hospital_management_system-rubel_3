<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::all();

        return view(
            'backend.setting_management.roles_and_permission.permission.index',
            compact('permissions')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'group' => 'nullable|string|max:255',
        ]);

        Permission::create([
            'name' => $request->name,
            'group' => $request->group,
            'guard_name' => 'web',
        ]);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    /**
     * Display permission details.
     */
    public function show($id)
    {
        $permission = Permission::with('roles')
            ->findOrFail($id);

        return view(
            'backend.setting_management.roles_and_permission.permission.show',
            compact('permission')
        );
    }

    public function assignPermissionToRole(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::findOrFail($request->role_id);

        $role->syncPermissions($request->permissions ?? []);

        return redirect()
            ->back()
            ->with('success', 'Permissions updated for the role.');
    }

    public function edit($id)
    {
        $permission = Permission::findOrFail($id);

        return view(
            'backend.setting_management.roles_and_permission.permission.edit',
            compact('permission')
        );
    }

    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions', 'name')
                    ->where('guard_name', $request->input('guard_name', $permission->guard_name))
                    ->ignore($permission->id),
            ],
            'guard_name' => 'required|in:web,api',
        ]);

        $permission->update([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
        ]);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);

        $permission->delete();

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }

    public function deleteSelected(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:permissions,id',
        ]);

        Permission::whereIn('id', $request->ids)->delete();

        return response()->json([
            'message' => 'Selected permissions deleted successfully.',
        ]);
    }
}
