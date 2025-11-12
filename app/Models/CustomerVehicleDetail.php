<?php

// app/Models/CustomerVehicleDetail.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerVehicleDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_mobile',
        'email',
        'address',
        'vehicle_no',
        'vehicle_model',
        'vehicle_make',
        'vehicle_chassis',
        'service_due_date',
        'engine_no',
        'reg_date',
        'status',
    ];
}
