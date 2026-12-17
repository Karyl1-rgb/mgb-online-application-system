<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'description' => 'Has full access to all system features.',
                'is_protected' => true,
            ],
            [
                'name' => 'HR Staff',
                'description' => 'Handles applicant records and recruitment activities.',
                'is_protected' => false,
            ],
            [
                'name' => 'Recruitment Officer',
                'description' => 'Manages job postings and application evaluation.',
                'is_protected' => false,
            ],
            [
                'name' => 'Viewer',
                'description' => 'Has read-only access to permitted system information.',
                'is_protected' => false,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }
    }
}