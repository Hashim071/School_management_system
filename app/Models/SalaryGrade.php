<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryGrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'basic_salary',
        'house_rent',
        'transport_allowance',
        'medical_allowance',
        'overtime_hourly_rate',
        'overtime_total_hours',
        'total_allowance',
        'total_deduction',
        'gross_salary',
        'net_salary',
    ];

    // Define the relationship with the Staff model
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
