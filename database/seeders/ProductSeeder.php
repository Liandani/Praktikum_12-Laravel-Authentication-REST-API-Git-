<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataProducts =[
            [
                'name' => 'Product A',
                'price' => 100.00,
                'stock' => 50,
                'sku' => 'PROD-A-001',
            ],
            [
                'name' => 'Product B',
                'price' => 150.00,
                'stock' => 30,
                'sku' => 'PROD-B-001',
            ],
            [
                'name' => 'Product C',
                'price' => 200.00,
                'stock' => 20,
                'sku' => 'PROD-C-001',
            ],
        ];

        foreach( $dataProducts as $product) {
            Product::create($product);
        }
    }
}
