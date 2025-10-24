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
        Schema::create('production_sheets', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            //$table->string('reference');
            $table->text('commentaire')->nullable();
            $table->string('pal_no');
            $table->string('designation');
            $table->integer('nbre_caisses');
            $table->integer('pc');
            $table->string('client');
            $table->string('chef');
            $table->boolean('avec_lilial')->default(false);
            $table->boolean('sans_lilial')->default(false);
            $table->enum('status', ['Livrer', 'Valider', 'Refuser'])->default('Valider');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_sheets');
    }
};
