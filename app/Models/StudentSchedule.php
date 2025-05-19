<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentSchedule extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'class_id', 'section_id', 'schedule_id'];

    // Relationship with student
    public function student()
    {
        return $this->belongsTo(AdmitStudent::class, 'student_id');
    }

    // Relationship with class
    public function manageClass()
    {
        return $this->belongsTo(ManageClass::class, 'class_id');
    }

    // Relationship with section
    public function manageSection()
    {
        return $this->belongsTo(ManageSection::class, 'section_id');
    }

    // Relationship with schedule
    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }



}
