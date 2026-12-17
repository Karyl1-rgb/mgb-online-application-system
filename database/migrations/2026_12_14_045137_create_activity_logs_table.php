
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Administrator who performed the action
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Administrator's name at the time of the activity
            $table->string('user_name')->nullable();

            // Activity information
            $table->string('action');
            $table->string('module');
            $table->text('description');

            // Record affected by the activity
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();

            // Previous and updated values
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            // Additional information
            $table->string('ip_address', 45)->nullable();

            $table->timestamps();

            $table->index(['module', 'action']);
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
