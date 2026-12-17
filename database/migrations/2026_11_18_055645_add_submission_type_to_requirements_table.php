
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('requirements')) {
            return;
        }

        if (Schema::hasColumn('requirements', 'submission_type')) {
            return;
        }

        Schema::table('requirements', function (Blueprint $table) {
            $table->enum('submission_type', [
                'Required',
                'Required - Allow Later Submission',
                'Optional',
            ])->default('Required')->after('is_required');
        });

        // Preserve the existing Required / Optional settings.
        DB::table('requirements')
            ->where('is_required', 1)
            ->update(['submission_type' => 'Required']);

        DB::table('requirements')
            ->where('is_required', 0)
            ->update(['submission_type' => 'Optional']);
    }

    public function down(): void
    {
        Schema::table('requirements', function (Blueprint $table) {
            $table->dropColumn('submission_type');
        });
    }
};
