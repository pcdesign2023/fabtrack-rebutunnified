<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesure extends Model
{
    use HasFactory;

    // Indiquer la table associée à ce modèle (optionnel si le nom de la table est au pluriel et suit les conventions Laravel)
    protected $table = 'mesures';

    // Les champs qui peuvent être assignés en masse
    protected $fillable = [
        'packing_list_id',
        'pal_number',
        'weight_pf',
        'weight_empty',
        'vrac',
        'height',
        'width',
        'length',
        'vrac_volume',
    ];

    // Cast pal_number as string to handle varchar properly
    protected $casts = [
        'pal_number' => 'string',
    ];
   


    // Relation avec le modèle PackingList
    public function packingList()
    {
        return $this->belongsTo(PackingList::class);
    }
}
