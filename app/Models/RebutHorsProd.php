<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RebutHorsProd extends Model
{
    protected $table = 'rebut_hors_prod';

    protected $fillable = [
        'Produit',
        'composant',
        'qty',
        'defaut',
        'comment',
        'created_by',
        'demandeur',
        'status',
        'updated_by'
    ];

    protected $casts = [
        'qty' => 'integer',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the formatted quantity
     */
    public function getFormattedQtyAttribute()
    {
        return number_format($this->qty);
    }

    /**
     * Scope for filtering by product
     */
    public function scopeByProduct($query, $product)
    {
        return $query->where('Produit', 'like', "%{$product}%");
    }

    /**
     * Scope for filtering by component
     */
    public function scopeByComponent($query, $component)
    {
        return $query->where('composant', 'like', "%{$component}%");
    }

    /**
     * Scope for filtering by defect
     */
    public function scopeByDefaut($query, $defaut)
    {
        return $query->where('defaut', 'like', "%{$defaut}%");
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
