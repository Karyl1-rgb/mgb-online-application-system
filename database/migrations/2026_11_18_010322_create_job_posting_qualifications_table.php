
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('job_posting_qualifications')) {
            return;
        }

        Schema::create('job_posting_qualifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')
                ->constrained('job_postings')
                ->cascadeOnDelete();

            $table->foreignId('qualification_id')
                ->constrained('qualifications')
                ->restrictOnDelete();

            $table->timestamps();
            $table->unique(['job_posting_id', 'qualification_id']);
        });
    }

    public function down(): void
    {
        Schema::table('job_posting_qualifications', function (Blueprint $table) {
            $table->dropUnique(['job_posting_id', 'qualification_id']);
            $table->dropForeign(['job_posting_id']);
            $table->dropForeign(['qualification_id']);

            $table->dropColumn(['job_posting_id', 'qualification_id']);
        });
    }
};
