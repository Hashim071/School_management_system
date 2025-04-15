<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'class_id',
        'exam_id',
        'subject_id',
        'obtained_marks',
        'total_marks',
        'percentage',
        'grade', // Add grade here
    ];

    public function student()
    {
        return $this->belongsTo(AdmitStudent::class);
    }

    public function exam()
    {
        return $this->belongsTo(ExamList::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
