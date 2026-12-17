
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('application_messages')) {
            return;
        }

        Schema::create('application_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')
                ->constrained('applications')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('message');
            $table->string('type')
                ->default('General Notice');
            $table->date('response_deadline')
                ->nullable();
            $table->timestamp('read_at')
                ->nullable();
            $table->timestamp('email_sent_at')
                ->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_messages');
    }
};
