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
        Schema::create('packing_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('packing_list_id')->constrained()->onDelete('cascade');
            $table->integer('pal_no'); // NOT NULL
            $table->decimal('pal_kgs', 10, 2)->nullable(); // NULL autorisé
            $table->string('status', 255)->default('planifie'); // NOT NULL avec default
            $table->string('designation', 255); // NOT NULL
            $table->integer('quantity')->default(0); // NOT NULL avec default
            $table->integer('boxes')->default(0);    // NOT NULL avec default
            $table->integer('pieces')->default(0);   // NOT NULL avec default
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packing_list_items');
    }
};
