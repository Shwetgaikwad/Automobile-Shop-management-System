<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_code', 'company_name', 'first_name', 'last_name', 'display_as', 'address1', 'country',
        'state', 'town_city', 'postal_code', 'sale_vat_no', 'credit_limit', 'credit_period', 'mobile1',
        'fax_no', 'email', 'mobile2', 'landline', 'website', 'payment_mode', 'account_number', 'status',
        'bank_name', 'notes'
    ];
}

