<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RebutLaquage extends Model
{
    protected $table = 'rebut_laquage';
    
    protected $fillable = [
        'OFID', // Pour lier avec Laquage
        'date_declaration',
        'quantite',
        'composant',
        'defaut',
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
        return $this->belongsTo(Laquage::class, 'OFID', 'OFID');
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