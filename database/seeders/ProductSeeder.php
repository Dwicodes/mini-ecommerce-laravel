<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronics = Category::where('slug', 'electronics')->first();
        $fashion = Category::where('slug', 'fashion')->first();
        $homeGarden = Category::where('slug', 'home-garden')->first();
        $books = Category::where('slug', 'books')->first();
        $sports = Category::where('slug', 'sports')->first();

        $products = [
            // Electronics
            [
                'name' => 'Samsung Galaxy S24',
                'slug' => 'samsung-galaxy-s24',
                'description' => 'Latest Samsung Galaxy smartphone with advanced features',
                'short_description' => 'Premium smartphone with AI capabilities',
                'price' => 15000000,
                'sale_price' => 13500000,
                'stock' => 50,
                'category_id' => $electronics->id,
                'is_active' => true,
                'is_featured' => true,
                'weight' => 0.2,
                'images' => ['/images/products/samsung-s24.jpg'],
                'attributes' => ['color' => ['Black', 'White', 'Purple'], 'storage' => ['128GB', '256GB', '512GB']],
            ],
            [
                'name' => 'MacBook Pro M3',
                'slug' => 'macbook-pro-m3',
                'description' => 'Apple MacBook Pro with M3 chip for professional use',
                'short_description' => 'Professional laptop with M3 chip',
                'price' => 25000000,
                'stock' => 25,
                'category_id' => $electronics->id,
                'is_active' => true,
                'is_featured' => true,
                'weight' => 1.5,
                'images' => ['/images/products/macbook-pro.jpg'],
                'attributes' => ['color' => ['Space Gray', 'Silver'], 'memory' => ['16GB', '32GB']],
            ],
            
            // Fashion
            [
                'name' => 'Nike Air Force 1',
                'slug' => 'nike-air-force-1',
                'description' => 'Classic Nike sneakers for everyday wear',
                'short_description' => 'Iconic basketball shoes',
                'price' => 1500000,
                'sale_price' => 1200000,
                'stock' => 100,
                'category_id' => $fashion->id,
                'is_active' => true,
                'is_featured' => false,
                'weight' => 0.8,
                'images' => ['/images/products/nike-af1.jpg'],
                'attributes' => ['size' => ['39', '40', '41', '42', '43'], 'color' => ['White', 'Black']],
            ],
            [
                'name' => 'Uniqlo Basic T-Shirt',
                'slug' => 'uniqlo-basic-tshirt',
                'description' => 'Comfortable cotton t-shirt for daily wear',
                'short_description' => 'Basic cotton t-shirt',
                'price' => 199000,
                'stock' => 200,
                'category_id' => $fashion->id,
                'is_active' => true,
                'is_featured' => false,
                'weight' => 0.2,
                'images' => ['/images/products/uniqlo-tshirt.jpg'],
                'attributes' => ['size' => ['S', 'M', 'L', 'XL'], 'color' => ['White', 'Black', 'Navy', 'Gray']],
            ],
            
            // Home & Garden
            [
                'name' => 'IKEA Study Desk',
                'slug' => 'ikea-study-desk',
                'description' => 'Minimalist study desk perfect for home office',
                'short_description' => 'Modern study desk',
                'price' => 1250000,
                'stock' => 30,
                'category_id' => $homeGarden->id,
                'is_active' => true,
                'is_featured' => true,
                'weight' => 15.0,
                'images' => ['/images/products/ikea-desk.jpg'],
                'attributes' => ['color' => ['White', 'Black', 'Oak'], 'size' => ['120x60cm', '140x70cm']],
            ],
            
            // Books
            [
                'name' => 'Clean Code by Robert Martin',
                'slug' => 'clean-code-robert-martin',
                'description' => 'A handbook of agile software craftsmanship',
                'short_description' => 'Programming best practices book',
                'price' => 350000,
                'sale_price' => 280000,
                'stock' => 75,
                'category_id' => $books->id,
                'is_active' => true,
                'is_featured' => false,
                'weight' => 0.5,
                'images' => ['/images/products/clean-code.jpg'],
                'attributes' => ['language' => ['English', 'Indonesian'], 'format' => ['Paperback', 'Hardcover']],
            ],
            
            // Sports
            [
                'name' => 'Yoga Mat Premium',
                'slug' => 'yoga-mat-premium',
                'description' => 'High-quality yoga mat for comfortable practice',
                'short_description' => 'Non-slip yoga mat',
                'price' => 450000,
                'stock' => 60,
                'category_id' => $sports->id,
                'is_active' => true,
                'is_featured' => false,
                'weight' => 1.2,
                'images' => ['/images/products/yoga-mat.jpg'],
                'attributes' => ['thickness' => ['6mm', '8mm', '10mm'], 'color' => ['Purple', 'Blue', 'Pink', 'Gray']],
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
