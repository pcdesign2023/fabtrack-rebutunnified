<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackingListItem extends Model
{
    protected $fillable = [
        'packing_list_id',
        'pal_no',
        'pal_kgs',
        'designation',
        'quantity',
        'boxes',
        'pieces',
        'statut_pal',
        'type_pal',
        'order',
    ];

    protected $casts = [
        'pal_kgs' => 'decimal:2',
        'quantity' => 'integer',
        'boxes' => 'integer',
        'pieces' => 'integer'
    ];

    public function packingList(): BelongsTo
    {
        return $this->belongsTo(PackingList::class);
    }
    public function receptions()
    {
        return $this->hasMany(Reception::class, 'packing_list_item_id');
    }

}
