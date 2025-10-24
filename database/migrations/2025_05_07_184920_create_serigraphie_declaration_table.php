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
        Schema::create('serigraphie_declaration', function (Blueprint $table) {
            $table->id();
            $table->string('OFID')->nullable();
            $table->string('Commande')->nullable();
            $table->string('product')->nullable();
            $table->string('client')->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->integer('qte_fab')->default(0);
            $table->text('Comment')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serigraphie_declaration');
    }
};
