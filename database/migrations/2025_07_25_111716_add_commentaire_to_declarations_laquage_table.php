<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommentaireToDeclarationsLaquageTable extends Migration
{
    public function up()
    {
        Schema::table('declarations_laquage', function (Blueprint $table) {
            $table->text('commentaire')->nullable();
        });
    }

    public function down()
    {
        Schema::table('declarations_laquage', function (Blueprint $table) {
            $table->dropColumn('commentaire');
        });
    }
}
