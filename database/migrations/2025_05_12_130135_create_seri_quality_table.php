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
        Schema::create('seri_quality', function (Blueprint $table) {
            $table->id();
            $table->string('ofid');
            $table->string('Component_code')->nullable();
            $table->string('Component_name')->nullable();
            $table->integer('qty_nc')->nullable();
            $table->string('default')->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seri_quality');
    }
};
