
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('qualifications')) {
            Schema::create('qualifications', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->enum('category', [
                    'Education',
                    'Eligibility',
                    'Experience',
                    'Training',
                    'Other',
                ])->default('Other');
                $table->text('description')->nullable();
                $table->enum('status', [
                    'Active',
                    'Inactive',
                ])->default('Active');
                $table->timestamps();
            });

            return;
        }

        if (! Schema::hasColumn('qualifications', 'category')) {
            Schema::table('qualifications', function (Blueprint $table) {
                $table->enum('category', [
                    'Education',
                    'Eligibility',
                    'Experience',
                    'Training',
                    'Other',
                ])->default('Other');
            });
        }

        if (! Schema::hasColumn('qualifications', 'status')) {
            Schema::table('qualifications', function (Blueprint $table) {
                $table->enum('status', [
                    'Active',
                    'Inactive',
                ])->default('Active');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('qualifications')) {
            return;
        }

        $columnsToDrop = collect(['category', 'status'])
            ->filter(fn (string $column): bool => Schema::hasColumn('qualifications', $column))
            ->all();

        if ($columnsToDrop !== []) {
            Schema::table('qualifications', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }
};
