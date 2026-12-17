<?php

use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AdminApplicationController;
use App\Http\Controllers\AdminApplicationMessageController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\QualificationController;
use App\Http\Controllers\RequirementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::middleware('auth')->group(function () {
        // Activity Logs - Super Admin only
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->middleware('superadmin')
            ->name('activity-logs.index');

        Route::get('/dashboard', [AdminApplicationController::class, 'dashboard'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        Route::get('/reports', [ReportController::class, 'index'])
            ->middleware('permission:reports.view')
            ->name('reports.index');

        Route::get('/accounts', [AdminAccountController::class, 'index'])
            ->middleware('permission:admin-accounts.view')
            ->name('accounts.index');

        Route::get('/accounts/create', [AdminAccountController::class, 'create'])
            ->middleware('permission:admin-accounts.create')
            ->name('accounts.create');

        Route::post('/accounts', [AdminAccountController::class, 'store'])
            ->middleware('permission:admin-accounts.create')
            ->name('accounts.store');

        Route::put('/accounts/permissions', [
            AdminAccountController::class,
            'updateRolePermissions',
        ])
            ->middleware('permission:admin-accounts.edit')
            ->name('accounts.permissions.update');

        Route::get('/accounts/{user}/edit', [AdminAccountController::class, 'edit'])
            ->middleware('permission:admin-accounts.edit')
            ->name('accounts.edit');

        Route::put('/accounts/{user}', [AdminAccountController::class, 'update'])
            ->middleware('permission:admin-accounts.edit')
            ->name('accounts.update');

        Route::patch('/accounts/{user}/toggle-status', [
            AdminAccountController::class,
            'toggleStatus',
        ])
            ->middleware('permission:admin-accounts.edit')
            ->name('accounts.toggle-status');

        Route::delete('/accounts/{user}', [AdminAccountController::class, 'destroy'])
            ->middleware('permission:admin-accounts.delete')
            ->name('accounts.destroy');

        Route::get('/profile', [ProfileController::class, 'index'])
            ->middleware('permission:profile.manage')
            ->name('profile.index');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->middleware('permission:profile.manage')
            ->name('profile.update');

        Route::get('/profile/change-password', [ProfileController::class, 'editPassword'])
            ->middleware('permission:profile.manage')
            ->name('profile.password.edit');

        Route::put('/profile/change-password', [ProfileController::class, 'updatePassword'])
            ->middleware('permission:profile.manage')
            ->name('profile.password.update');

        Route::get('/applications/documents/{documentId}/view', [
            AdminApplicationController::class,
            'viewDocument',
        ])
            ->middleware('permission:applicants.documents.download')
            ->name('applications.documents.view');

        Route::get('/applications/documents/{documentId}/download', [
            AdminApplicationController::class,
            'downloadDocument',
        ])
            ->middleware('permission:applicants.documents.download')
            ->name('applications.documents.download');

        Route::post('/applications/{applicationId}/messages', [
            AdminApplicationMessageController::class,
            'store',
        ])
            ->middleware('permission:applications.message')
            ->name('applications.messages.store');

        Route::get('/applicants', [ApplicantController::class, 'index'])
            ->middleware('permission:applicants.view')
            ->name('applicants.index');

        Route::get('/applications/{id}', [AdminApplicationController::class, 'show'])
            ->middleware('permission:applications.view')
            ->name('applications.show');

        Route::get('/applications', [AdminApplicationController::class, 'index'])
            ->middleware('permission:applications.view')
            ->name('applications.index');

        Route::patch('/applications/{id}/status', [
            AdminApplicationController::class,
            'updateStatus',
        ])
            ->middleware('permission:applications.view')
            ->name('applications.update-status');

        Route::resource('positions', PositionController::class)
            ->middleware('permission:positions.manage');

        Route::resource('qualifications', QualificationController::class)
            ->middleware('permission:qualifications.manage');

        Route::resource('requirements', RequirementController::class)
            ->middleware('permission:requirements.manage');

        // CREATE AND STORE JOB POSTINGS
Route::resource('job-postings', JobPostingController::class)
    ->only(['create', 'store'])
    ->middleware('permission:job-postings.create');

// VIEW JOB POSTINGS
Route::resource('job-postings', JobPostingController::class)
    ->only(['index', 'show'])
    ->middleware('permission:job-postings.view');

// EDIT AND UPDATE JOB POSTINGS
Route::resource('job-postings', JobPostingController::class)
    ->only(['edit', 'update'])
    ->middleware('permission:job-postings.edit');

// DELETE JOB POSTINGS
Route::resource('job-postings', JobPostingController::class)
    ->only(['destroy'])
    ->middleware('permission:job-postings.delete');

        // INTERVIEW MANAGEMENT

        Route::get('/interviews', [InterviewController::class, 'index'])
            ->middleware('permission:interviews.view')
            ->name('interviews.index');

        Route::get('/interviews/create', [InterviewController::class, 'create'])
            ->middleware('permission:interviews.create')
            ->name('interviews.create');

        Route::post('/interviews', [InterviewController::class, 'store'])
            ->middleware('permission:interviews.create')
            ->name('interviews.store');

        // Edit or reschedule an interview
        Route::get('/interviews/{interview}/edit', [InterviewController::class, 'edit'])
            ->middleware('permission:interviews.edit')
            ->name('interviews.edit');

        Route::put('/interviews/{interview}', [InterviewController::class, 'update'])
            ->middleware('permission:interviews.edit')
            ->name('interviews.update');

        // Cancel an interview
        Route::patch('/interviews/{interview}/cancel', [InterviewController::class, 'cancel'])
            ->middleware('permission:interviews.cancel')
            ->name('interviews.cancel');

        // Mark an interview as completed
        Route::patch('/interviews/{interview}/complete', [InterviewController::class, 'complete'])
            ->middleware('permission:interviews.complete')
            ->name('interviews.complete');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
});

Route::get('/careers', [JobPostingController::class, 'publicIndex'])
    ->name('public.job-postings.index');

Route::get('/careers/{slug}', [JobPostingController::class, 'publicShow'])
    ->name('public.job-postings.show');

Route::get('/track-application', [ApplicationController::class, 'showTrackingForm'])
    ->name('public.applications.track');

Route::post('/track-application', [ApplicationController::class, 'track'])
    ->name('public.applications.track.submit');

Route::post('/track-application/upload', [ApplicationController::class, 'uploadMissingDocuments'])
    ->name('public.applications.documents.upload');

Route::get('/careers/{jobPostingId}/apply', [ApplicationController::class, 'create'])
    ->name('public.applications.create');

Route::post('/careers/{jobPostingId}/apply', [ApplicationController::class, 'storePersonalInfo'])
    ->name('public.applications.personal-info');

Route::get('/careers/{jobPostingId}/apply/requirements', [ApplicationController::class, 'showRequirements'])
    ->name('public.applications.requirements');

Route::post('/careers/{jobPostingId}/apply/submit', [ApplicationController::class, 'submit'])
    ->name('public.applications.submit');
