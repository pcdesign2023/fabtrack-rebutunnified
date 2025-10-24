<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddClotureToStatutOfEnum extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // For MySQL
        DB::statement("ALTER TABLE fab_orders MODIFY COLUMN Statut_of ENUM('Planifié', 'En cours', 'Réalisé', 'Suspendu', 'Cloturé') DEFAULT 'Planifié'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // For MySQL
        DB::statement("ALTER TABLE fab_orders MODIFY COLUMN Statut_of ENUM('Planifié', 'En cours', 'Réalisé', 'Suspendu') DEFAULT 'Planifié'");
    }
}
