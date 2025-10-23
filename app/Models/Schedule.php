<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'teacher_id',
        'class_id',
        'subject_id',
        'timings',
        'day',
        'start_time',
        'end_time'
    ];

    // public function class()
    // {
    //     return $this->belongsTo(ManageClass::class, 'class_id');
    // }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id')->with('staff');
    }
    // ✅ Class relation
    public function manageClass()
    {
        return $this->belongsTo(ManageClass::class, 'class_id');
    }
    // ✅ Subject relation
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    // public function manageSection()
    // {
    //     return $this->belongsTo(ManageSection::class, 'section_id');
    // }
}
