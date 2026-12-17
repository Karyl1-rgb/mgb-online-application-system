<?php

use App\Models\Permission;
use App\Models\Requirement;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = Role::create([
        'name' => 'Requirement Test Admin',
        'description' => null,
        'is_protected' => false,
    ]);

    $permission = Permission::create([
        'name' => 'requirements.manage',
        'display_name' => 'Manage Requirements',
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

it('creates and logs a requirement', function () {
    $this->post(route('admin.requirements.store'), [
        'name' => 'Application Letter',
        'description' => 'A signed application letter',
        'submission_type' => 'Required',
        'status' => 'Active',
    ])->assertRedirect(route('admin.requirements.index'));

    $requirement = Requirement::where('name', 'Application Letter')->firstOrFail();

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Created',
        'module' => 'Requirements',
        'description' => 'Created requirement: Application Letter',
        'subject_type' => Requirement::class,
        'subject_id' => $requirement->id,
    ]);
});

it('updates and logs a requirement', function () {
    $requirement = Requirement::create([
        'name' => 'Resume',
        'description' => 'Old description',
        'submission_type' => 'Required',
        'status' => 'Active',
    ]);

    $this->put(route('admin.requirements.update', $requirement), [
        'name' => 'Updated Resume',
        'description' => 'Updated description',
        'submission_type' => 'Optional',
        'status' => 'Inactive',
    ])->assertRedirect(route('admin.requirements.index'));

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Updated',
        'module' => 'Requirements',
        'description' => 'Updated requirement: Updated Resume',
        'subject_type' => Requirement::class,
        'subject_id' => $requirement->id,
    ]);
});

it('deletes and logs a requirement', function () {
    $requirement = Requirement::create([
        'name' => 'Transcript',
        'description' => null,
        'submission_type' => 'Required',
        'status' => 'Active',
    ]);

    $this->delete(route('admin.requirements.destroy', $requirement))
        ->assertRedirect(route('admin.requirements.index'));

    $this->assertDatabaseMissing('requirements', ['id' => $requirement->id]);
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Deleted',
        'module' => 'Requirements',
        'description' => 'Deleted requirement: Transcript',
        'subject_type' => Requirement::class,
        'subject_id' => $requirement->id,
    ]);
});
