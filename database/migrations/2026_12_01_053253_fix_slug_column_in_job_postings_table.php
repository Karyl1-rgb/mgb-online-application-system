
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
        // Add slug only if it does not already exist.
        if (! Schema::hasColumn('job_postings', 'slug')) {
            Schema::table('job_postings', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('title');
            });
        }

        // Generate unique slugs for existing job postings.
        $usedSlugs = [];

        DB::table('job_postings')
            ->orderBy('id')
            ->get()
            ->each(function ($jobPosting) use (&$usedSlugs) {
                $baseSlug = Str::slug($jobPosting->title);

                if (empty($baseSlug)) {
                    $baseSlug = 'job-posting';
                }

                $slug = $baseSlug;
                $counter = 2;

                while (in_array($slug, $usedSlugs, true)) {
                    $slug = $baseSlug.'-'.$counter;
                    $counter++;
                }

                $usedSlugs[] = $slug;

                DB::table('job_postings')
                    ->where('id', $jobPosting->id)
                    ->update(['slug' => $slug]);
            });

        // Unique index creation is handled by the add-slug migration.
    }

    public function down(): void
    {
        if (Schema::hasColumn('job_postings', 'slug')) {
            Schema::table('job_postings', function (Blueprint $table) {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            });
        }
    }
};
