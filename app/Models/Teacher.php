<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'subject_specialization',
        'experience_years'
    ];

    /**
     * Relationship with Staff
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    // In Teacher model
    public function manageSections()
    {
        return $this->hasMany(ManageSection::class, 'teacher_id');
    }


}
