<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'proof_file')) {
                $table->string('proof_file')->nullable()->comment('File path to proof (receipt/bank slip)');
            }
            if (!Schema::hasColumn('payments', 'proof_description')) {
                $table->text('proof_description')->nullable()->comment('Notes about payment proof (e.g., bank slip dated X, school approved by Y)');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'proof_file')) {
                $table->dropColumn('proof_file');
            }
            if (Schema::hasColumn('payments', 'proof_description')) {
                $table->dropColumn('proof_description');
            }
        });
    }
};
