<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SeriQuality extends Model
{
    use HasFactory;

    protected $table = 'seri_quality';

    protected $fillable = ['ofid', 'qty_nc', 'default', 'comment', 'Component_code', 'Component_name'];
}
