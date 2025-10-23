<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAttendance extends Model
{
    use HasFactory;

    protected $table = 'student_attendance';

    protected $fillable = [
        'student_id',
        'schedule_id',  // ✅ updated
        'date',
        'status',
        'email',
        'phone_number',
        'roll_no',
    ];

    public function student()
    {
        return $this->belongsTo(AdmitStudent::class, 'student_id');
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id'); // ✅ updated
    }
}
