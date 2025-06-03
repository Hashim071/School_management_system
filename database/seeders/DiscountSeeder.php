<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Discount;
use Carbon\Carbon;

class DiscountSeeder extends Seeder
{
    public function run(): void
    {
        $discounts = [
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
        ];

        foreach ($discounts as $discount) {
            Discount::updateOrCreate(
                ['title' => $discount['title']], // unique key to avoid duplicates
                [
                    'discount_type' => $discount['discount_type'],
                    'amount' => $discount['amount'],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }
}
