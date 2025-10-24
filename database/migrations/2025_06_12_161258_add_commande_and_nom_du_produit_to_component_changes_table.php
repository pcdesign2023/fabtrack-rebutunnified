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
        // First ensure the products table has component_code indexed
        Schema::table('products', function (Blueprint $table) {
            // Add index to component_code if it doesn't exist
            if (!Schema::hasIndex('products', 'products_component_code_index')) {
                $table->index('component_code');
            }
        });

        Schema::create('component_changes', function (Blueprint $table) {
            $table->id();
            $table->string('of_id');  // No foreign key constraint, just a string
            $table->string('original_product_id');  // This will store component_code
            $table->string('new_product_id');       // This will store component_code
            $table->string('commande');
            $table->string('nom_du_produit');
            $table->text('comment')->nullable();
            $table->timestamps();

            // Add foreign key constraints only for products
            $table->foreign('original_product_id')->references('component_code')->on('products')->onDelete('cascade');
            $table->foreign('new_product_id')->references('component_code')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('component_changes');
    }
};
