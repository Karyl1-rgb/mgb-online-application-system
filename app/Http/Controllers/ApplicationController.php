<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\JobPosting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    // STEP 1: Display personal information form
    public function create($jobPostingId)
    {
        $jobPosting = JobPosting::with([
            'position',
            'qualifications',
            'requirements'
        ])
            ->where('status', 'Published')
            ->whereDate('application_deadline', '>=', today())
            ->findOrFail($jobPostingId);

        $personalInfo = session("application_step1.{$jobPostingId}", []);

        return view('user.applications.create', compact(
            'jobPosting',
            'personalInfo'
        ));
    }

    // STEP 1: Save personal information temporarily in session
    public function storePersonalInfo(Request $request, $jobPostingId)
    {
        JobPosting::where('status', 'Published')
            ->whereDate('application_deadline', '>=', today())
            ->findOrFail($jobPostingId);

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'birthday' => ['required', 'date', 'before:today'],
            'sex' => ['required', 'in:Male,Female'],
            'civil_status' => ['required', 'in:Single,Married,Widowed,Separated'],
            'contact_number' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
            'degree_course' => ['nullable', 'string', 'max:255'],
            'year_graduated' => ['nullable', 'integer', 'min:1950', 'max:' . date('Y')],
            'eligibility' => ['nullable', 'string', 'max:255'],
        ]);

        session([
            "application_step1.{$jobPostingId}" => $validated
        ]);

        return redirect()
            ->route('public.applications.requirements', $jobPostingId)
            ->with('success', 'Personal information saved. Please proceed with your document submission.');
    }

    // STEP 2: Display document submission form
    public function showRequirements($jobPostingId)
    {
        $personalInfo = session("application_step1.{$jobPostingId}");

        if (!$personalInfo) {
            return redirect()
                ->route('public.applications.create', $jobPostingId)
                ->withErrors([
                    'application' => 'Please complete your personal information first.'
                ]);
        }

        $jobPosting = JobPosting::with([
            'position',
            'qualifications',
            'requirements'
        ])
            ->where('status', 'Published')
            ->whereDate('application_deadline', '>=', today())
            ->findOrFail($jobPostingId);

        return view('user.applications.requirements', compact(
            'jobPosting',
            'personalInfo'
        ));
    }

    // FINAL STEP: Validate, save application and upload documents
    public function submit(Request $request, $jobPostingId)
    {
        $personalInfo = session("application_step1.{$jobPostingId}");

        if (!$personalInfo) {
            return redirect()
                ->route('public.applications.create', $jobPostingId)
                ->withErrors([
                    'application' => 'Please complete your personal information first.'
                ]);
        }

        $jobPosting = JobPosting::with('requirements')
            ->where('status', 'Published')
            ->whereDate('application_deadline', '>=', today())
            ->findOrFail($jobPostingId);

        // Build validation rules based on the admin's requirements.
        $rules = [
            'documents' => ['nullable', 'array'],
        ];

        foreach ($jobPosting->requirements as $requirement) {
            $documentName = strtolower($requirement->name);

            $allowMultiple =
                str_contains($documentName, 'certificate') ||
                str_contains($documentName, 'license') ||
                str_contains($documentName, 'training');

            $field = 'documents.' . $requirement->id;

           if ($allowMultiple) {
    $rules[$field] = $requirement->submission_type === 'Required'
        ? ['required', 'array', 'min:1']
        : ['nullable', 'array'];

                $rules[$field . '.*'] = [
                    'required',
                    'file',
                    'mimes:pdf,jpg,jpeg,png',
                    'max:5120',
                ];
            } else {
                $rules[$field] = $requirement->submission_type === 'Required'
    ? ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']
    : ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
            }
        }

        $validated = $request->validate($rules);

        $storedFiles = [];

        try {
            $application = DB::transaction(function () use (
                $personalInfo,
                $jobPosting,
                $request,
                &$storedFiles
            ) {
                // Generate a unique tracking number.
                do {
                    $trackingNumber = 'APP-' . strtoupper(Str::random(10));
                } while (
                    Application::where('tracking_number', $trackingNumber)->exists()
                );

                // Save applicant information.
                $application = Application::create([
                    'job_posting_id' => $jobPosting->id,
                    'tracking_number' => $trackingNumber,
                    'email' => $personalInfo['email'],
                    'first_name' => $personalInfo['first_name'],
                    'middle_name' => $personalInfo['middle_name'] ?? null,
                    'last_name' => $personalInfo['last_name'],
                    'birthday' => $personalInfo['birthday'],
                    'sex' => $personalInfo['sex'],
                    'civil_status' => $personalInfo['civil_status'],
                    'contact_number' => $personalInfo['contact_number'],
                    'address' => $personalInfo['address'],
                    'degree_course' => $personalInfo['degree_course'] ?? null,
                    'year_graduated' => $personalInfo['year_graduated'] ?? null,
                    'eligibility' => $personalInfo['eligibility'] ?? null,
                    'status' => 'Submitted',
                ]);

                // Save uploaded documents privately.
                foreach ($jobPosting->requirements as $requirement) {
                    $files = $request->file(
                        'documents.' . $requirement->id
                    );

                    if (!$files) {
                        continue;
                    }

                    // Convert a single uploaded file into an array
                    // so both single and multiple uploads use one loop.
                    if (!is_array($files)) {
                        $files = [$files];
                    }

                    foreach ($files as $file) {
                        if (!$file || !$file->isValid()) {
                            continue;
                        }

                        $originalName = $file->getClientOriginalName();

                        $storedPath = $file->store(
                            'applications/' . $trackingNumber,
                            'local'
                        );

                        $storedFiles[] = $storedPath;

                        ApplicationDocument::create([
                            'application_id' => $application->id,
                            'document_type' => $requirement->name,
                            'original_filename' => $originalName,
                            'file_path' => $storedPath,
                        ]);
                    }
                }

                return $application;
            });

        } catch (\Throwable $e) {
            // Remove any files already stored if saving fails.
            foreach ($storedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            Log::error('Application submission failed: ' . $e->getMessage());

            return back()->withErrors([
                'application' => 'We could not submit your application. Please try again.'
            ])->withInput();
        }

        // Clear temporary personal information after successful submission.
        session()->forget("application_step1.{$jobPostingId}");

        app(ActivityLogger::class)->logApplicant(
            'Submitted',
            'Applications',
            'Applicant submitted an application for: ' . $jobPosting->title,
            $application,
            null,
            [
                'job_posting_id' => $jobPosting->id,
                'status' => $application->status,
            ]
        );

        // Attempt to email the tracking number.
        // Actual delivery requires a working mail configuration.
        try {
            Mail::raw(
                "Dear {$application->first_name},\n\n" .
                "Your application for {$jobPosting->title} has been successfully submitted.\n\n" .
                "Your tracking number is: {$application->tracking_number}\n\n" .
                "Please keep this tracking number and your email address so you can check your application status.\n\n" .
                "Thank you.",
                function ($message) use ($application) {
                    $message->to($application->email)
                        ->subject('Application Submission - Tracking Number');
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Tracking email could not be sent: ' . $e->getMessage());
        }

        return view('user.applications.submitted', compact('application'));
        
    }
    // DISPLAY APPLICATION TRACKING FORM
public function showTrackingForm()
{
    return view('user.applications.track');
}


// VERIFY TRACKING NUMBER AND EMAIL
public function track(Request $request)
{
    $validated = $request->validate([
        'tracking_number' => ['required', 'string', 'max:30'],
        'email' => ['required', 'email', 'max:255'],
    ]);

  $application = Application::with([
    'jobPosting.position',
    'jobPosting.requirements',
    'documents',
    'messages' => function ($query) {
        $query->latest();
    },
    'interviews' => function ($query) {
        $query->with('interviewer')
            ->orderByDesc('interview_date')
            ->orderByDesc('start_time');
    },
])
        ->where('tracking_number', strtoupper(trim($validated['tracking_number'])))
        ->where('email', $validated['email'])
        ->first();

    if (!$application) {
        return back()
            ->withErrors([
                'tracking' => 'No application was found using the tracking number and email address provided.',
            ])
            ->withInput($request->only('tracking_number', 'email'));
    }

    return view('user.applications.tracking-result', compact('application'));
}

// UPLOAD MISSING DOCUMENTS FROM APPLICATION TRACKING

// UPLOAD MISSING DOCUMENTS FROM APPLICATION TRACKING
public function uploadMissingDocuments(Request $request)
{
    $validated = $request->validate([
        'tracking_number' => ['required', 'string', 'max:30'],
        'email' => ['required', 'email', 'max:255'],
        'documents' => ['required', 'array', 'min:1'],
    ]);

    $application = Application::with([
        'jobPosting.requirements',
        'documents'
    ])
        ->where('tracking_number', strtoupper(trim($validated['tracking_number'])))
        ->where('email', trim($validated['email']))
        ->first();

    if (!$application) {
        return back()->withErrors([
            'upload' => 'Application verification failed.'
        ]);
    }

    // Identify requirements that allow later submission.
    $allowedRequirements = $application->jobPosting->requirements
        ->filter(function ($requirement) {
            return strtolower(trim($requirement->submission_type))
                === 'required - allow later submission';
        });

    // Prevent uploading requirements that have already been submitted.
    $uploadedTypes = $application->documents
        ->pluck('document_type')
        ->map(fn ($type) => strtolower(trim($type)))
        ->unique();

    $missingRequirements = $allowedRequirements->filter(function ($requirement) use ($uploadedTypes) {
        return !$uploadedTypes->contains(strtolower(trim($requirement->name)));
    })->keyBy('id');

    $rules = [
        'documents' => ['required', 'array', 'min:1'],
    ];

    foreach ($missingRequirements as $requirement) {
        $field = 'documents.' . $requirement->id;

        $documentName = strtolower($requirement->name);

        $allowMultiple =
            str_contains($documentName, 'certificate') ||
            str_contains($documentName, 'license') ||
            str_contains($documentName, 'training');

        if ($allowMultiple) {
            $rules[$field] = ['sometimes', 'array', 'min:1'];
            $rules[$field . '.*'] = [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ];
        } else {
            $rules[$field] = [
                'sometimes',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ];
        }
    }

    $validatedFiles = $request->validate($rules);

    // Ensure at least one actual file was selected.
    $hasFiles = false;

    foreach ($request->file('documents', []) as $files) {
        if (is_array($files)) {
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $hasFiles = true;
                }
            }
        } elseif ($files && $files->isValid()) {
            $hasFiles = true;
        }
    }

    if (!$hasFiles) {
        return back()->withErrors([
            'upload' => 'Please select at least one document before submitting.'
        ]);
    }

    $storedFiles = [];

    try {
        DB::transaction(function () use (
            $request,
            $application,
            $missingRequirements,
            &$storedFiles
        ) {
            foreach ($missingRequirements as $requirement) {

                $files = $request->file('documents.' . $requirement->id);

                if (!$files) {
                    continue;
                }

                if (!is_array($files)) {
                    $files = [$files];
                }

                foreach ($files as $file) {

                    if (!$file || !$file->isValid()) {
                        continue;
                    }

                    $storedPath = $file->store(
                        'applications/' . $application->tracking_number,
                        'local'
                    );

                    if (!$storedPath) {
                        throw new \RuntimeException('File storage failed.');
                    }

                    $storedFiles[] = $storedPath;

                    ApplicationDocument::create([
                        'application_id' => $application->id,
                        'document_type' => $requirement->name,
                        'original_filename' => $file->getClientOriginalName(),
                        'file_path' => $storedPath,
                    ]);
                }
            }
        });

    } catch (\Throwable $e) {

        foreach ($storedFiles as $path) {
            Storage::disk('local')->delete($path);
        }

        Log::error('Missing document upload failed: ' . $e->getMessage());

        return back()->withErrors([
            'upload' => 'Document upload failed. Please try again.'
        ]);
    }

    app(ActivityLogger::class)->logApplicant(
        'Uploaded Documents',
        'Applications',
        'Applicant uploaded follow-up documents.',
        $application,
        null,
        [
            'uploaded_document_count' => count($storedFiles),
        ]
    );

    $application = Application::with([
        'jobPosting.position',
        'jobPosting.requirements',
        'documents',
        'messages' => function ($query) {
            $query->latest();
        },
        'interviews' => function ($query) {
            $query->with('interviewer')
                ->orderByDesc('interview_date')
                ->orderByDesc('start_time');
        },
    ])->findOrFail($application->id);

    $request->session()->now('success', 'Your pending documents have been successfully submitted!');

    return view('user.applications.tracking-result', compact('application'));
}


}