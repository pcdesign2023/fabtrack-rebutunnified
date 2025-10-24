<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PackingList extends Model
{
    protected $fillable = [
        'container',
        'client',
        'proforma',
        'date',
        'status',
        'notes',
        'navalock',
        'volume'
    ];


    protected $casts = [
        'date' => 'date'
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PackingListItem::class);
    }
    
    public function weightSets(): HasMany
    {
        return $this->hasMany(WeightSetPackingList::class, 'id_packing_list');
    }
public function updateStatus()
{
    // ✅ Étape 1 : Ne garder que les items avec des boxes > 0
    $validItems = $this->items->filter(function ($item) {
        return ($item->boxes ?? 0) > 0;
    });

    if ($validItems->isEmpty()) {
        return;
    }

    // ✅ Étape 2 : Calculer le statut de chaque item
    foreach ($validItems as $item) {
        $piecesParBox = $item->pieces ?? 1;
        $totalRecu = $item->receptions->sum(function ($r) use ($piecesParBox) {
            return ($r->boxes_received ?? 0) * $piecesParBox + ($r->pieces_received ?? 0);
        });

        $reste = max(($item->quantity ?? 0) - $totalRecu, 0);

        if ($item->receptions->every(fn($r) => ($r->boxes_received ?? 0) === 0 && ($r->pieces_received ?? 0) === 0)) {
            $item->calculated_status = 'Planifié';
        } elseif ($reste === 0) {
            $item->calculated_status = 'Réalisé';
        } else {
            $item->calculated_status = 'En cours';
        }
    }

    // ✅ Étape 3 : Vérifier les statuts calculés
    $statuses = $validItems->pluck('calculated_status')->filter();

    if ($statuses->every(fn($s) => $s === 'Planifié')) {
        $globalStatus = 'Planifié';
    } elseif ($statuses->every(fn($s) => $s === 'Réalisé')) {
        $globalStatus = 'Réalisé';
    } else {
        $globalStatus = 'En cours';
    }

    // ✅ Étape 4 : Mettre à jour si nécessaire
    if ($this->status !== $globalStatus) {
        $this->update(['status' => $globalStatus]);
    }
}

public function mesures()
{
    return $this->hasMany(Mesure::class, 'packing_list_id');
}

public function clientModel()
{
    return $this->belongsTo(Client::class, 'client', 'designation');
}




    

}
