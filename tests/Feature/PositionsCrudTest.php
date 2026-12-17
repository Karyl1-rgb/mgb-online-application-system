<?php

use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = Role::create([
        'name' => 'Position Test Super Admin',
        'description' => null,
        'is_protected' => false,
    ]);

    $permission = Permission::create([
        'name' => 'positions.manage',
        'display_name' => 'Manage Positions',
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

it('lists positions for the admin resource', function () {
    $position = Position::create([
        'title' => 'Office assistant',
        'description' => 'Supports office operations.',
        'status' => 'Active',
    ]);

    $this->get(route('admin.positions.index'))
        ->assertOk()
        ->assertSee('Position List')
        ->assertSee('positions-table');

    $this->get(route('admin.positions.show', $position))
        ->assertOk()
        ->assertSee('Position details')
        ->assertSee('Office assistant');
});

it('creates a position after validating its fields', function () {
    $this->post(route('admin.positions.store'), [
        'title' => 'Records clerk',
        'description' => 'Maintains department records.',
        'status' => 'Inactive',
    ])->assertRedirect(route('admin.positions.index'));

    $this->assertDatabaseHas('positions', [
        'title' => 'Records clerk',
        'description' => 'Maintains department records.',
        'status' => 'Inactive',
    ]);

    $position = Position::where('title', 'Records clerk')->firstOrFail();
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Created',
        'module' => 'Positions',
        'description' => 'Created position: Records clerk',
        'subject_type' => Position::class,
        'subject_id' => $position->id,
    ]);
});

it('rejects invalid position status', function () {
    $this->from(route('admin.positions.create'))
        ->post(route('admin.positions.store'), [
            'title' => 'Records clerk',
            'status' => 'Pending',
        ])
        ->assertRedirect(route('admin.positions.create'))
        ->assertSessionHasErrors('status');

    $this->assertDatabaseCount('positions', 0);
});

it('updates and deletes a position', function () {
    $position = Position::create([
        'title' => 'Office assistant',
        'description' => 'Old description',
        'status' => 'Active',
    ]);

    $this->put(route('admin.positions.update', $position), [
        'title' => 'Senior office assistant',
        'description' => 'Updated description',
        'status' => 'Inactive',
    ])->assertRedirect(route('admin.positions.index'));

    $this->assertDatabaseHas('positions', [
        'id' => $position->id,
        'title' => 'Senior office assistant',
        'status' => 'Inactive',
    ]);
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Updated',
        'module' => 'Positions',
        'description' => 'Updated position: Senior office assistant',
        'subject_type' => Position::class,
        'subject_id' => $position->id,
    ]);

    $this->delete(route('admin.positions.destroy', $position))
        ->assertRedirect(route('admin.positions.index'));

    $this->assertDatabaseMissing('positions', ['id' => $position->id]);
    $this->assertDatabaseHas('activity_logs', [
        'action' => 'Deleted',
        'module' => 'Positions',
        'description' => 'Deleted position: Senior office assistant',
        'subject_type' => Position::class,
        'subject_id' => $position->id,
    ]);
});
