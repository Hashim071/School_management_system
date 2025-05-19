<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherLeaveApplication extends Model
{
    use HasFactory;

    protected $table = 'teacher_leave_applications'; // Specify the table name explicitly

    protected $fillable = [
        'staff_id',
        'leave_type_id',
        'leave_from',
        'leave_to',
        'leave_reason',
        'status'
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }
}
