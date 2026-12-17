
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('job_posting_qualifications')) {
            return;
        }

        Schema::table('job_posting_qualifications', function (Blueprint $table) {
            if (! Schema::hasColumn('job_posting_qualifications', 'job_posting_id')) {
                $table->foreignId('job_posting_id')
                    ->constrained('job_postings')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('job_posting_qualifications', 'qualification_id')) {
                $table->foreignId('qualification_id')
                    ->constrained('qualifications')
                    ->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('job_posting_qualifications')) {
            return;
        }

        Schema::table('job_posting_qualifications', function (Blueprint $table) {
            $table->dropUnique(['job_posting_id', 'qualification_id']);
            $table->dropForeign(['job_posting_id']);
            $table->dropForeign(['qualification_id']);

            $table->dropColumn(['job_posting_id', 'qualification_id']);
        });
    }
};
