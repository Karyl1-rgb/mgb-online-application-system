<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('job_postings')) {
            return;
        }

        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('position_id')
                ->constrained('positions')
                ->restrictOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('place_of_assignment');
            $table->string('employment_type');
            $table->unsignedInteger('number_of_vacancies');
            $table->date('application_deadline');
            $table->enum('status', ['Draft', 'Published', 'Closed'])
                ->default('Draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
