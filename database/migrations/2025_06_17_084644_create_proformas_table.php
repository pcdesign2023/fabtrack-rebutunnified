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
        Schema::create('proformas', function (Blueprint $table) {
        $table->id();
        $table->string('proforma');
        $table->string('reference');
        $table->date('date');
        $table->string('time');
        $table->string('proforma_path');           // ← fichier Excel
        $table->string('instructions_path'); // ← instructions client
        $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proformas');
    }
};
