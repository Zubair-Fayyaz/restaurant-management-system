<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('riders')) {
            Schema::create('riders', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('email')->unique();
                $table->string('password');
                $table->boolean('active')->default(true);
                $table->timestamps();
            });
        }
        if (Schema::hasTable('foods') && !Schema::hasColumn('foods', 'is_available')) {
            Schema::table('foods', function (Blueprint $table) { $table->boolean('is_available')->default(true); });
        }
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'rider_id')) $table->unsignedBigInteger('rider_id')->nullable()->index();
            if (!Schema::hasColumn('orders', 'assigned_at')) $table->timestamp('assigned_at')->nullable();
            if (!Schema::hasColumn('orders', 'picked_up_at')) $table->timestamp('picked_up_at')->nullable();
            if (!Schema::hasColumn('orders', 'delivered_at')) $table->timestamp('delivered_at')->nullable();
        });
        Schema::table('payment_verifications', function (Blueprint $table) {
            if (Schema::hasColumn('payment_verifications', 'waiter_id')) $table->unsignedBigInteger('waiter_id')->nullable()->change();
            if (!Schema::hasColumn('payment_verifications', 'rider_id')) $table->unsignedBigInteger('rider_id')->nullable()->after('waiter_id');
            if (!Schema::hasColumn('payment_verifications', 'collector_role')) $table->string('collector_role', 20)->default('waiter')->after('rider_id');
        });
    }

    public function down(): void
    {
        // Keep operational records and added columns on rollback to prevent data loss.
    }
};
