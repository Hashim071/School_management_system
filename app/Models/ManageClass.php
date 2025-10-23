<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageClass extends Model
{
    use HasFactory;

    protected $table = 'manage_classes';

    protected $fillable = ['teacher_id', 'name', 'numeric_name',];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function students()
    {
        return $this->hasMany(AdmitStudent::class, 'class_id', 'id');
    }
}
