<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['name' => 'dashboard.view', 'display_name' => 'View Dashboard', 'module' => 'Dashboard'],

            // Job Postings
            ['name' => 'job-postings.view', 'display_name' => 'View Job Postings', 'module' => 'Job Postings'],
            ['name' => 'job-postings.create', 'display_name' => 'Create Job Postings', 'module' => 'Job Postings'],
            ['name' => 'job-postings.edit', 'display_name' => 'Edit Job Postings', 'module' => 'Job Postings'],
            ['name' => 'job-postings.delete', 'display_name' => 'Delete Job Postings', 'module' => 'Job Postings'],
            ['name' => 'job-postings.publish', 'display_name' => 'Publish Job Postings', 'module' => 'Job Postings'],

            // Applications
            ['name' => 'applications.view', 'display_name' => 'View Applications', 'module' => 'Applications'],
            ['name' => 'applications.review', 'display_name' => 'Review Applications', 'module' => 'Applications'],
            ['name' => 'applications.accept', 'display_name' => 'Accept Applicants', 'module' => 'Applications'],
            ['name' => 'applications.reject', 'display_name' => 'Reject Applicants', 'module' => 'Applications'],
            ['name' => 'applications.message', 'display_name' => 'Send Applicant Messages', 'module' => 'Applications'],

            // Applicants
            ['name' => 'applicants.view', 'display_name' => 'View Accepted Applicants', 'module' => 'Applicants'],
            ['name' => 'applicants.documents.download', 'display_name' => 'Download Applicant Documents', 'module' => 'Applicants'],

            // Master Data
            ['name' => 'positions.manage', 'display_name' => 'Manage Positions', 'module' => 'Master Data'],
            ['name' => 'qualifications.manage', 'display_name' => 'Manage Qualifications', 'module' => 'Master Data'],
            ['name' => 'requirements.manage', 'display_name' => 'Manage Requirements', 'module' => 'Master Data'],

            // Reports
            ['name' => 'reports.view', 'display_name' => 'View Reports', 'module' => 'Reports'],
            ['name' => 'reports.export', 'display_name' => 'Export Reports', 'module' => 'Reports'],

            // Interview Management
['name' => 'interviews.view', 'display_name' => 'View Interviews', 'module' => 'Interview Management'],
['name' => 'interviews.create', 'display_name' => 'Schedule Interviews', 'module' => 'Interview Management'],
['name' => 'interviews.edit', 'display_name' => 'Edit Interview Schedules', 'module' => 'Interview Management'],
['name' => 'interviews.cancel', 'display_name' => 'Cancel Interviews', 'module' => 'Interview Management'],
['name' => 'interviews.complete', 'display_name' => 'Mark Interviews as Completed', 'module' => 'Interview Management'],

            // Profile Management
            ['name' => 'admin-accounts.view', 'display_name' => 'View Admin Accounts', 'module' => 'Profile Management'],
            ['name' => 'admin-accounts.create', 'display_name' => 'Create Admin Accounts', 'module' => 'Profile Management'],
            ['name' => 'admin-accounts.edit', 'display_name' => 'Edit Admin Accounts', 'module' => 'Profile Management'],
            ['name' => 'admin-accounts.delete', 'display_name' => 'Delete Admin Accounts', 'module' => 'Profile Management'],
            ['name' => 'profile.manage', 'display_name' => 'Manage Own Profile', 'module' => 'Profile Management'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }
    }
}