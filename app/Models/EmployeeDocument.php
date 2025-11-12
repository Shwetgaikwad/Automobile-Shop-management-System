<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_name',
        'passport_no',
        'place_of_issue',
        'passport_expiry_date',
        'nationality',
        'passport_issue_date',
        'passport_file',
        'emirates_card_id',
        'emirates_card_no',
        'emirates_card_expiry_date',
        'emirates_card_file',
        'labour_card_expiry_date',
        'labour_card_no',
        'labour_card_file',
        'health_card_expiry_date',
        'health_card_no',
        'health_card_file',
    ];
}
