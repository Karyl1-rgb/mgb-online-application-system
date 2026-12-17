<?php

use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function makeAdminAccount(string $roleName = 'Super Admin', bool $protected = true): User
{
    $role = Role::create([
        'name' => $roleName,
        'description' => null,
        'is_protected' => $protected,
    ]);

    $user = User::factory()->create();
    $user->is_admin = true;
    $user->is_active = true;
    $user->save();
    $user->roles()->attach($role);

    return $user;
}

it('rejects inactive administrators at login and on protected web and API routes', function () {
    $admin = makeAdminAccount();
    $token = $admin->createToken('integration')->plainTextToken;
    $admin->is_active = false;
    $admin->save();

    $this->post(route('admin.login.submit'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertForbidden();

    Auth::logout();

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertForbidden();
});

it('creates an administrator with a hashed password and assigned role', function () {
    $superAdmin = makeAdminAccount();
    $role = Role::create([
        'name' => 'Recruitment Officer',
        'description' => null,
        'is_protected' => false,
    ]);

    $password = 'Recruit#2026Password';

    $this->actingAs($superAdmin)
        ->post(route('admin.accounts.store'), [
            'name' => 'Recruitment Officer',
            'email' => 'recruitment@example.test',
            'password' => $password,
            'password_confirmation' => $password,
            'role_id' => $role->id,
            'is_admin' => false,
            'is_active' => false,
        ])
        ->assertRedirect(route('admin.accounts.index'));

    $admin = User::where('email', 'recruitment@example.test')->firstOrFail();

    expect($admin->is_admin)->toBeTrue()
        ->and($admin->is_active)->toBeTrue()
        ->and(Hash::check($password, $admin->password))->toBeTrue()
        ->and($admin->roles->contains('id', $role->id))->toBeTrue();
});

it('rejects account creation when password confirmation does not match', function () {
    $superAdmin = makeAdminAccount();
    $role = Role::create([
        'name' => 'Viewer',
        'description' => null,
        'is_protected' => false,
    ]);

    $this->actingAs($superAdmin)
        ->from(route('admin.accounts.index'))
        ->post(route('admin.accounts.store'), [
            'name' => 'New Administrator',
            'email' => 'new-admin@example.test',
            'password' => 'Recruit#2026Password',
            'password_confirmation' => 'Different#2026Password',
            'role_id' => $role->id,
        ])
        ->assertRedirect(route('admin.accounts.index'))
        ->assertSessionHasErrors('password');

    $this->assertDatabaseMissing('users', ['email' => 'new-admin@example.test']);
});

it('deactivates an administrator and revokes their Sanctum tokens', function () {
    $superAdmin = makeAdminAccount();
    $target = makeAdminAccount('Viewer', false);
    $plainTextToken = $target->createToken('integration')->plainTextToken;
    $tokenId = (int) explode('|', $plainTextToken, 2)[0];

    $this->actingAs($superAdmin)
        ->patch(route('admin.accounts.toggle-status', $target))
        ->assertRedirect(route('admin.accounts.index'));

    $this->assertDatabaseHas('users', [
        'id' => $target->id,
        'is_active' => false,
    ]);
    $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
});

it('prevents an administrator from deactivating their own account', function () {
    $admin = makeAdminAccount('Account Manager', false);
    $permission = Permission::create([
        'name' => 'admin-accounts.edit',
        'display_name' => 'Edit Admin Accounts',
        'module' => 'Profile Management',
    ]);
    $admin->roles()->firstOrFail()->permissions()->attach($permission);

    $this->actingAs($admin)
        ->patch(route('admin.accounts.toggle-status', $admin))
        ->assertForbidden();

    expect($admin->fresh()->is_active)->toBeTrue();
});

it('allows only a super admin to change non-protected role permissions', function () {
    $superAdmin = makeAdminAccount();
    $protectedRole = $superAdmin->roles()->firstOrFail();
    $viewerRole = Role::create([
        'name' => 'Viewer',
        'description' => null,
        'is_protected' => false,
    ]);
    $permission = Permission::create([
        'name' => 'reports.view',
        'display_name' => 'View Reports',
        'module' => 'Reports',
    ]);

    $this->actingAs($superAdmin)
        ->put(route('admin.accounts.permissions.update'), [
            'role_ids' => [$viewerRole->id],
            'permissions' => [
                $viewerRole->id => [$permission->id],
            ],
        ])
        ->assertRedirect(route('admin.accounts.index'));

    $activityLog = ActivityLog::where(
        'action',
        'Role Permissions Updated'
    )->firstOrFail();

    expect($activityLog->old_values)->toBe(['Viewer' => []])
        ->and($activityLog->new_values)->toBe([
            'Viewer' => ['View Reports'],
        ]);

    $this->put(route('admin.accounts.permissions.update'), [
        'role_ids' => [$protectedRole->id],
        'permissions' => [
            $protectedRole->id => [$permission->id],
        ],
    ])->assertForbidden();

    $this->assertDatabaseHas('permission_role', [
        'role_id' => $viewerRole->id,
        'permission_id' => $permission->id,
    ]);

    $viewer = makeAdminAccount('Another Role', false);

    $this->actingAs($viewer)
        ->put(route('admin.accounts.permissions.update'), [
            'role_ids' => [$viewerRole->id],
        ])
        ->assertForbidden();

    expect($protectedRole->fresh()->permissions()->whereKey($permission->id)->exists())
        ->toBeFalse();
});

it('requires the current password to change a profile password', function () {
    $admin = makeAdminAccount();
    $newPassword = 'New#Secure2026Password';

    $this->actingAs($admin)
        ->put(route('admin.profile.password.update'), [
            'current_password' => 'incorrect',
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ])
        ->assertSessionHasErrors('current_password');

    $this->put(route('admin.profile.password.update'), [
        'current_password' => 'password',
        'password' => $newPassword,
        'password_confirmation' => $newPassword,
    ])->assertRedirect(route('admin.profile.index'));

    expect(Hash::check($newPassword, $admin->fresh()->password))->toBeTrue();
});
