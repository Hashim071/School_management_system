<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffCard extends Model
{
    use HasFactory;

    protected $fillable = ['staff_id', 'card_number', 'issued_date', 'image'];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
