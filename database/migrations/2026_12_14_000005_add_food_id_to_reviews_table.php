<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('reviews') && !Schema::hasColumn('reviews', 'food_id')) {
            Schema::table('reviews', function (Blueprint $table) {
                // Nullable keeps every existing general/order review valid.
                $table->integer('food_id')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        // Intentionally retain this additive column to protect existing reviews.
    }
};
