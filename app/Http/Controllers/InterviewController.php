<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Interview;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class InterviewController extends Controller
{
    /**
     * Display all interview schedules.
     */
    public function index(Request $request)
    {
        $query = Interview::with([
            'application.jobPosting.position',
            'interviewer',
        ]);

        // Search applicants, tracking numbers, or interviewers.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->whereHas('application', function ($applicationQuery) use ($search) {
                    $applicationQuery->where('tracking_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                })->orWhereHas('interviewer', function ($interviewerQuery) use ($search) {
                    $interviewerQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by interview status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Retrieve all matching schedules for the calendar.
        $interviews = $query->orderBy('interview_date')
            ->orderBy('start_time')
            ->get();

        // Calendar summary cards.
        $totalInterviews = Interview::count();

        $upcomingInterviews = Interview::where('status', 'Scheduled')
            ->whereDate('interview_date', '>=', today())
            ->count();

        $completedInterviews = Interview::where('status', 'Completed')->count();

        $cancelledInterviews = Interview::where('status', 'Cancelled')->count();

        $interviewers = User::where('is_admin', true)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.interviews.index', compact(
            'interviews',
            'totalInterviews',
            'upcomingInterviews',
            'completedInterviews',
            'cancelledInterviews',
            'interviewers'
        ));
    }

    /**
     * Show the form for scheduling an interview.
     */
    public function create(Request $request)
    {
        $applications = Application::with('jobPosting.position')
            ->whereNotIn('status', ['Rejected', 'Disqualified'])
            ->latest()
            ->get();

        $interviewers = User::where('is_admin', true)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedDate = $request->query('date');

        if ($selectedDate && ! \Illuminate\Support\Carbon::hasFormat($selectedDate, 'Y-m-d')) {
            $selectedDate = null;
        }

        return view('admin.interviews.create', compact(
            'applications',
            'interviewers',
            'selectedDate'
        ));
    }

    /**
     * Store a new interview schedule.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_id' => [
                'required',
                'exists:applications,id',
            ],
            'interviewer_id' => [
                'required',
                Rule::exists('users', 'id')
                    ->where('is_admin', true)
                    ->where('is_active', true),
            ],
            'interview_type' => [
                'required',
                Rule::in(['Face-to-face', 'Online']),
            ],
            'interview_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
            'venue' => [
                'nullable',
                'required_if:interview_type,Face-to-face',
                'string',
                'max:255',
            ],
            'meeting_link' => [
                'nullable',
                'required_if:interview_type,Online',
                'url',
                'max:255',
            ],
            'instructions' => [
                'nullable',
                'string',
            ],
        ]);

        $validated['status'] = 'Scheduled';
        $validated['created_by'] = Auth::id();

        // Save the interview first.
        $interview = Interview::create($validated);

        app(ActivityLogger::class)->log(
            'Interview Scheduled',
            'Interviews',
            'Scheduled an interview for tracking number: ' .
                Application::find($interview->application_id)->tracking_number,
            $interview,
            null,
            [
                'application_id' => $interview->application_id,
                'interviewer_id' => $interview->interviewer_id,
                'interview_type' => $interview->interview_type,
                'interview_date' => $interview->interview_date,
                'start_time' => $interview->start_time,
                'end_time' => $interview->end_time,
                'status' => $interview->status,
            ]
        );

        // Load applicant and interviewer information.
        $interview->load(['application', 'interviewer']);

        $application = $interview->application;

        // Prepare the email.
        $subject = 'Interview Appointment - MGB Online Application Portal';

        $message = "
Dear {$application->first_name} {$application->last_name},

Congratulations!

You have been scheduled for an interview for your job application with the Mines and Geosciences Bureau - Regional Office No. X.

INTERVIEW DETAILS

Tracking Number: {$application->tracking_number}
Interview Type: {$interview->interview_type}
Interview Date: {$interview->interview_date->format('F d, Y')}
Start Time: " . date('h:i A', strtotime($interview->start_time)) . "
End Time: " . date('h:i A', strtotime($interview->end_time)) . "
Assigned Interviewer: {$interview->interviewer->name}
";

        if ($interview->interview_type === 'Face-to-face') {
            $message .= "
Venue: {$interview->venue}
";
        } else {
            $message .= "
Meeting Link: {$interview->meeting_link}
";
        }

        if ($interview->instructions) {
            $message .= "
ADDITIONAL INSTRUCTIONS

{$interview->instructions}
";
        }

        $message .= "

Please be guided accordingly and make sure to attend your scheduled interview.

Thank you.

MGB Online Application Portal
Mines and Geosciences Bureau - Regional Office No. X
";

        // Send the email without losing the saved interview if sending fails.
        try {
            Mail::raw($message, function ($mail) use ($application, $subject) {
                $mail->to($application->email)
                    ->subject($subject);
            });

            return redirect()
                ->route('admin.interviews.index')
                ->with('success', 'Interview scheduled successfully. Email notification sent to the applicant.');
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.interviews.index')
                ->with('warning', 'Interview schedule saved, but the email notification could not be sent. Please check your mail configuration.');
        }
    }

    /**
     * Show the form for editing an interview.
     */
    public function edit(Interview $interview)
    {
        // Only allow editing interviews that are still scheduled.
        if ($interview->status !== 'Scheduled') {
            return redirect()
                ->route('admin.interviews.index')
                ->with('warning', 'Only scheduled interviews can be edited or rescheduled.');
        }

        $interview->load(['application.jobPosting.position', 'interviewer']);

        $applications = Application::with('jobPosting.position')
            ->whereNotIn('status', ['Rejected', 'Disqualified'])
            ->latest()
            ->get();

        $interviewers = User::where('is_admin', true)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.interviews.edit', compact(
            'interview',
            'applications',
            'interviewers'
        ));
    }

    /**
     * Update or reschedule an existing interview.
     */
    public function update(Request $request, Interview $interview)
    {
        if ($interview->status !== 'Scheduled') {
            return redirect()
                ->route('admin.interviews.index')
                ->with('warning', 'Only scheduled interviews can be edited or rescheduled.');
        }

        $validated = $request->validate([
            'application_id' => [
                'required',
                'exists:applications,id',
            ],
            'interviewer_id' => [
                'required',
                Rule::exists('users', 'id')
                    ->where('is_admin', true)
                    ->where('is_active', true),
            ],
            'interview_type' => [
                'required',
                Rule::in(['Face-to-face', 'Online']),
            ],
            'interview_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
            'venue' => [
                'nullable',
                'required_if:interview_type,Face-to-face',
                'string',
                'max:255',
            ],
            'meeting_link' => [
                'nullable',
                'required_if:interview_type,Online',
                'url',
                'max:255',
            ],
            'instructions' => [
                'nullable',
                'string',
            ],
        ]);

        // Capture the previous interview details before updating.
        $oldValues = [
            'interviewer_id' => $interview->interviewer_id,
            'interview_type' => $interview->interview_type,
            'interview_date' => $interview->interview_date,
            'start_time' => $interview->start_time,
            'end_time' => $interview->end_time,
            'venue' => $interview->venue,
            'status' => $interview->status,
        ];

        // Update the existing interview record.
        $interview->update($validated);

        // Record the changes.
        app(ActivityLogger::class)->log(
            'Interview Updated',
            'Interviews',
            'Updated or rescheduled an interview.',
            $interview,
            $oldValues,
            [
                'interviewer_id' => $interview->interviewer_id,
                'interview_type' => $interview->interview_type,
                'interview_date' => $interview->interview_date,
                'start_time' => $interview->start_time,
                'end_time' => $interview->end_time,
                'venue' => $interview->venue,
                'status' => $interview->status,
            ]
        );

        $interview->load(['application', 'interviewer']);

        $application = $interview->application;

        $subject = 'Updated Interview Appointment - MGB Online Application Portal';

        $message = "
Dear {$application->first_name} {$application->last_name},

Please be informed that your interview appointment has been updated.

UPDATED INTERVIEW DETAILS

Tracking Number: {$application->tracking_number}
Interview Type: {$interview->interview_type}
Interview Date: {$interview->interview_date->format('F d, Y')}
Start Time: " . date('h:i A', strtotime($interview->start_time)) . "
End Time: " . date('h:i A', strtotime($interview->end_time)) . "
Assigned Interviewer: " . ($interview->interviewer->name ?? 'Not assigned') . "
";

        if ($interview->interview_type === 'Face-to-face') {
            $message .= "
Venue: {$interview->venue}
";
        } else {
            $message .= "
Meeting Link: {$interview->meeting_link}
";
        }

        if ($interview->instructions) {
            $message .= "
ADDITIONAL INSTRUCTIONS

{$interview->instructions}
";
        }

        $message .= "

Please take note of your updated interview schedule.

Thank you.

MGB Online Application Portal
Mines and Geosciences Bureau - Regional Office No. X
";

        try {
            Mail::raw($message, function ($mail) use ($application, $subject) {
                $mail->to($application->email)->subject($subject);
            });

            return redirect()
                ->route('admin.interviews.index')
                ->with('success', 'Interview updated successfully. Updated schedule emailed to the applicant.');
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.interviews.index')
                ->with('warning', 'Interview updated, but the email notification could not be sent.');
        }
    }

    /**
     * Cancel an interview appointment.
     */
    public function cancel(Request $request, Interview $interview)
    {
        if ($interview->status !== 'Scheduled') {
            return redirect()
                ->route('admin.interviews.index')
                ->with('warning', 'Only scheduled interviews can be cancelled.');
        }

        $validated = $request->validate([
            'cancellation_reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $oldStatus = $interview->status;

        $interview->update([
            'status' => 'Cancelled',
        ]);

        $interview->load('application');

        app(ActivityLogger::class)->log(
            'Interview Cancelled',
            'Interviews',
            'Cancelled an interview for tracking number: ' .
                $interview->application->tracking_number,
            $interview,
            ['status' => $oldStatus],
            ['status' => $interview->status]
        );

        $application = $interview->application;

        $subject = 'Interview Cancellation - MGB Online Application Portal';

        $message = "
Dear {$application->first_name} {$application->last_name},

We regret to inform you that your scheduled interview has been cancelled.

INTERVIEW DETAILS

Tracking Number: {$application->tracking_number}
Interview Date: {$interview->interview_date->format('F d, Y')}
Interview Time: " . date('h:i A', strtotime($interview->start_time)) . "
Cancellation Reason: {$validated['cancellation_reason']}

Please wait for further instructions from the Recruitment Office.

Thank you for your understanding.

MGB Online Application Portal
Mines and Geosciences Bureau - Regional Office No. X
";

        try {
            Mail::raw($message, function ($mail) use ($application, $subject) {
                $mail->to($application->email)
                    ->subject($subject);
            });

            return redirect()
                ->route('admin.interviews.index')
                ->with('success', 'Interview cancelled successfully. Email notification sent to the applicant.');
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.interviews.index')
                ->with('warning', 'Interview cancelled, but the email notification could not be sent.');
        }
    }

    /**
     * Mark an interview as completed.
     */
    public function complete(Interview $interview)
    {
        if ($interview->status !== 'Scheduled') {
            return redirect()
                ->route('admin.interviews.index')
                ->with('warning', 'Only scheduled interviews can be marked as completed.');
        }

        $oldStatus = $interview->status;

        $interview->update([
            'status' => 'Completed',
        ]);

        app(ActivityLogger::class)->log(
            'Interview Completed',
            'Interviews',
            'Marked an interview as completed.',
            $interview,
            ['status' => $oldStatus],
            ['status' => $interview->status]
        );

        return redirect()
            ->route('admin.interviews.index')
            ->with('success', 'Interview marked as completed successfully.');
    }
}
