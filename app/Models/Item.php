<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    // Define the fillable fields
    protected $fillable = [
        'item_code',
        'item_name',
        'category_name',
        'subcategory_name',
        'cost_rate',
        'sell_rate',
        'unit_of_measurement',
        'reorder_level',
        'status',
    ];
}
