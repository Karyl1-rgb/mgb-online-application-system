<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = Permission::all()->keyBy('name');

        $rolePermissions = [
            'Super Admin' => $permissions->keys()->all(),

            'HR Staff' => [
                'dashboard.view',
                'applications.view',
                'applications.review',
                'applications.message',
                'applicants.view',
                'applicants.documents.download',
                'reports.view',
                'interviews.view',
                'interviews.create',
                'interviews.edit',
                'interviews.cancel',
                'interviews.complete',
                'profile.manage',
            ],

            'Recruitment Officer' => [
                'dashboard.view',
                'job-postings.view',
                'job-postings.create',
                'job-postings.edit',
                'job-postings.publish',
                'applications.view',
                'applications.review',
                'applications.accept',
                'applications.reject',
                'applications.message',
                'applicants.view',
                'reports.view',
                'interviews.view',
                'interviews.create',
                'interviews.edit',
                'interviews.cancel',
                'interviews.complete',
                'profile.manage',
            ],

            'Viewer' => [
                'dashboard.view',
                'job-postings.view',
                'applications.view',
                'applicants.view',
                'reports.view',
                'interviews.view',
                'profile.manage',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            $role = Role::where('name', $roleName)->first();

            if (!$role) {
                continue;
            }

            $permissionIds = collect($permissionNames)
                ->map(fn ($name) => $permissions->get($name)?->id)
                ->filter()
                ->values()
                ->all();

            $role->permissions()->sync($permissionIds);
        }
    }
}