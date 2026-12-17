
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('job_postings')) {
            return;
        }

        if (! Schema::hasColumn('job_postings', 'slug')) {
            Schema::table('job_postings', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('title');
            });
        }

        // Generate slugs for existing job postings.
        DB::table('job_postings')
            ->select('id', 'title')
            ->orderBy('id')
            ->chunkById(100, function ($jobPostings) {
                foreach ($jobPostings as $jobPosting) {
                    $baseSlug = Str::slug($jobPosting->title);

                    if (empty($baseSlug)) {
                        $baseSlug = 'job-posting';
                    }

                    $slug = $baseSlug;
                    $counter = 2;

                    while (
                        DB::table('job_postings')
                            ->where('slug', $slug)
                            ->exists()
                    ) {
                        $slug = $baseSlug.'-'.$counter;
                        $counter++;
                    }

                    DB::table('job_postings')
                        ->where('id', $jobPosting->id)
                        ->update(['slug' => $slug]);
                }
            });

        if (Schema::getConnection()
            ->getSchemaBuilder()
            ->hasTable('job_postings')) {
            try {
                Schema::table('job_postings', function (Blueprint $table) {
                    $table->unique('slug');
                });
            } catch (Throwable) {
                // The unique index may already exist on an upgraded database.
            }
        }
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
