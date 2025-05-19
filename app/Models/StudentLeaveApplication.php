<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentLeaveApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'section_id',
        'leave_type_id',
        'applicant_id',
        'leave_from',
        'leave_to',
        'leave_reason',
        'status',
    ];

    public function class()
    {
        return $this->belongsTo(ManageClass::class, 'class_id', 'id');
    }

    public function section()
    {
        return $this->belongsTo(ManageSection::class, 'section_id', 'id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id', 'id');
    }

    public function applicant()
    {
        return $this->belongsTo(AdmitStudent::class, 'applicant_id', 'id');
    }
}
