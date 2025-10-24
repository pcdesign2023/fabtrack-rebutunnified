<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRebutLaquageTable extends Migration
{
    public function up(): void
    {
        Schema::create('rebut_laquage', function (Blueprint $table) {
            $table->id();
            $table->string('OFID'); // référence logique à laquage
            $table->date('date_declaration');
            $table->integer('quantite');
            $table->string('composant'); 
            $table->string('defaut');    
            $table->text('commentaire')->nullable();
            $table->timestamps();

            // Pas de contraintes de foreign key
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rebut_laquage');
    }
}
