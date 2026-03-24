<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed 10 sample products.
     */
    public function run(): void
    {
        $products = [
            [
                'sku' => 'SMD-BAG-001',
                'name' => 'School Backpack',
                'stock' => 40,
                'low_stock_threshold' => 8,
                'price' => 18500.00,
                'notes' => 'Durable backpack for secondary school students.',
            ],
            [
                'sku' => 'SMD-BOOK-001',
                'name' => '200 Leaves Exercise Book',
                'stock' => 120,
                'low_stock_threshold' => 20,
                'price' => 1200.00,
                'notes' => 'Single exercise book unit.',
            ],
            [
                'sku' => 'SMD-MATH-001',
                'name' => 'Mathematical Set',
                'stock' => 55,
                'low_stock_threshold' => 10,
                'price' => 2500.00,
                'notes' => 'Complete geometry set for classroom use.',
            ],
            [
                'sku' => 'SMD-UNIFORM-001',
                'name' => 'School Uniform Pack',
                'stock' => 30,
                'low_stock_threshold' => 6,
                'price' => 22000.00,
                'notes' => 'Pack includes shirt and trousers or skirt.',
            ],
            [
                'sku' => 'SMD-SHOE-001',
                'name' => 'Black School Shoes',
                'stock' => 35,
                'low_stock_threshold' => 7,
                'price' => 16500.00,
                'notes' => 'Standard black school shoes.',
            ],
            [
                'sku' => 'SMD-SOCK-001',
                'name' => 'White School Socks',
                'stock' => 80,
                'low_stock_threshold' => 15,
                'price' => 2500.00,
                'notes' => 'Pair of white socks for school wear.',
            ],
            [
                'sku' => 'SMD-LUNCH-001',
                'name' => 'Lunch Box',
                'stock' => 28,
                'low_stock_threshold' => 5,
                'price' => 6500.00,
                'notes' => 'Reusable lunch box for students.',
            ],
            [
                'sku' => 'SMD-BOTTLE-001',
                'name' => 'Water Bottle',
                'stock' => 50,
                'low_stock_threshold' => 10,
                'price' => 4500.00,
                'notes' => 'Portable water bottle for school use.',
            ],
            [
                'sku' => 'SMD-ART-001',
                'name' => 'Art Supplies Pack',
                'stock' => 24,
                'low_stock_threshold' => 5,
                'price' => 9800.00,
                'notes' => 'Includes crayons, pencils, eraser, and ruler.',
            ],
            [
                'sku' => 'SMD-STATION-001',
                'name' => 'Stationery Essentials Kit',
                'stock' => 45,
                'low_stock_threshold' => 9,
                'price' => 7200.00,
                'notes' => 'Contains pens, pencils, sharpener, and eraser.',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }
    }
}
