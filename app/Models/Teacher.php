<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    // The table associated with the model.
    protected $table = 'teachers';

    // The attributes that are mass assignable.
    protected $fillable = [
        'user_id',
        'staff_id',
        'subject_specialization',
        'experience_years',
    ];

    // The attributes that should be cast to native types.
    protected $casts = [
        'experience_years' => 'integer',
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

    // In Teacher.php model
    public function classes()
    {
        return $this->hasMany(ManageClass::class, 'teacher_id');
    }

    // In Teacher model
    public function manageSections()
    {
        return $this->hasMany(ManageSection::class, 'teacher_id');
    }
    // In Teacher model
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}

