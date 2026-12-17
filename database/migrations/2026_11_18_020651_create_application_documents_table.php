<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();

            // Connect the uploaded document to an application
            $table->foreignId('application_id')
                  ->constrained('applications')
                  ->cascadeOnDelete();

            // Document category/name
            $table->string('document_type');

            // Original uploaded filename
            $table->string('original_filename');

            // Actual file storage path
            $table->string('file_path');

            // Optional description or remarks
            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index('document_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_documents');
    }
};
