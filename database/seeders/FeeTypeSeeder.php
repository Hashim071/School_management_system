<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FeeType;

class FeeTypeSeeder extends Seeder
{
    public function run()
    {
        $feeTypes = [
            ['name' => 'Tuition Fee', 'amount' => 5000.00],
            ['name' => 'Hostel Fee', 'amount' => 8000.00],
            ['name' => 'Transport Fee', 'amount' => 3000.00],
            ['name' => 'Admission Fee', 'amount' => 2000.00],
        ];

        foreach ($feeTypes as $type) {
            FeeType::updateOrCreate(['name' => $type['name']], $type);
        }
    }
}
