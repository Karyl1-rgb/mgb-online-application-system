<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\Position;
use App\Models\Qualification;
use App\Models\Requirement;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobPostingController extends Controller
{
    // ==========================================
    // ADMIN FUNCTIONS
    // ==========================================

    // Display all hiring announcements for admin.
    public function index()
    {
        $jobPostings = JobPosting::with('position')
            ->withCount(['qualifications', 'requirements'])
            ->latest()
            ->paginate(10);

        return view('admin.job-postings.index', compact('jobPostings'));
    }

    // Show the create hiring form.
    public function create()
    {
        $positions = Position::where('status', 'Active')
            ->orderBy('title')
            ->get();

        $qualifications = Qualification::where('status', 'Active')
            ->orderBy('name')
            ->get();

        $requirements = Requirement::where('status', 'Active')
            ->orderBy('name')
            ->get();

        return view('admin.job-postings.create', compact(
            'positions',
            'qualifications',
            'requirements'
        ));
    }

    // Save a new hiring announcement.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'position_id' => 'required|exists:positions,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'place_of_assignment' => 'required|string|max:255',
            'employment_type' => [
                'required',
                'in:Plantilla,Contract of Service (COS),Job Order,Temporary',
            ],
            'number_of_vacancies' => 'required|integer|min:1',
            'application_deadline' => 'required|date|after_or_equal:today',
            'status' => 'nullable|in:Draft,Published,Closed',
            'qualifications' => 'required|array|min:1',
            'qualifications.*' => 'required|exists:qualifications,id',
            'requirements' => 'required|array|min:1',
            'requirements.*' => 'required|exists:requirements,id',
        ]);

        if (isset($validated['status']) && $validated['status'] !== 'Draft') {
            abort_unless(
                $request->user()?->hasPermissionTo('job-postings.publish'),
                403
            );
        }

        $jobPosting = DB::transaction(function () use ($validated) {
            $jobPosting = JobPosting::create([
                'position_id' => $validated['position_id'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'place_of_assignment' => $validated['place_of_assignment'],
                'employment_type' => $validated['employment_type'],
                'number_of_vacancies' => $validated['number_of_vacancies'],
                'application_deadline' => $validated['application_deadline'],
                'status' => $validated['status'] ?? 'Draft',
            ]);

            $jobPosting->qualifications()->sync(
                $validated['qualifications']
            );

            $jobPosting->requirements()->sync(
                $validated['requirements']
            );

            return $jobPosting;
        });

        app(ActivityLogger::class)->log(
            'Created',
            'Job Postings',
            'Created job posting: ' . $jobPosting->title,
            $jobPosting,
            null,
            [
                'title' => $jobPosting->title,
                'position_id' => $jobPosting->position_id,
                'status' => $jobPosting->status,
                'number_of_vacancies' => $jobPosting->number_of_vacancies,
                'application_deadline' => $jobPosting->application_deadline,
                'qualifications' => $validated['qualifications'],
                'requirements' => $validated['requirements'],
            ]
        );

        return redirect()
            ->route('admin.job-postings.index')
            ->with('success', 'Hiring announcement saved successfully!');
    }

    // Show the edit form.
    public function edit(JobPosting $jobPosting)
    {
        $jobPosting->load(['qualifications', 'requirements']);

        $positions = Position::where('status', 'Active')
            ->orderBy('title')
            ->get();

        $qualifications = Qualification::where('status', 'Active')
            ->orderBy('name')
            ->get();

        $requirements = Requirement::where('status', 'Active')
            ->orderBy('name')
            ->get();

        return view('admin.job-postings.edit', compact(
            'jobPosting',
            'positions',
            'qualifications',
            'requirements'
        ));
    }

    // Update an existing hiring announcement.
    public function update(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $validated = $request->validate([
            'position_id' => 'required|exists:positions,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'place_of_assignment' => 'required|string|max:255',
            'employment_type' => [
                'required',
                'in:Plantilla,Contract of Service (COS),Job Order,Temporary',
            ],
            'number_of_vacancies' => 'required|integer|min:1',
            'application_deadline' => 'required|date',
            'status' => 'nullable|in:Draft,Published,Closed',
            'qualifications' => 'required|array|min:1',
            'qualifications.*' => 'required|exists:qualifications,id',
            'requirements' => 'required|array|min:1',
            'requirements.*' => 'required|exists:requirements,id',
        ]);

        if (
            isset($validated['status'])
            && $validated['status'] !== $jobPosting->status
        ) {
            abort_unless(
                $request->user()?->hasPermissionTo('job-postings.publish'),
                403
            );
        }

        $oldValues = [
            'position_id' => $jobPosting->position_id,
            'title' => $jobPosting->title,
            'description' => $jobPosting->description,
            'place_of_assignment' => $jobPosting->place_of_assignment,
            'employment_type' => $jobPosting->employment_type,
            'number_of_vacancies' => $jobPosting->number_of_vacancies,
            'application_deadline' => $jobPosting->application_deadline,
            'status' => $jobPosting->status,
            'qualifications' => $jobPosting->qualifications()->pluck('qualifications.id')->all(),
            'requirements' => $jobPosting->requirements()->pluck('requirements.id')->all(),
        ];

        DB::transaction(function () use ($validated, $jobPosting) {
            $jobPosting->update([
                'position_id' => $validated['position_id'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'place_of_assignment' => $validated['place_of_assignment'],
                'employment_type' => $validated['employment_type'],
                'number_of_vacancies' => $validated['number_of_vacancies'],
                'application_deadline' => $validated['application_deadline'],
                'status' => $validated['status'] ?? $jobPosting->status,
            ]);

            $jobPosting->qualifications()->sync(
                $validated['qualifications']
            );

            $jobPosting->requirements()->sync(
                $validated['requirements']
            );
        });

        $jobPosting->refresh();

        $newValues = [
            'position_id' => $jobPosting->position_id,
            'title' => $jobPosting->title,
            'description' => $jobPosting->description,
            'place_of_assignment' => $jobPosting->place_of_assignment,
            'employment_type' => $jobPosting->employment_type,
            'number_of_vacancies' => $jobPosting->number_of_vacancies,
            'application_deadline' => $jobPosting->application_deadline,
            'status' => $jobPosting->status,
            'qualifications' => $validated['qualifications'],
            'requirements' => $validated['requirements'],
        ];

        $action = 'Updated';

        if ($oldValues['status'] !== $newValues['status']) {
            if ($newValues['status'] === 'Published') {
                $action = 'Published';
            } elseif ($newValues['status'] === 'Closed') {
                $action = 'Closed';
            }
        }

        app(ActivityLogger::class)->log(
            $action,
            'Job Postings',
            $action . ' job posting: ' . $jobPosting->title,
            $jobPosting,
            $oldValues,
            $newValues
        );

        return redirect()
            ->route('admin.job-postings.index')
            ->with('success', 'Hiring announcement updated successfully!');
    }

    // Delete a hiring announcement.
    // Delete a hiring announcement safely.
    public function destroy(JobPosting $jobPosting)
    {
        // Check whether applicants have already applied.
        $hasApplications = Application::where(
            'job_posting_id',
            $jobPosting->id
        )->exists();

        if ($hasApplications) {
            return redirect()
                ->route('admin.job-postings.index')
                ->with(
                    'error',
                    'This hiring announcement cannot be deleted because applicants have already submitted applications for it.'
                );
        }

        $jobPostingTitle = $jobPosting->title;

        $oldValues = [
            'title' => $jobPosting->title,
            'position_id' => $jobPosting->position_id,
            'status' => $jobPosting->status,
            'number_of_vacancies' => $jobPosting->number_of_vacancies,
        ];

        $jobPosting->delete();

        app(ActivityLogger::class)->log(
            'Deleted',
            'Job Postings',
            'Deleted job posting: ' . $jobPostingTitle,
            $jobPosting,
            $oldValues,
            null
        );

        return redirect()
            ->route('admin.job-postings.index')
            ->with('success', 'Hiring announcement deleted successfully!');
    }

    // ==========================================
    // PUBLIC / APPLICANT FUNCTIONS
    // ==========================================

    // Display published hiring announcements to applicants.
    public function publicIndex()
    {
        $jobPostings = JobPosting::with('position')
            ->where('status', 'Published')
            ->whereDate('application_deadline', '>=', today())
            ->latest()
            ->paginate(10);

        return view('user.job-postings.index', compact('jobPostings'));
    }

    // Display the details of a published hiring announcement.
    public function publicShow($slug)
    {
        $jobPosting = JobPosting::with([
            'position',
            'qualifications',
            'requirements',
        ])
            ->where('slug', $slug)
            ->where('status', 'Published')
            ->whereDate('application_deadline', '>=', today())
            ->firstOrFail();

        return view('user.job-postings.show', compact('jobPosting'));
    }
}
