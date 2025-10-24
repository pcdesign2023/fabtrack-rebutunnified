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
            $table->boolean('status')->default(true)->after('Qty_NC');
            $table->string('updated_by')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conformity_details', function (Blueprint $table) {
            $table->dropColumn(['status', 'updated_by']);
        });
    }
};