<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmitStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'guardian',
        'class_id',
        'section_id',
        'roll_no',
        'birthday',
        'gender',
        'address',
        'phone_number',
        'email',
        'password',
        'image' // Add this
    ];

    protected $hidden = ['password'];
    // In AdmitStudent.php
    protected $casts = [
        'birthday' => 'datetime',
    ];


    public function manageClass()
    {
        return $this->belongsTo(ManageClass::class, 'class_id', 'id');
    }

    public function manageSection()
    {
        return $this->belongsTo(ManageSection::class, 'section_id', 'id');
    }

    // In AdmitStudent.php
    public function marksEntries()
    {
        return $this->hasMany(MarksEntry::class);
    }

    // AdmitStudent.php
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
