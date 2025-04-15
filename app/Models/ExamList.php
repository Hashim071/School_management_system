<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamList extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'exam_date', 'academic_session_id']; // Add academic_session_id to fillable

    // Define the relationship with the AcademicSession model
    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class, 'academic_session_id');
    }


}

