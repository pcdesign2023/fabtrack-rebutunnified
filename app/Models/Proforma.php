<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proforma extends Model
{
    use HasFactory;

    protected $fillable = [
        'proforma',
        'reference',
        'date',
        'time',
        'proforma_path',
        'instructions_path', // ← AJOUT ICI
    ];


    protected $casts = [
        'date' => 'date',
    ];
} 