<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('departement');
            $table->text('probleme');
            $table->text('solution')->nullable();
            $table->string('responsable'); // Nom du responsable depuis liste déroulante
            $table->string('service');
            $table->date('date_limite');
            $table->date('date_realisation')->nullable();
            $table->enum('statut', ['en_attente', 'en_cours', 'termine'])->default('en_attente');
            $table->text('commentaire')->nullable();
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index(['statut', 'date_limite']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};