<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarkSheet extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_session_id', 'exam_id', 'class_id', 'section_id', 'student_id',
        'subject_name', 'total_marks', 'obtain_marks', 'grade',
    ];

    public function exam() {
        return $this->belongsTo(ExamList::class, 'exam_id');
    }

    public function student() {
        return $this->belongsTo(AdmitStudent::class, 'student_id');
    }
}
