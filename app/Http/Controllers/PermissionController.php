<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::withCount('roles')
            ->orderBy('name')
            ->get();

        return view(
            'backend.setting_management.roles_and_permission.permission.index',
            compact('permissions')
        );
    }


    public function store(Request $request)
    {
        $request->merge([
            'permissions' => collect($request->input('permissions', []))
                ->map(
                    fn($permission) => is_string($permission)
                        ? trim($permission)
                        : $permission
                )
                ->filter(fn($permission) => is_string($permission) && $permission !== '')
                ->values()
                ->all(),
        ]);

        $validated = $request->validate([
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => ['required', 'string', 'max:255', 'distinct'],
        ]);

        $savedPermissions = [];
        $existingPermissions = [];

        try {
            DB::transaction(function () use (
                $validated,
                &$savedPermissions,
                &$existingPermissions
            ) {
                foreach ($validated['permissions'] as $permissionName) {
                    $permission = Permission::firstOrCreate([
                        'name' => $permissionName,
                        'guard_name' => 'web',
                    ]);

                    if ($permission->wasRecentlyCreated) {
                        $savedPermissions[] = $permission->name;
                    } else {
                        $existingPermissions[] = $permission->name;
                    }
                }
            });

            app(PermissionRegistrar::class)->forgetCachedPermissions();

            return response()->json([
                'success' => true,
                'message' => count($savedPermissions) > 0
                    ? 'Permissions created successfully.'
                    : 'All selected permissions already exist.',
                'permissions' => $savedPermissions,
                'existing' => $existingPermissions,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create permissions.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }


    public function assignPermissionToRole(Request $request)
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        $role->syncPermissions($validated['permissions'] ?? []);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->back()->with(
            'success',
            'Permissions updated for the role.'
        );
    }

    public function show($id)
    {
        $permission = Permission::with([
            'roles' => function ($query) {
                $query->orderBy('name');
            },
        ])->findOrFail($id);

        return view(
            'backend.setting_management.roles_and_permission.permission.show',
            compact('permission')
        );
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

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions')
                    ->where('guard_name', $request->input(
                        'guard_name',
                        $permission->guard_name
                    ))
                    ->ignore($permission->id),
            ],
            'guard_name' => ['required', 'string', 'in:web,api'],
        ]);

        $permission->update($validated);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);

        $permission->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return back()->with('success', 'Permission deleted successfully.');
    }

    public function deleteSelected(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['required', 'exists:permissions,id'],
        ]);

        Permission::whereIn('id', $validated['ids'])->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json([
            'message' => 'Selected permissions deleted successfully.',
        ]);
    }
}
