<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['teacher_id', 'class_id', 'subject_id', 'timings', 'day', 'start_time', 'end_time'];


    public function staff()
    {
        return $this->belongsTo(Staff::class);  // Correct relationship to the staff table
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id')->with('staff'); // Load staff relationship
    }


    public function manageClass()
    {
        return $this->belongsTo(ManageClass::class, 'class_id');
    }

    public function manageSection()
    {
        return $this->belongsTo(ManageSection::class, 'section_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
