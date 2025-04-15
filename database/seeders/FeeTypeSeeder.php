<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FeeType;

class FeeTypeSeeder extends Seeder
{
    public function run()
    {
        $feeTypes = [
            ['name' => 'Tuition Fee', 'amount' => 5000],
            ['name' => 'Hostel Fee', 'amount' => 8000],
            ['name' => 'Transport Fee', 'amount' => 2000],
            ['name' => 'Admission Fee', 'amount' => 10000],
        ];

        foreach ($feeTypes as $type) {
            FeeType::updateOrCreate(
                ['name' => $type['name']],
                ['amount' => $type['amount']]
            );
        }
    }
}
