<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('serigraphie_rebuts', function (Blueprint $table) {
            $table->id();
            $table->string('OFID'); // Clé pour lier avec serigraphie_declaration
            $table->date('date_declaration');
            $table->integer('quantite');
            $table->unsignedBigInteger('composant_id')->nullable();
            $table->unsignedBigInteger('defaut_id')->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index('OFID');
            $table->index('date_declaration');
        });
    }

    public function down()
    {
        Schema::dropIfExists('serigraphie_rebuts');
    }
};