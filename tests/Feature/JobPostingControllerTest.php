<?php

use App\Models\ActivityLog;
use App\Models\JobPosting;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Qualification;
use App\Models\Requirement;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = Role::create([
        'name' => 'Job Posting Test Admin',
        'description' => null,
        'is_protected' => false,
    ]);

    foreach ([
        'job-postings.create',
        'job-postings.view',
        'job-postings.edit',
        'job-postings.delete',
        'job-postings.publish',
    ] as $permissionName) {
        $permission = Permission::create([
            'name' => $permissionName,
            'display_name' => $permissionName,
            'module' => 'Job Postings',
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

it('creates an activity log after creating a job posting', function () {
    $position = Position::create([
        'title' => 'Administrative Officer',
        'status' => 'Active',
    ]);
    $qualification = Qualification::create([
        'name' => 'Bachelor Degree',
        'category' => 'Education',
        'status' => 'Active',
    ]);
    $requirement = Requirement::create([
        'name' => 'Application Letter',
        'submission_type' => 'Required',
        'status' => 'Active',
    ]);

    $this->post(route('admin.job-postings.store'), [
        'position_id' => $position->id,
        'title' => 'Administrative Officer I',
        'description' => 'Administrative hiring announcement.',
        'place_of_assignment' => 'Head Office',
        'employment_type' => 'Plantilla',
        'number_of_vacancies' => 2,
        'application_deadline' => now()->addWeek()->toDateString(),
        'status' => 'Draft',
        'qualifications' => [$qualification->id],
        'requirements' => [$requirement->id],
    ])->assertRedirect(route('admin.job-postings.index'));

    $jobPosting = JobPosting::where('title', 'Administrative Officer I')->firstOrFail();

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Created',
        'module' => 'Job Postings',
        'description' => 'Created job posting: Administrative Officer I',
        'subject_type' => JobPosting::class,
        'subject_id' => $jobPosting->id,
    ]);
});

it('creates published values in an activity log after publishing a job posting', function () {
    $position = Position::create([
        'title' => 'Records Officer',
        'status' => 'Active',
    ]);
    $qualification = Qualification::create([
        'name' => 'Records Management Training',
        'category' => 'Training',
        'status' => 'Active',
    ]);
    $requirement = Requirement::create([
        'name' => 'Resume',
        'submission_type' => 'Required',
        'status' => 'Active',
    ]);
    $jobPosting = JobPosting::create([
        'position_id' => $position->id,
        'title' => 'Records Officer I',
        'description' => 'Old description',
        'place_of_assignment' => 'Records Office',
        'employment_type' => 'Contract of Service (COS)',
        'number_of_vacancies' => 1,
        'application_deadline' => now()->addWeek()->toDateString(),
        'status' => 'Draft',
    ]);
    $jobPosting->qualifications()->attach($qualification);
    $jobPosting->requirements()->attach($requirement);

    $this->put(route('admin.job-postings.update', $jobPosting), [
        'position_id' => $position->id,
        'title' => 'Records Officer I',
        'description' => 'Published description',
        'place_of_assignment' => 'Records Office',
        'employment_type' => 'Contract of Service (COS)',
        'number_of_vacancies' => 2,
        'application_deadline' => now()->addMonth()->toDateString(),
        'status' => 'Published',
        'qualifications' => [$qualification->id],
        'requirements' => [$requirement->id],
    ])->assertRedirect(route('admin.job-postings.index'));

    $activityLog = ActivityLog::where('action', 'Published')->firstOrFail();

    expect($activityLog->old_values['status'])->toBe('Draft')
        ->and($activityLog->new_values['status'])->toBe('Published')
        ->and($activityLog->old_values['number_of_vacancies'])->toBe(1)
        ->and($activityLog->new_values['number_of_vacancies'])->toBe(2);
});

it('creates an activity log after deleting a job posting', function () {
    $position = Position::create([
        'title' => 'Property Custodian',
        'status' => 'Active',
    ]);
    $jobPosting = JobPosting::create([
        'position_id' => $position->id,
        'title' => 'Property Custodian I',
        'description' => null,
        'place_of_assignment' => 'Supply Office',
        'employment_type' => 'Job Order',
        'number_of_vacancies' => 1,
        'application_deadline' => now()->addWeek()->toDateString(),
        'status' => 'Draft',
    ]);

    $this->delete(route('admin.job-postings.destroy', $jobPosting))
        ->assertRedirect(route('admin.job-postings.index'));

    $this->assertDatabaseMissing('job_postings', ['id' => $jobPosting->id]);
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Deleted',
        'module' => 'Job Postings',
        'description' => 'Deleted job posting: Property Custodian I',
        'subject_type' => JobPosting::class,
        'subject_id' => $jobPosting->id,
    ]);
});
