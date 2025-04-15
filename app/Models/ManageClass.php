<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageClass extends Model
{
    use HasFactory;

    protected $table = 'manage_classes';

    protected $fillable = ['name', 'numeric_name', 'teacher_id'];

    // Relates to the teacher staff (since teacher_id is a foreign key referencing the staff table)
    public function teacher()
    {
        return $this->belongsTo(Staff::class, 'teacher_id'); // Ensuring this relationship links with 'staff'
    }

    // Relates to the students associated with the class
    public function students()
    {
        return $this->hasMany(AdmitStudent::class, 'class_id', 'id');
    }
}

