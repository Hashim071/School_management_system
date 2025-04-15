<?php

// database/seeders/FeeCollectionSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FeeCollection;

class FeeCollectionSeeder extends Seeder
{
    public function run()
    {
        FeeCollection::create([
            'class_id' => 1,
            'student_id' => 1,
            'fee_type' => ['Tuition Fee', 'Transport Fee'],
            'fee_amount' => 7500,
            'month' => '2025-03',
            'discount' => 'No',
            'status' => 'Paid',
        ]);
    }
}
