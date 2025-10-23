<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $casts = [
        'assignment_date' => 'date',
        'submission_date' => 'date',
    ];

    protected $fillable = [
        'title',
        'schedule_id',
        'section_id',
        'assignment_date',
        'submission_date',
        'file',
        'status',   // ✅ Add this

    ];

    /**
     * Assignment belongs to a Schedule
     */
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Assignment belongs to a Section
     */
    public function section()
    {
        return $this->belongsTo(ManageSection::class, 'section_id');
    }

    /**
     * Access Class from Schedule (through)
     */
    public function manageClass()
    {
        return $this->hasOneThrough(
            ManageClass::class,
            Schedule::class,
            'id',          // Foreign key on schedules
            'id',          // Foreign key on manage_classes
            'schedule_id', // Local key on assignments
            'class_id'     // Local key on schedules
        );
    }


    /**
     * Access Subject from Schedule (through)
     */
    public function subject()
    {
        return $this->hasOneThrough(
            Subject::class,
            Schedule::class,
            'id',          // Foreign key on schedules table
            'id',          // Foreign key on subjects table
            'schedule_id', // Local key on assignments table
            'subject_id'   // Local key on schedules table
        );
    }
}
