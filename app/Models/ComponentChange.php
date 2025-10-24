<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComponentChange extends Model
{
    protected $fillable = [
        'of_id',
        'commande',
        'nom_du_produit',
        'original_product_id',
        'new_product_id',
        'comment',
    ];

    // Relation avec FabOrder
    public function fabOrder()
    {
        return $this->belongsTo(FabOrder::class, 'of_id', 'OFID');
    }

    // Relation avec le composant original
    public function originalProduct()
    {
        return $this->belongsTo(Product::class, 'original_product_id', 'component_code');
    }

    // Relation avec le nouveau composant
    public function newProduct()
    {
        return $this->belongsTo(Product::class, 'new_product_id', 'component_code');
    }
} 