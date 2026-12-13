<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // The legacy users table has created_at but no updated_at.
        // Add only the missing nullable column; existing customer records are preserved.
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'updated_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Intentionally retain this compatibility column to avoid breaking
        // Google-authenticated customer records on rollback.
    }
};
