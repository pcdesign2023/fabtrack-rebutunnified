<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('component_changes')) {
            Schema::create('component_changes', function (Blueprint $table) {
                $table->id();
                $table->string('of_id');
                $table->unsignedBigInteger('original_product_id');
                $table->unsignedBigInteger('new_product_id');
                $table->text('comment')->nullable();
                $table->timestamps();
            });

            // Ajouter les clés étrangères seulement si la table vient d'être créée
            Schema::table('component_changes', function (Blueprint $table) {
                $table->foreign('of_id')->references('OFID')->on('fab_orders')->onDelete('cascade');
                $table->foreign('original_product_id')->references('id')->on('products')->onDelete('cascade');
                $table->foreign('new_product_id')->references('id')->on('products')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('component_changes');
    }
}; 