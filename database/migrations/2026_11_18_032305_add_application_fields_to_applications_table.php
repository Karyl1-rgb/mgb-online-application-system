<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('applications')) {
            return;
        }

        if (
            Schema::hasColumn('applications', 'job_posting_id')
            && Schema::hasColumn('applications', 'tracking_number')
        ) {
            return;
        }

        Schema::table('applications', function (Blueprint $table) {
            $table->foreignId('job_posting_id')
                ->after('id')
                ->constrained('job_postings')
                ->restrictOnDelete();

            $table->string('tracking_number', 30)
                ->unique()
                ->after('job_posting_id');

            $table->string('email')->after('tracking_number');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('birthday');
            $table->string('sex', 30);
            $table->string('civil_status', 50);
            $table->string('contact_number', 30);
            $table->text('address');
            $table->string('degree_course')->nullable();
            $table->year('year_graduated')->nullable();
            $table->string('eligibility')->nullable();

            $table->enum('status', [
                'Submitted',
                'Under Review',
                'Qualified',
                'Disqualified',
                'For Compliance',
                'Accepted',
                'Rejected',
            ])->default('Submitted');

            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['job_posting_id']);
            $table->dropUnique(['tracking_number']);
            $table->dropIndex(['email']);

            $table->dropColumn([
                'job_posting_id',
                'tracking_number',
                'email',
                'first_name',
                'middle_name',
                'last_name',
                'birthday',
                'sex',
                'civil_status',
                'contact_number',
                'address',
                'degree_course',
                'year_graduated',
                'eligibility',
                'status',
            ]);
        });
    }
};
