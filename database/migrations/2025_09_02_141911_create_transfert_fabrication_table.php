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
        Schema::create('transfert_fabrication', function (Blueprint $table) {
            $table->id();
            $table->string('Num_comm');
            $table->string('client');
            $table->string('product');
            $table->integer('Qty_Box');
            $table->integer('unit_perbox')->nullable();
            $table->integer('qty_unit');
            $table->integer('total_qty')->nullable();
            $table->integer('Num_pal');
            $table->string('mouvement');
            $table->string('statut');
            $table->timestamps();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfert_fabrication');
    }
};
