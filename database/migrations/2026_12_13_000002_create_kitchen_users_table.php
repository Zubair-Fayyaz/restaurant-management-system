<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('kitchen_users')) {
            Schema::create('kitchen_users', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('email')->unique();
                $table->string('password');
                $table->boolean('active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Intentionally do not drop kitchen_users automatically: preserve staff accounts.
    }
};
