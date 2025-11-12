<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'empcode',
        'empname',
        'gender',
        'dob',
        'maritalStatus',
        'companyname',
        'department',
        'joining_date',
        'reportingto',
        'branch',
        'designation',
        'workemail',
        'salary',
        'mobile1',
        'email',
        'state',
        'address',
        'mobile2',
        'country',
        'city',
        'bank_name',
        'account_no',
        'username',
        'password',
        'status',
    ];
}
