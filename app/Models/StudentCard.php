<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'class_id',
        'section_id',
        'card_number',
        'issued_date'
    ];

    public function student()
    {
        return $this->belongsTo(AdmitStudent::class, 'student_id');
    }

    public function manageClass()
    {
        return $this->belongsTo(ManageClass::class, 'class_id');
    }

    public function manageSection()
    {
        return $this->belongsTo(ManageSection::class, 'section_id');
    }
}

