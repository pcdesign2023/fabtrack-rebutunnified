<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConformityDetail extends Model
{
    use HasFactory;

    protected $table = 'conformity_details';

    /**
     * Allow mass assignment for these fields.
     */
    protected $fillable = [
        'OFID',
        'fk_OFID',
        'total_NC',
        'type_product',
        'RespDefaut',
        'Comment',
        'default',
        'AnoId',
        'Component',
        'Qty_NC',
        'status',
        'updated_by'
    ];

    /**
     * Laravel 11+ casts() method (NON-STATIC)
     */
    public function casts(): array
    {
        return [
            'DateInterv' => 'datetime:Y-m-d H:i', // If this column exists
            'Qty_NC'     => 'integer',
            'total_NC'   => 'integer',
            'status'     => 'boolean',
        ];
    }

    /**
     * Relationship: A conformity detail belongs to an anomaly.
     */
    public function anomaly()
    {
        return $this->belongsTo(Anomaly::class, 'AnoId', 'AnoID');
    }

    public function fabrication()
    {
        return $this->belongsTo(FabOrder::class, 'fk_OFID', 'ID');
    }

    public function defaultEntry()
    {
        return $this->belongsTo(DefaultEntry::class, 'default', 'id');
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
