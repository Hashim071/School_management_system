<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Discount;

class DiscountSeeder extends Seeder
{
    public function run(): void {
        Discount::insert([
            [
                'title' => 'Siblings Discount',
                'discount_type' => 'Flat',
                'amount' => 100.00,
            ],
            [
                'title' => 'Talented Discount',
                'discount_type' => 'Percentage',
                'amount' => 25.00,
            ],
            [
                'title' => 'Financial Aid',
                'discount_type' => 'Flat',
                'amount' => 200.00,
            ],
        ]);
    }
}
