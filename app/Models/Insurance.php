<?php
// app/Models/Insurance.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insurance extends Model
{
    use HasFactory;

    // Define the table name (optional if it follows the convention)
    protected $table = 'insurances';

    // Specify the fields that can be mass assigned
    protected $fillable = [
        'insurance_code',
        'insurance_name',
        'address',
        'country_name',
        'state_name',
        'city_name',
        'postal_code',
        'contact_person',
        'designation',
        'email',
        'fax_no',
        'mobile',
        'status',
    ];

    // If you're using timestamps (created_at, updated_at), this is the default behavior
    // If not, you can disable it by setting the following:
    // public $timestamps = false;
}
