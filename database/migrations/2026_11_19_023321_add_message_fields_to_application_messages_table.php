<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('application_messages')) {
            return;
        }

        Schema::table('application_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('application_messages', 'application_id')) {
                $table->foreignId('application_id')
                    ->constrained('applications')
                    ->cascadeOnDelete();
            }
            if (! Schema::hasColumn('application_messages', 'title')) {
                $table->string('title');
            }
            if (! Schema::hasColumn('application_messages', 'message')) {
                $table->text('message');
            }
            if (! Schema::hasColumn('application_messages', 'type')) {
                $table->string('type')->default('General Notice');
            }
            if (! Schema::hasColumn('application_messages', 'response_deadline')) {
                $table->date('response_deadline')->nullable();
            }
            if (! Schema::hasColumn('application_messages', 'read_at')) {
                $table->timestamp('read_at')->nullable();
            }
            if (! Schema::hasColumn('application_messages', 'email_sent_at')) {
                $table->timestamp('email_sent_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('application_messages', function (Blueprint $table) {
            $table->dropForeign(['application_id']);

            $table->dropColumn([
                'application_id',
                'title',
                'message',
                'type',
                'response_deadline',
                'read_at',
                'email_sent_at',
            ]);
        });
    }
};
