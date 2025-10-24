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
        Schema::create('weight_set_packing_list', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_packing_list');
            $table->string('Item');
            $table->integer('Qty');
            $table->float('Total_weight');
            $table->float('Unit_value');
            $table->float('Total_Value');
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('id_packing_list')->references('id')->on('packing_lists')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weight_set_packing_list');
    }
};
