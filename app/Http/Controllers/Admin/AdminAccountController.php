<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAccountController extends Controller
{
    public function index(): View
    {
        return $this->accountIndex();
    }

    public function create(): RedirectResponse
    {
        return redirect()->to(route('admin.accounts.index').'#account-form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->accountRules());
        $role = Role::findOrFail($validated['role_id']);
        $this->ensureProtectedRoleCanBeAssigned($request, $role);
        $this->ensurePermissionCustomizationAllowed($request, $validated);

        $admin = DB::transaction(function () use ($validated, $role): User {
            $admin = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $admin->is_admin = true;
            $admin->is_active = true;
            $admin->save();

            $admin->roles()->sync([$role->id]);
            $admin->permissions()->sync($validated['permissions'] ?? []);

            return $admin;
        });

        app(ActivityLogger::class)->log(
            'Admin Account Created',
            'Admin Accounts',
            'Created administrator account: ' . $admin->name,
            $admin,
            null,
            [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => $role->name,
                'is_active' => true,
                'permissions' => $validated['permissions'] ?? [],
            ]
        );

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'Administrator account created successfully.');
    }

    public function edit(User $user): View
    {
        abort_unless($user->is_admin, 404);
        $user->load(['roles', 'permissions']);

        return $this->accountIndex($user);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdminAccount($request, $user);

        $validated = $request->validate($this->accountRules($user));
        $this->ensurePermissionCustomizationAllowed($request, $validated);

        $role = Role::findOrFail($validated['role_id']);

        if ($user->isSuperAdmin()) {
            $superAdminRole = Role::where('name', 'Super Admin')->firstOrFail();

            if ($role->id !== $superAdminRole->id) {
                throw ValidationException::withMessages([
                    'role_id' => 'The protected Super Admin role cannot be changed.',
                ]);
            }
        }

        $this->ensureProtectedRoleCanBeAssigned($request, $role);

        $oldRole = $user->roles()->first()?->name;

        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $oldRole,
        ];

        DB::transaction(function () use ($validated, $user, $role, $request): void {
            $user->name = $validated['name'];
            $user->email = $validated['email'];

            if (! empty($validated['password'])) {
                $user->password = $validated['password'];
            }

            $user->save();
            $user->roles()->sync([$role->id]);

            if ($request->user()->isSuperAdmin() && ! $user->isSuperAdmin()) {
                $user->permissions()->sync($validated['permissions'] ?? []);
            }
        });

        app(ActivityLogger::class)->log(
            'Admin Account Updated',
            'Admin Accounts',
            'Updated administrator account: ' . $user->name,
            $user,
            $oldValues,
            [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $role->name,
            ]
        );

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'Administrator account updated successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdminAccount($request, $user);

        abort_if($user->isSuperAdmin(), 403, 'The Super Admin account is protected.');
        abort_if($request->user()->is($user), 403, 'You cannot delete your own account.');

        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->roles()->first()?->name,
            'is_active' => $user->is_active,
        ];

        $deletedAdminName = $user->name;

        DB::transaction(function () use ($user): void {
            $user->tokens()->delete();
            $user->delete();
        });

        app(ActivityLogger::class)->log(
            'Admin Account Deleted',
            'Admin Accounts',
            'Deleted administrator account: ' . $deletedAdminName,
            null,
            $oldValues,
            null
        );

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'Administrator account deleted successfully.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdminAccount($request, $user);

        abort_if($user->isSuperAdmin(), 403, 'The Super Admin account is protected.');
        abort_if($request->user()->is($user), 403, 'You cannot deactivate your own account.');

        $oldStatus = $user->is_active;

        $user->is_active = ! $user->is_active;
        $user->save();

        if (! $user->is_active) {
            $user->tokens()->delete();
        }

        $action = $user->is_active
            ? 'Admin Account Activated'
            : 'Admin Account Deactivated';

        app(ActivityLogger::class)->log(
            $action,
            'Admin Accounts',
            ($user->is_active ? 'Activated' : 'Deactivated') .
                ' administrator account: ' . $user->name,
            $user,
            ['is_active' => $oldStatus],
            ['is_active' => $user->is_active]
        );

        return redirect()
            ->route('admin.accounts.index')
            ->with(
                'success',
                $user->is_active
                    ? 'Administrator account activated successfully.'
                    : 'Administrator account deactivated successfully.'
            );
    }

    public function updateRolePermissions(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $validated = $request->validate([
            'role_ids' => ['required', 'array'],
            'role_ids.*' => ['required', 'integer', Rule::exists('roles', 'id')],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['array'],
            'permissions.*.*' => [
                'required',
                'integer',
                Rule::exists('permissions', 'id'),
            ],
        ]);

        $roleIds = collect($validated['role_ids'])
            ->map(fn (int|string $roleId): int => (int) $roleId)
            ->unique()
            ->values();
        $permissionRoleIds = collect(array_keys($validated['permissions'] ?? []))
            ->map(fn (int|string $roleId): int => (int) $roleId);

        if ($permissionRoleIds->diff($roleIds)->isNotEmpty()) {
            abort(422, 'Permissions were submitted for an unlisted role.');
        }

        $roles = Role::whereIn('id', $roleIds)->get();

        abort_if($roles->count() !== $roleIds->count(), 422);
        abort_if($roles->contains(fn (Role $role): bool => $role->is_protected), 403);

        // Capture the previous permissions before updating.
        $oldValues = [];

        foreach ($roles as $role) {
            $oldValues[$role->name] = $role->permissions()
                ->pluck('permissions.display_name')
                ->toArray();
        }

        DB::transaction(function () use ($roles, $validated): void {
            foreach ($roles as $role) {
                $role->permissions()->sync(
                    $validated['permissions'][$role->id] ?? []
                );
            }
        });

        // Capture the updated permissions.
        $newValues = [];

        foreach ($roles as $role) {
            $newValues[$role->name] = $role->permissions()
                ->pluck('permissions.display_name')
                ->toArray();
        }

        app(ActivityLogger::class)->log(
            'Role Permissions Updated',
            'Admin Accounts',
            'Updated permissions for administrator roles.',
            null,
            $oldValues,
            $newValues
        );

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'Role permissions updated successfully.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function accountRules(?User $user = null): array
    {
        $passwordRules = $user
            ? ['nullable', 'confirmed', Password::min(12)->letters()->mixedCase()->numbers()->symbols()]
            : ['required', 'confirmed', Password::min(12)->letters()->mixedCase()->numbers()->symbols()];

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password' => $passwordRules,
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('permissions', 'id'),
            ],
        ];
    }

    private function ensureAdminAccount(Request $request, User $user): void
    {
        abort_unless($user->is_admin, 404);
        abort_if(
            $user->isSuperAdmin() && ! $request->user()->isSuperAdmin(),
            403,
            'The Super Admin account is protected.'
        );
    }

    private function ensureProtectedRoleCanBeAssigned(Request $request, Role $role): void
    {
        abort_if(
            $role->is_protected && ! $request->user()->isSuperAdmin(),
            403,
            'Protected roles can only be assigned by a Super Admin.'
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function ensurePermissionCustomizationAllowed(
        Request $request,
        array $validated
    ): void {
        abort_if(
            array_key_exists('permissions', $validated)
                && ! $request->user()->isSuperAdmin(),
            403,
            'Only a Super Admin can customize individual permissions.'
        );
    }

    private function accountIndex(?User $editingAdmin = null): View
    {
        $isSuperAdmin = auth()->user()->isSuperAdmin();
        $roles = Role::with('permissions')->orderBy('name')->get();
        $assignableRoles = $isSuperAdmin
            ? $roles
            : $roles->where('is_protected', false)->values();

        $permissions = Permission::orderBy('module')
            ->orderBy('display_name')
            ->get()
            ->groupBy('module');

        $admins = User::with(['roles', 'permissions'])
            ->where('is_admin', true)
            ->latest()
            ->paginate(10);
        $adminCount = User::where('is_admin', true)->count();
        $activeAdminCount = User::where('is_admin', true)
            ->where('is_active', true)
            ->count();

        return view('admin.accounts.index', compact(
            'admins',
            'adminCount',
            'activeAdminCount',
            'roles',
            'assignableRoles',
            'permissions',
            'editingAdmin'
        ));
    }
}
