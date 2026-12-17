
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            // Hiring announcement applied for
            $table->foreignId('job_posting_id')
                  ->constrained('job_postings')
                  ->restrictOnDelete();

            // Unique application tracking number
            $table->string('tracking_number', 30)->unique();

            // Applicant personal information
            $table->string('email');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('birthday');
            $table->string('sex', 30);
            $table->string('civil_status', 50);
            $table->string('contact_number', 30);
            $table->text('address');

            // Educational information
            $table->string('degree_course')->nullable();
            $table->year('year_graduated')->nullable();
            $table->string('eligibility')->nullable();

            // Application review status
            $table->enum('status', [
                'Submitted',
                'Under Review',
                'Qualified',
                'Disqualified',
                'For Compliance',
                'Accepted',
                'Rejected'
            ])->default('Submitted');

            $table->timestamps();

            // Helps search applications by applicant email
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
