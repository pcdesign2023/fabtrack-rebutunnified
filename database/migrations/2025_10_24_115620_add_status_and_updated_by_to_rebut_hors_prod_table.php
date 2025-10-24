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
        Schema::table('rebut_hors_prod', function (Blueprint $table) {
            $table->boolean('status')->default(true)->after('demandeur');
            $table->string('updated_by')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rebut_hors_prod', function (Blueprint $table) {
            $table->dropColumn(['status', 'updated_by']);
        });
    }
};
