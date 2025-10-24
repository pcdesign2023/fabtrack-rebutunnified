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
        Schema::create('laquage', function (Blueprint $table) {
            $table->id();
            $table->string('client');
            $table->string('commande');
            $table->string('OFID');
            $table->string('designation');
            $table->integer('quantite_planifie');
            $table->enum('status', ['Planifié', 'En cours', 'Réalisé'])->default('Planifié');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laquage');
    }
};