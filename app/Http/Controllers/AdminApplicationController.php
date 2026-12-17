<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Position;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminApplicationController extends Controller
{
    /**
     * Display the admin dashboard with application statistics.
     */
    public function dashboard()
    {
        $totalApplications = Application::count();

        $pendingApplications = Application::whereIn('status', [
            'Submitted',
            'Under Review',
            'For Compliance',
        ])->count();

        $acceptedApplications = Application::where(
            'status',
            'Accepted'
        )->count();

        $availablePositions = Position::where(
            'status',
            'Active'
        )->count();

        $applications = Application::with('jobPosting.position')
            ->whereNotIn('status', [
                'Accepted',
                'Disqualified',
                'Rejected',
            ])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalApplications',
            'pendingApplications',
            'acceptedApplications',
            'availablePositions',
            'applications'
        ));
    }

    /**
     * Display applications that are still undergoing evaluation.
     * Accepted applications are displayed in the Applicant section.
     */
    public function index(Request $request)
    {
        $applications = Application::with('jobPosting.position')
            ->whereNotIn('status', [
                'Accepted',
                'Disqualified',
                'Rejected',
            ])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tracking_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.applications.index', compact('applications'));
    }

    /**
     * Display the details of a specific application.
     */
    public function show($id)
    {
        $application = Application::with([
            'jobPosting.position',
            'jobPosting.requirements',
            'documents',
            'messages',
        ])->findOrFail($id);

        return view('admin.applications.show', compact('application'));
    }

    /**
     * Securely display an uploaded applicant document.
     */
    public function viewDocument($documentId)
    {
        $document = ApplicationDocument::findOrFail($documentId);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($document->file_path), 404);

        $path = $disk->path($document->file_path);

        return response()->file($path, [
            'Content-Type' => mime_content_type($path) ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.
                addslashes(basename($document->original_filename)).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Download an uploaded applicant document.
     */
    public function downloadDocument($documentId)
    {
        $document = ApplicationDocument::findOrFail($documentId);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($document->file_path), 404);

        return $disk->download(
            $document->file_path,
            $document->original_filename
        );
    }

    /**
     * Update the status of an application.
     */
    public function updateStatus(Request $request, int|string $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:Submitted,Under Review,Qualified,Disqualified,For Compliance,Accepted,Rejected',
            ],
        ]);

        $application = Application::findOrFail($id);

        $requiredPermission = match ($validated['status']) {
            'Accepted' => 'applications.accept',
            'Rejected', 'Disqualified' => 'applications.reject',
            default => 'applications.review',
        };

        abort_unless(
            $request->user()?->hasPermissionTo($requiredPermission),
            403
        );

        $oldStatus = $application->status;

        $application->update([
            'status' => $validated['status'],
        ]);

        if ($oldStatus !== $application->status) {
            app(ActivityLogger::class)->log(
                'Status Updated',
                'Applications',
                'Application status changed from ' . $oldStatus .
                    ' to ' . $application->status,
                $application,
                [
                    'status' => $oldStatus,
                ],
                [
                    'status' => $application->status,
                ]
            );
        }

        return redirect()
            ->route('admin.applications.show', $application->id)
            ->with('success', 'Application status updated successfully.');
    }
}
