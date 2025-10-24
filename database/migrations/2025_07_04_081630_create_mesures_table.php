<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('mesures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('packing_list_id')->constrained()->onDelete('cascade'); // Relation avec packing_lists
            $table->float('weight_pf')->nullable();
            $table->float('weight_empty')->nullable();
            $table->float('vrac')->nullable();
            $table->float('height')->nullable();
            $table->float('width')->nullable();
            $table->float('length')->default(1.20);  // Valeur fixe pour la longueur
            $table->float('vrac_volume')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mesures');
    }
};
