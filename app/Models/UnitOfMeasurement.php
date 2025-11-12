<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitOfMeasurement extends Model
{
    use HasFactory;

    // Define which fields are mass-assignable
    protected $fillable = [
        'unit_type',
        'status',
    ];
}
