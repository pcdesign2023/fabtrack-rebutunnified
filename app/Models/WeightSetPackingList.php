<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeightSetPackingList extends Model
{
    protected $table = 'weight_set_packing_list';
    
    protected $fillable = [
        'id_packing_list',
        'Item',
        'Qty',
        'Total_weight',
        'Unit_value',
        'Total_Value'
    ];

    protected $casts = [
        'Qty' => 'integer',
        'Total_weight' => 'float',
        'Unit_value' => 'float',
        'Total_Value' => 'float'
    ];

    /**
     * Get the packing list that owns the weight set.
     */
    public function packingList(): BelongsTo
    {
        return $this->belongsTo(PackingList::class, 'id_packing_list');
    }

    /**
     * Get item data with weight and price
     */
    public static function getItemData(): array
    {
        return [
            'BODY SPRAY 200ML' => ['weight' => 170, 'price' => 0.54],
            'ROLL ON 50 ML' => ['weight' => 155, 'price' => 0.30],
            'AFTER SHAVE 100ML (Glass/Cuba)' => ['weight' => 240, 'price' => 0.52],
            'AFTER SHAVE 130ML' => ['weight' => 138, 'price' => 0.27],
            'SHOWER GEL 200ML' => ['weight' => 230, 'price' => 0.40],
            'SHOWER GEL 130ML' => ['weight' => 136, 'price' => 0.28],
            'BODY LOTION 200ML' => ['weight' => 230, 'price' => 0.45],
            'BODY LOTION 130ML' => ['weight' => 132, 'price' => 0.36],
            'BODY SPRAY 150ML' => ['weight' => 140, 'price' => 0.40]
        ];
    }
}
