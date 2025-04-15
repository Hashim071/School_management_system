<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'staff_type',
        'name',
        'image',
        'birthday',
        'gender',
        'address',
        'phone',
        'email',
        'salary',
        'joining_date',
        'status'
    ];

    // Add the casts property to automatically cast joining_date to Carbon instance
    protected $casts = [
        'joining_date' => 'datetime',  // This will ensure joining_date is a Carbon instance
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with Teacher (if staff type is teacher)
     */
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Relationship with Accountant (if staff type is accountant)
     */
    public function accountant()
    {
        return $this->hasOne(Accountant::class);
    }
}
