<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('conformity_details', function (Blueprint $table) {
            $table->integer('total_NC')->default(0)->after('Qty_NC');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conformity_details', function (Blueprint $table) {
            $table->dropColumn('total_NC');
        });
    }
};
