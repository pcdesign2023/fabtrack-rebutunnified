<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeclarationLaquage extends Model
{
    protected $table = 'declarations_laquage';
    
    protected $fillable = [
        'laquage_id',
        'quantite_fabriquee',
        'day',
        'heure_debut',
        'heure_fin',
        'commentaire'
    ];

    protected $casts = [
        'laquage_id' => 'integer',
        'quantite_fabriquee' => 'integer',
        'day' => 'date',
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i'
    ];

    public $timestamps = true;

    /**
     * Relation avec Laquage (sans foreign key)
     */
    public function laquage()
    {
        return $this->belongsTo(Laquage::class, 'laquage_id');
    }

    /**
     * Calculer la durée de travail en heures
     */
    public function getDureeAttribute()
    {
        if ($this->heure_debut && $this->heure_fin) {
            $debut = \Carbon\Carbon::parse($this->heure_debut);
            $fin = \Carbon\Carbon::parse($this->heure_fin);
            
            return $fin->diffInHours($debut);
        }
        
        return null;
    }

    /**
     * Calculer la durée formatée
     */
    public function getDureeFormatteeAttribute()
    {
        if ($this->heure_debut && $this->heure_fin) {
            $debut = \Carbon\Carbon::parse($this->heure_debut);
            $fin = \Carbon\Carbon::parse($this->heure_fin);
            
            $diffInMinutes = $fin->diffInMinutes($debut);
            $heures = intval($diffInMinutes / 60);
            $minutes = $diffInMinutes % 60;
            
            return sprintf('%dh%02d', $heures, $minutes);
        }
        
        return '-';
    }
}