
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('job_posting_requirements')) {
            return;
        }

        Schema::create('job_posting_requirements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_posting_id')
                ->constrained('job_postings')
                ->cascadeOnDelete();

            $table->foreignId('requirement_id')
                ->constrained('requirements')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['job_posting_id', 'requirement_id'],
                'jpr_posting_requirement_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_posting_requirements');
    }
};
