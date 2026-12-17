<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\Interview;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | EXISTING APPLICATION REPORT AND FILTERS
        |--------------------------------------------------------------------------
        */

        $query = Application::with([
            'jobPosting.position',
        ]);

        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $applications = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalApplications = Application::count();

        $disqualifiedApplications = Application::where(
            'status',
            'Disqualified'
        )->count();

        $rejectedApplications = Application::where(
            'status',
            'Rejected'
        )->count();

        $acceptedApplications = Application::where(
            'status',
            'Accepted'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | A. JOB POSITION DEMAND ANALYSIS
        |--------------------------------------------------------------------------
        */

        $demandQuery = JobPosting::with('position')
            ->withCount('applications');

        if ($request->filled('year') && $request->year !== 'All') {
            $demandQuery->whereYear('created_at', $request->year);
        }

        if (
            $request->filled('posting_status')
            && $request->posting_status !== 'All'
        ) {
            $demandQuery->where('status', $request->posting_status);
        }

        $jobPostings = $demandQuery->latest()->get();

        $totalJobPostings = $jobPostings->count();

        $totalVacancies = $jobPostings->sum('number_of_vacancies');

        $totalDemandApplicants = $jobPostings->sum('applications_count');

        $totalDemandAccepted = Application::whereIn(
            'job_posting_id',
            $jobPostings->pluck('id')
        )->where('status', 'Accepted')->count();

        $jobPostings->each(function ($posting) {
            $vacancies = $posting->number_of_vacancies;

            $acceptedCount = $posting->applications()
                ->where('status', 'Accepted')
                ->count();

            $posting->applicants_per_vacancy = $vacancies > 0
                ? round($posting->applications_count / $vacancies, 2)
                : 0;

            $posting->vacancy_utilization = $vacancies > 0
                ? round(($acceptedCount / $vacancies) * 100, 2)
                : 0;
        });

        $availableYears = JobPosting::selectRaw(
            'YEAR(created_at) as year'
        )
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');


        /*
        |--------------------------------------------------------------------------
        | B. RECRUITMENT SUCCESS ANALYSIS
        |--------------------------------------------------------------------------
        */

        $applicationStatusCounts = Application::selectRaw(
            'status, COUNT(*) as total'
        )
            ->groupBy('status')
            ->pluck('total', 'status');

        $recruitmentStatuses = [
            'Submitted',
            'Under Review',
            'For Compliance',
            'Qualified',
            'Disqualified',
            'Accepted',
            'Rejected',
        ];

        $recruitmentSuccess = collect($recruitmentStatuses)
            ->map(function ($status) use ($applicationStatusCounts) {
                return [
                    'status' => $status,
                    'total' => (int) ($applicationStatusCounts[$status] ?? 0),
                ];
            });

        $totalRecruitmentAccepted = (int) (
            $applicationStatusCounts['Accepted'] ?? 0
        );

        $acceptanceRate = $totalApplications > 0
            ? round(($totalRecruitmentAccepted / $totalApplications) * 100, 2)
            : 0;


        /*
        |--------------------------------------------------------------------------
        | C. APPLICANT DOCUMENT COMPLIANCE ANALYSIS
        |--------------------------------------------------------------------------
        */

        $analysisApplications = Application::with([
            'jobPosting.requirements',
            'documents',
        ])->get();

        $complianceApplications = collect();

        foreach ($analysisApplications as $application) {
            $requirements = $application->jobPosting?->requirements ?? collect();

            $uploadedTypes = $application->documents
                ->pluck('document_type')
                ->map(fn ($type) => strtolower(trim($type)));

            $missingRequired = [];
            $pendingLater = [];

            foreach ($requirements as $requirement) {
                $requirementName = trim($requirement->name);
                $normalizedName = strtolower($requirementName);

                $isUploaded = $uploadedTypes->contains($normalizedName);

                if ($isUploaded) {
                    continue;
                }

                // Optional requirements are not counted as missing compliance.
                if (
                    !$requirement->is_required
                    || $requirement->submission_type === 'Optional'
                ) {
                    continue;
                }

                // These can be submitted after the initial application.
                if (
                    $requirement->submission_type
                    === 'Required - Allow Later Submission'
                ) {
                    $pendingLater[] = $requirementName;
                    continue;
                }

                $missingRequired[] = $requirementName;
            }

            if (count($missingRequired) > 0) {
                $complianceStatus = 'Incomplete';
            } elseif (count($pendingLater) > 0) {
                $complianceStatus = 'Pending Follow-up';
            } else {
                $complianceStatus = 'Complete';
            }

            $complianceApplications->push([
                'tracking_number' => $application->tracking_number,
                'applicant_name' => trim(
                    $application->first_name . ' ' .
                    $application->middle_name . ' ' .
                    $application->last_name
                ),
                'position' => $application->jobPosting?->title ?? 'N/A',
                'missing_required' => $missingRequired,
                'pending_later' => $pendingLater,
                'status' => $complianceStatus,
            ]);
        }

        $completeApplications = $complianceApplications
            ->where('status', 'Complete')->count();

        $incompleteApplications = $complianceApplications
            ->where('status', 'Incomplete')->count();

        $followUpApplications = $complianceApplications
            ->where('status', 'Pending Follow-up')->count();

        $missingRequirementCounts = [];

        foreach ($complianceApplications as $record) {
            foreach ($record['missing_required'] as $requirementName) {
                $missingRequirementCounts[$requirementName] =
                    ($missingRequirementCounts[$requirementName] ?? 0) + 1;
            }

            foreach ($record['pending_later'] as $requirementName) {
                $missingRequirementCounts[$requirementName] =
                    ($missingRequirementCounts[$requirementName] ?? 0) + 1;
            }
        }

        arsort($missingRequirementCounts);


        /*
        |--------------------------------------------------------------------------
        | D. RECRUITMENT TIMELINE ANALYSIS
        |--------------------------------------------------------------------------
        */

        $recruitmentTimeline = Application::selectRaw(
            "DATE_FORMAT(created_at, '%Y-%m') as month,
             COUNT(*) as total"
        )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($record) {
                return [
                    'month' => $record->month,
                    'label' => date('F Y', strtotime($record->month . '-01')),
                    'total' => (int) $record->total,
                ];
            });


        /*
        |--------------------------------------------------------------------------
        | E. INTERVIEW PERFORMANCE ANALYSIS
        |--------------------------------------------------------------------------
        */

        $interviews = Interview::with([
            'application.jobPosting.position',
        ])->get();

        $interviewStatuses = [
            'Scheduled',
            'Completed',
            'Cancelled',
            'Rescheduled',
        ];

        $interviewStatusCounts = $interviews
            ->groupBy('status');

        $interviewPerformance = collect($interviewStatuses)
            ->map(function ($status) use ($interviewStatusCounts) {
                return [
                    'status' => $status,
                    'total' => $interviewStatusCounts
                        ->get($status, collect())
                        ->count(),
                ];
            });

        $totalInterviews = $interviews->count();

        $interviewsByPosting = $interviews
            ->groupBy(function ($interview) {
                return $interview->application?->jobPosting?->title
                    ?? 'Unknown Job Posting';
            })
            ->map(function ($records, $title) {
                return [
                    'title' => $title,
                    'total' => $records->count(),
                    'completed' => $records
                        ->where('status', 'Completed')->count(),
                    'scheduled' => $records
                        ->where('status', 'Scheduled')->count(),
                    'cancelled' => $records
                        ->where('status', 'Cancelled')->count(),
                    'rescheduled' => $records
                        ->where('status', 'Rescheduled')->count(),
                ];
            })
            ->values();


        /*
        |--------------------------------------------------------------------------
        | RETURN REPORTS VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.reports.index', compact(
            // Existing application report
            'applications',
            'totalApplications',
            'disqualifiedApplications',
            'rejectedApplications',
            'acceptedApplications',

            // A. Job Position Demand
            'jobPostings',
            'totalJobPostings',
            'totalVacancies',
            'totalDemandApplicants',
            'totalDemandAccepted',
            'availableYears',

            // B. Recruitment Success
            'recruitmentSuccess',
            'totalRecruitmentAccepted',
            'acceptanceRate',

            // C. Document Compliance
            'complianceApplications',
            'completeApplications',
            'incompleteApplications',
            'followUpApplications',
            'missingRequirementCounts',

            // D. Recruitment Timeline
            'recruitmentTimeline',

            // E. Interview Performance
            'interviewPerformance',
            'totalInterviews',
            'interviewsByPosting'
        ));
    }
}
