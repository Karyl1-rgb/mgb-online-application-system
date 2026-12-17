
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // The base pivot migration already creates this unique constraint.

    }

    public function down(): void
    {
        // No-op: this migration's constraint is owned by the base pivot migration.

    }
};
