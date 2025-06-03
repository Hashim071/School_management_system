<?php

// app/Models/FeeCollection.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeCollection extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'student_id',
        'fee_type',
        'fee_amount',
        'month',
        'discount',
        'status',
        'discount_id',
    ];

    protected $casts = [
        'fee_type' => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(AdmitStudent::class);
    }

    public function class()
    {
        return $this->belongsTo(Manageclass::class);
    }
}
