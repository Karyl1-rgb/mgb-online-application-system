<?php

use App\Models\Permission;
use App\Models\Qualification;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = Role::create([
        'name' => 'Qualification Test Admin',
        'description' => null,
        'is_protected' => false,
    ]);

    $permission = Permission::create([
        'name' => 'qualifications.manage',
        'display_name' => 'Manage Qualifications',
        'module' => 'Master Data',
    ]);
    $role->permissions()->attach($permission);

    $admin = User::factory()->create([
        'is_admin' => true,
        'is_active' => true,
    ]);
    $admin->roles()->attach($role);

    $this->actingAs($admin);
});

it('creates and logs a qualification', function () {
    $this->post(route('admin.qualifications.store'), [
        'name' => 'Bachelor Degree',
        'category' => 'Education',
        'description' => 'Bachelor-level education',
        'status' => 'Active',
    ])->assertRedirect(route('admin.qualifications.index'));

    $qualification = Qualification::where('name', 'Bachelor Degree')->firstOrFail();

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Created',
        'module' => 'Qualifications',
        'description' => 'Created qualification: Bachelor Degree',
        'subject_type' => Qualification::class,
        'subject_id' => $qualification->id,
    ]);
});

it('updates and logs a qualification', function () {
    $qualification = Qualification::create([
        'name' => 'Eligibility',
        'category' => 'Eligibility',
        'description' => 'Old description',
        'status' => 'Active',
    ]);

    $this->put(route('admin.qualifications.update', $qualification), [
        'name' => 'Civil Service Eligibility',
        'category' => 'Eligibility',
        'description' => 'Updated description',
        'status' => 'Inactive',
    ])->assertRedirect(route('admin.qualifications.index'));

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Updated',
        'module' => 'Qualifications',
        'description' => 'Updated qualification: Civil Service Eligibility',
        'subject_type' => Qualification::class,
        'subject_id' => $qualification->id,
    ]);
});

it('deletes and logs a qualification', function () {
    $qualification = Qualification::create([
        'name' => 'Experience',
        'category' => 'Experience',
        'description' => null,
        'status' => 'Active',
    ]);

    $this->delete(route('admin.qualifications.destroy', $qualification))
        ->assertRedirect(route('admin.qualifications.index'));

    $this->assertDatabaseMissing('qualifications', ['id' => $qualification->id]);
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Deleted',
        'module' => 'Qualifications',
        'description' => 'Deleted qualification: Experience',
        'subject_type' => Qualification::class,
        'subject_id' => $qualification->id,
    ]);
});
