<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            try {
                $table->dropForeign(['teacher_id']);
            } catch (\Throwable $e) {
                // Foreign key may already be removed in some environments.
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('orders') || !Schema::hasTable('teachers')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            try {
                $table->foreign('teacher_id')->references('id')->on('teachers')->cascadeOnDelete();
            } catch (\Throwable $e) {
                // Ignore when constraint already exists or cannot be recreated.
            }
        });
    }
};
