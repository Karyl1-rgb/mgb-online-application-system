<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationMessage;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminApplicationMessageController extends Controller
{
    /**
     * Send a message to an applicant.
     */
    public function store(Request $request, $applicationId)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'message' => ['required', 'string', 'max:5000'],

            'type' => [
                'required',
                'in:General Notice,For Compliance,Office Visit,Application Update',
            ],

            'response_deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
        ]);

        $application = Application::findOrFail($applicationId);

        // Save the message first.
        $applicationMessage = $application->messages()->create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'response_deadline' => $validated['response_deadline'] ?? null,
        ]);

        app(ActivityLogger::class)->log(
            'Message Sent',
            'Applications',
            'Admin sent an applicant message: ' . $applicationMessage->title,
            $application,
            null,
            [
                'message_type' => $applicationMessage->type,
                'response_deadline' => $applicationMessage->response_deadline,
            ]
        );

        // Attempt to notify the applicant through email.
        try {
            Mail::raw(
                "Good day {$application->first_name},\n\n"
                . "{$applicationMessage->title}\n\n"
                . "{$applicationMessage->message}\n\n"
                . "Application Tracking Number: {$application->tracking_number}\n\n"
                . "This message was sent by the Recruitment Office.",
                function ($mail) use ($applicationMessage, $application) {
                    $mail->to($application->email)
                        ->subject($applicationMessage->title);
                }
            );

            $applicationMessage->update([
                'email_sent_at' => now(),
            ]);

            $notice = 'Message saved and email notification sent successfully.';
        } catch (\Throwable $e) {
            Log::error('Applicant message email failed', [
                'application_message_id' => $applicationMessage->id,
                'error' => $e->getMessage(),
            ]);

            $notice = 'Message saved, but the email notification could not be sent.';
        }

        return redirect()
            ->route('admin.applications.show', $application->id)
            ->with('success', $notice);
    }
}
