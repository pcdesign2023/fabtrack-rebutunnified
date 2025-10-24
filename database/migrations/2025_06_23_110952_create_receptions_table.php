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
    Schema::create('receptions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('packing_list_item_id');
        $table->integer('pal_no');
        $table->dateTime('datetime');
        $table->json('persons'); // JSON avec jusqu'à 3 noms
        $table->integer('boxes_received');
        $table->integer('pieces_received');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receptions');
    }
};
