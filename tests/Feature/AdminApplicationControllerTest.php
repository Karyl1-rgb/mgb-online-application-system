<?php

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = Role::create([
        'name' => 'Application Review Test Admin',
        'description' => null,
        'is_protected' => false,
    ]);

    foreach (['applications.view', 'applications.review'] as $permissionName) {
        $permission = Permission::create([
            'name' => $permissionName,
            'display_name' => $permissionName,
            'module' => 'Applications',
        ]);
        $role->permissions()->attach($permission);
    }

    $admin = User::factory()->create([
        'is_admin' => true,
        'is_active' => true,
    ]);
    $admin->roles()->attach($role);

    $this->actingAs($admin);
});

it('logs an application status change', function () {
    $position = Position::create([
        'title' => 'Administrative Assistant',
        'status' => 'Active',
    ]);
    $jobPosting = JobPosting::create([
        'position_id' => $position->id,
        'title' => 'Administrative Assistant I',
        'place_of_assignment' => 'Head Office',
        'employment_type' => 'Plantilla',
        'number_of_vacancies' => 1,
        'application_deadline' => now()->addMonth()->toDateString(),
        'status' => 'Published',
    ]);
    $application = Application::create([
        'job_posting_id' => $jobPosting->id,
        'tracking_number' => 'APP-STATUS-001',
        'email' => 'applicant@example.com',
        'first_name' => 'Alex',
        'last_name' => 'Applicant',
        'birthday' => '1995-01-01',
        'sex' => 'Prefer not to say',
        'civil_status' => 'Single',
        'contact_number' => '09171234567',
        'address' => 'Test Address',
        'status' => 'Submitted',
    ]);

    $this->patch(route('admin.applications.update-status', $application->id), [
        'status' => 'Under Review',
    ])->assertRedirect(route('admin.applications.show', $application->id));

    $this->assertDatabaseHas('applications', [
        'id' => $application->id,
        'status' => 'Under Review',
    ]);
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Status Updated',
        'module' => 'Applications',
        'description' => 'Application status changed from Submitted to Under Review',
        'subject_type' => Application::class,
        'subject_id' => $application->id,
    ]);
});

it('does not log an unchanged application status', function () {
    $position = Position::create([
        'title' => 'Records Assistant',
        'status' => 'Active',
    ]);
    $jobPosting = JobPosting::create([
        'position_id' => $position->id,
        'title' => 'Records Assistant I',
        'place_of_assignment' => 'Records Office',
        'employment_type' => 'Job Order',
        'number_of_vacancies' => 1,
        'application_deadline' => now()->addMonth()->toDateString(),
        'status' => 'Published',
    ]);
    $application = Application::create([
        'job_posting_id' => $jobPosting->id,
        'tracking_number' => 'APP-STATUS-002',
        'email' => 'same-status@example.com',
        'first_name' => 'Sam',
        'last_name' => 'Applicant',
        'birthday' => '1995-01-01',
        'sex' => 'Prefer not to say',
        'civil_status' => 'Single',
        'contact_number' => '09171234567',
        'address' => 'Test Address',
        'status' => 'Submitted',
    ]);

    $this->patch(route('admin.applications.update-status', $application->id), [
        'status' => 'Submitted',
    ])->assertRedirect(route('admin.applications.show', $application->id));

    $this->assertDatabaseCount('activity_logs', 0);
});
