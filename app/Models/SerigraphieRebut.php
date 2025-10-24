<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerigraphieRebut extends Model
{
    protected $table = 'serigraphie_rebuts';
    
    protected $fillable = [
        'OFID', // Pour lier avec serigraphie_declaration
        'date_declaration',
        'quantite',
        'composant_id',
        'defaut_id',
        'commentaire',
        'status',
        'updated_by'
    ];
    
    protected $dates = [
        'date_declaration'
    ];

    protected $casts = [
        'status' => 'boolean',
        'date_declaration' => 'datetime',
    ];
    
    // Relation avec la table serigraphie_declaration pour récupérer commande, product, client
    public function declaration()
    {
        return $this->belongsTo(SerigraphieDeclaration::class, 'OFID', 'OFID');
    }
    
    // Relations avec vos vraies tables
    public function composant()
    {
        return $this->belongsTo(\App\Models\Product::class, 'composant_id', 'id');
    }
    
    public function defaut()
    {
        return $this->belongsTo(\App\Models\DefaultEntry::class, 'defaut_id', 'id');
    }

    /**
     * Scope for unlocked entries
     */
    public function scopeUnlocked($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope for locked entries
     */
    public function scopeLocked($query)
    {
        return $query->where('status', false);
    }

    /**
     * Check if entry is locked
     */
    public function isLocked()
    {
        return !$this->status;
    }

    /**
     * Check if entry is unlocked
     */
    public function isUnlocked()
    {
        return $this->status;
    }

    /**
     * Lock the entry
     */
    public function lock()
    {
        $this->update(['status' => false]);
    }

    /**
     * Unlock the entry
     */
    public function unlock()
    {
        $this->update(['status' => true]);
    }
}