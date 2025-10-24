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
        Schema::table('fab_orders', function (Blueprint $table) {
            $table->string('prod_name', 250)->after('Prod_ID');
            $table->string('prod_ref', 250)->after('Prod_ID');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fab_orders', function (Blueprint $table) {
            //
        });
    }
};
