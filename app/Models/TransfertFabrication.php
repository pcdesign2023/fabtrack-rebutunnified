<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransfertFabrication extends Model
{
    protected $table = 'transfert_fabrication';
    
    protected $fillable = [
        'Num_comm',
        'client',
        'product',
        'Qty_Box',
        'unit_perbox',
        'qty_unit',
        'total_qty',
        'Num_pal',
        'mouvement',
        'statut',
        'comment',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'Qty_Box' => 'integer',
        'unit_perbox' => 'integer',
        'qty_unit' => 'integer',
        'total_qty' => 'integer',
        'Num_pal' => 'integer',
    ];
}
