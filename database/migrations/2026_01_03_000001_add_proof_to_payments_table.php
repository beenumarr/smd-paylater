<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'proof_file')) {
                $table->string('proof_file')->nullable()->after('metadata');
            }
            if (!Schema::hasColumn('payments', 'proof_description')) {
                $table->text('proof_description')->nullable()->after('proof_file');
            }
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'proof_description')) {
                $table->dropColumn('proof_description');
            }
            if (Schema::hasColumn('payments', 'proof_file')) {
                $table->dropColumn('proof_file');
            }
        });
    }
};
