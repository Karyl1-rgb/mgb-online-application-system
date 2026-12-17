
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('requirements')) {
            Schema::create('requirements', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->boolean('is_required')->default(true);
                $table->enum('submission_type', [
                    'Required',
                    'Required - Allow Later Submission',
                    'Optional',
                ])->default('Required');
                $table->enum('status', ['Active', 'Inactive'])
                    ->default('Active');
                $table->timestamps();
            });

            return;
        }

        if (! Schema::hasColumn('requirements', 'status')) {
            Schema::table('requirements', function (Blueprint $table) {
                $table->enum('status', ['Active', 'Inactive'])
                    ->default('Active');
            });
        }

        if (! Schema::hasColumn('requirements', 'submission_type')) {
            Schema::table('requirements', function (Blueprint $table) {
                $table->enum('submission_type', [
                    'Required',
                    'Required - Allow Later Submission',
                    'Optional',
                ])->default('Required');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('requirements')) {
            return;
        }

        $columns = collect(['status', 'submission_type'])
            ->filter(fn (string $column): bool => Schema::hasColumn('requirements', $column))
            ->all();

        if ($columns !== []) {
            Schema::table('requirements', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
