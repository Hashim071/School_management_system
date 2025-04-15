<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherAttendance extends Model
{
    use HasFactory;

    // Set the correct table name
    protected $table = 'teacher_attendance'; // Make sure this matches your migration table name

    protected $fillable = [
        'staff_id',
        'date',
        'status',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
