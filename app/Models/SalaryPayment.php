<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'month',
        'payment_method',
        'bank_name',
        'cheque_number',
        'gross_salary',
        'net_salary',
        // Other fields
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
