<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit',
        'period',
        'status',
    ];
}
