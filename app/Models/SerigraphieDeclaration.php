<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerigraphieDeclaration extends Model
{
     protected $table = 'serigraphie_declaration';

    protected $fillable = [
        'OFID', 'commande', 'client', 'product',
        'date_debut', 'date_fin', 'qte_fab', 'Comment','Mat_quality',
        'Mat_prod'
    ];
}
