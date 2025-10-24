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
        Schema::table('laquage', function (Blueprint $table) {
            $table->integer('ordre')->nullable()->after('id');
            $table->date('date_production')->nullable()->after('designation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laquage', function (Blueprint $table) {
            $table->dropColumn(['ordre', 'date_production']);
        });
    }
};