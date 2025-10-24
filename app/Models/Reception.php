<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reception extends Model
{
    protected $fillable = [
        'packing_list_item_id',
        'pal_no',
        'datetime',
        'persons',
        'boxes_received',
        'pieces_received',
    ];

    protected $casts = [
        'persons' => 'array',
        'datetime' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(PackingListItem::class, 'packing_list_item_id');
    }
        public function packingListItem()
{
    return $this->belongsTo(PackingListItem::class, 'packing_list_item_id');
}
   
}
