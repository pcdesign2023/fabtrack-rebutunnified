<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionSheet extends Model
{
    use HasFactory;

    
    protected $table = 'production_sheets';
    public $timestamps = true; 

  
    protected $fillable = [
        'date',
        //'reference',
        'commentaire',
        'pal_no',
        'designation',
        'nbre_caisses',
        'pc',
        'client',
        'chef',
        'avec_lilial',
        'sans_lilial',
        'status',
    ];



}
