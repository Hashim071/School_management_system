<?php

// app/Models/StudentAdmitCard.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAdmitCard extends Model
{
    use HasFactory;

    protected $fillable = ['class_id', 'section_id', 'student_id', 'exam_id'];

    public function class()
    {
        return $this->belongsTo(ManageClass::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(ManageSection::class, 'section_id');
    }
    public function student()
    {
        return $this->belongsTo(AdmitStudent::class, 'student_id');
    }

    public function exam()
    {
        return $this->belongsTo(ExamList::class, 'exam_id');
    }


}



