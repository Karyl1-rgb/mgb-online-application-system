
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();

            // Applicant's application
            $table->foreignId('application_id')
                ->constrained()
                ->cascadeOnDelete();

            // Admin assigned to conduct the interview
            $table->foreignId('interviewer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Admin who created the interview schedule
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Interview details
            $table->string('interview_type'); // Face-to-face or Online
            $table->date('interview_date');
            $table->time('start_time');
            $table->time('end_time');

            // Location or online meeting information
            $table->string('venue')->nullable();
            $table->string('meeting_link')->nullable();

            // Additional instructions
            $table->text('instructions')->nullable();

            // Scheduled, Completed, Cancelled, or Rescheduled
            $table->string('status')->default('Scheduled');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
