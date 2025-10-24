<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimeFieldsToDeclarationsLaquageTable extends Migration
{
    public function up()
    {
        Schema::table('declarations_laquage', function (Blueprint $table) {
            $table->date('day')->nullable();
            $table->time('heure_debut')->nullable()->after('day');
            $table->time('heure_fin')->nullable()->after('heure_debut');
        });
    }

    public function down()
    {
        Schema::table('declarations_laquage', function (Blueprint $table) {
            $table->dropColumn(['day', 'heure_debut', 'heure_fin']);
        });
    }
}