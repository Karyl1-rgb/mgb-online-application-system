<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('roles', 'name')) {
            return;
        }

        Schema::table('roles', function (Blueprint $table) {
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_protected')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropUnique(['name']);
            $table->dropColumn([
                'name',
                'description',
                'is_protected',
            ]);
        });
    }
};
