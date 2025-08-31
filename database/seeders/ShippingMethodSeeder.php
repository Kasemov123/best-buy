<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Standard Shipping',
                'description' => 'Delivery within 5-7 business days',
                'price' => 5.99,
                'is_active' => true,
            ],
            [
                'name' => 'Express Shipping',
                'description' => 'Delivery within 2-3 business days',
                'price' => 12.99,
                'is_active' => true,
            ],
            [
                'name' => 'Next Day Delivery',
                'description' => 'Delivery on the next business day',
                'price' => 19.99,
                'is_active' => true,
            ],
        ];

        foreach ($methods as $method) {
            ShippingMethod::create($method);
        }
    }
}