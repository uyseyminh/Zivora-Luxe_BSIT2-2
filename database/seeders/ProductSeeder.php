<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['product_name' => 'Luxury Handbag', 'product_price' => 5999.00, 'product_image' => 'handbag.jpg'],
            ['product_name' => 'Designer Watch', 'product_price' => 12999.00, 'product_image' => 'watch.jpg'],
            ['product_name' => 'Silk Scarf', 'product_price' => 1999.00, 'product_image' => 'scarf.jpg'],
            ['product_name' => 'Gold Necklace', 'product_price' => 8999.00, 'product_image' => 'necklace.jpg'],
            ['product_name' => 'Leather Wallet', 'product_price' => 2499.00, 'product_image' => 'wallet.jpg'],
            ['product_name' => 'Sunglasses', 'product_price' => 3999.00, 'product_image' => 'sunglasses.jpg'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['product_name' => $product['product_name']],
                $product
            );
        }
    }
}

