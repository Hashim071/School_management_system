<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = ['staff_id', 'admit_student_id', 'leave_type', 'total_leave'];

    // Relationship to staff (for teachers and accountants)
    public function staff()
    {
        return $this->belongsTo(Staff::class); // Correct relationship for staff (teachers, accountants)
    }

    // Relationship to admit students
    public function admitStudent()
    {
        return $this->belongsTo(AdmitStudent::class); // Correct relationship for admit students
    }
}
