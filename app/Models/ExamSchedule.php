<?php

// app/Models/ExamSchedule.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id', 'class_id', 'subject_id', 'exam_date', 'start_time', 'end_time', 'room_no'
    ];

    public function exam()
    {
        return $this->belongsTo(ExamList::class);
    }

    public function class()
    {
        return $this->belongsTo(ManageClass::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
