<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageSection extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'class_id', 'teacher_id'];

    public function manageClass()
    {
        return $this->belongsTo(ManageClass::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Staff::class, 'teacher_id');
    }

}
