<?php

use App\Models\ActivityLog;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('logs applicant actions as Applicant despite an authenticated user', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin);

    $activityLog = app(ActivityLogger::class)->logApplicant(
        'Submitted',
        'Applications',
        'Applicant submitted an application.'
    );

    expect($activityLog->user_id)->toBeNull()
        ->and($activityLog->user_name)->toBe('Applicant');

    $this->assertDatabaseHas('activity_logs', [
        'id' => $activityLog->id,
        'user_id' => null,
        'user_name' => 'Applicant',
    ]);
});
