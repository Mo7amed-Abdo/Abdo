<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPricingTier;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@trady.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Seller',
            'email' => 'seller@trady.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        User::create([
            'name' => 'Customer',
            'email' => 'customer@trady.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => 'cpu'],
            ['name' => 'Fashion', 'slug' => 'fashion', 'icon' => 'shirt'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'icon' => 'home'],
            ['name' => 'Sports', 'slug' => 'sports', 'icon' => 'dumbbell'],
            ['name' => 'Books', 'slug' => 'books', 'icon' => 'book-open'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        Supplier::create([
            'name' => 'Tech Factory',
            'email' => 'factory@tech.com',
            'phone' => '+1234567890',
            'type' => 'factory',
            'is_verified' => true,
            'cut_percentage' => 15.00,
        ]);

        Supplier::create([
            'name' => 'Global Supplies',
            'email' => 'contact@globalsupplies.com',
            'phone' => '+0987654321',
            'type' => 'supplier',
            'is_verified' => true,
            'cut_percentage' => 10.00,
        ]);

        // Product 1: Wireless Headphones
        $product1 = Product::create([
            'name' => 'Wireless Headphones',
            'slug' => 'wireless-headphones',
            'description' => 'High-quality wireless headphones with noise cancellation. Perfect for traders who want bulk orders for reselling.',
            'price' => 99.99,
            'factory_price' => 49.99,
            'supplier_price' => 74.99,
            'moq' => 50,
            'stock' => 5000,
            'sku' => 'WH-001',
            'category_id' => 1,
            'supplier_id' => 1,
            'price_type' => 'both',
            'is_featured' => true,
            'is_bestseller' => true,
        ]);

        ProductPricingTier::create([
            'product_id' => $product1->id,
            'tier_label' => '100-500 units',
            'min_qty' => 100,
            'max_qty' => 500,
            'moq' => 50,
            'factory_price_usd' => 49.99,
            'supplier_price_usd' => 74.99,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductPricingTier::create([
            'product_id' => $product1->id,
            'tier_label' => '501-1000 units',
            'min_qty' => 501,
            'max_qty' => 1000,
            'moq' => 100,
            'factory_price_usd' => 44.99,
            'supplier_price_usd' => 67.99,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        ProductPricingTier::create([
            'product_id' => $product1->id,
            'tier_label' => '1001+ units',
            'min_qty' => 1001,
            'max_qty' => null,
            'moq' => 200,
            'factory_price_usd' => 39.99,
            'supplier_price_usd' => 59.99,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Product 2: Smart Watch
        $product2 = Product::create([
            'name' => 'Smart Watch',
            'slug' => 'smart-watch',
            'description' => 'Feature-rich smart watch with health tracking, heart rate monitor, and long battery life.',
            'price' => 199.99,
            'factory_price' => 89.99,
            'supplier_price' => 149.99,
            'moq' => 25,
            'stock' => 2000,
            'sku' => 'SW-001',
            'category_id' => 1,
            'supplier_id' => 1,
            'price_type' => 'both',
            'is_featured' => true,
        ]);

        ProductPricingTier::create([
            'product_id' => $product2->id,
            'tier_label' => '50-200 units',
            'min_qty' => 50,
            'max_qty' => 200,
            'moq' => 25,
            'factory_price_usd' => 89.99,
            'supplier_price_usd' => 149.99,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductPricingTier::create([
            'product_id' => $product2->id,
            'tier_label' => '201-500 units',
            'min_qty' => 201,
            'max_qty' => 500,
            'moq' => 50,
            'factory_price_usd' => 79.99,
            'supplier_price_usd' => 134.99,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        ProductPricingTier::create([
            'product_id' => $product2->id,
            'tier_label' => '501+ units',
            'min_qty' => 501,
            'max_qty' => null,
            'moq' => 100,
            'factory_price_usd' => 69.99,
            'supplier_price_usd' => 119.99,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Product 3: Running Shoes
        $product3 = Product::create([
            'name' => 'Running Shoes',
            'slug' => 'running-shoes',
            'description' => 'Comfortable running shoes for all terrains. Durable and stylish, perfect for retailers.',
            'price' => 79.99,
            'factory_price' => 34.99,
            'supplier_price' => 59.99,
            'moq' => 100,
            'stock' => 3000,
            'sku' => 'RS-001',
            'category_id' => 4,
            'supplier_id' => 2,
            'price_type' => 'both',
            'is_bestseller' => true,
        ]);

        ProductPricingTier::create([
            'product_id' => $product3->id,
            'tier_label' => '100-300 units',
            'min_qty' => 100,
            'max_qty' => 300,
            'moq' => 100,
            'factory_price_usd' => 34.99,
            'supplier_price_usd' => 59.99,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductPricingTier::create([
            'product_id' => $product3->id,
            'tier_label' => '301-700 units',
            'min_qty' => 301,
            'max_qty' => 700,
            'moq' => 150,
            'factory_price_usd' => 29.99,
            'supplier_price_usd' => 49.99,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        ProductPricingTier::create([
            'product_id' => $product3->id,
            'tier_label' => '701+ units',
            'min_qty' => 701,
            'max_qty' => null,
            'moq' => 200,
            'factory_price_usd' => 24.99,
            'supplier_price_usd' => 42.99,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Product 4: USB Cable (Factory Only)
        $product4 = Product::create([
            'name' => 'USB Type-C Cable',
            'slug' => 'usb-type-c-cable',
            'description' => 'High-speed USB Type-C charging cable. Factory direct pricing available.',
            'price' => 12.99,
            'factory_price' => 5.99,
            'supplier_price' => null,
            'moq' => 500,
            'stock' => 10000,
            'sku' => 'USB-001',
            'category_id' => 1,
            'supplier_id' => 1,
            'price_type' => 'factory',
            'is_featured' => true,
        ]);

        ProductPricingTier::create([
            'product_id' => $product4->id,
            'tier_label' => '500-1000 units',
            'min_qty' => 500,
            'max_qty' => 1000,
            'moq' => 500,
            'factory_price_usd' => 5.99,
            'supplier_price_usd' => 5.99,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductPricingTier::create([
            'product_id' => $product4->id,
            'tier_label' => '1001-5000 units',
            'min_qty' => 1001,
            'max_qty' => 5000,
            'moq' => 1001,
            'factory_price_usd' => 4.99,
            'supplier_price_usd' => 4.99,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        ProductPricingTier::create([
            'product_id' => $product4->id,
            'tier_label' => '5001+ units',
            'min_qty' => 5001,
            'max_qty' => null,
            'moq' => 5001,
            'factory_price_usd' => 3.99,
            'supplier_price_usd' => 3.99,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Product 5: Laptop Stand (Supplier Only)
        $product5 = Product::create([
            'name' => 'Aluminum Laptop Stand',
            'slug' => 'aluminum-laptop-stand',
            'description' => 'Premium aluminum laptop stand with adjustable height. Supplier stocked.',
            'price' => 45.99,
            'factory_price' => null,
            'supplier_price' => 35.99,
            'moq' => 20,
            'stock' => 500,
            'sku' => 'LS-001',
            'category_id' => 1,
            'supplier_id' => 2,
            'price_type' => 'supplier',
            'is_bestseller' => true,
        ]);

        ProductPricingTier::create([
            'product_id' => $product5->id,
            'tier_label' => '20-50 units',
            'min_qty' => 20,
            'max_qty' => 50,
            'moq' => 20,
            'factory_price_usd' => 35.99,
            'supplier_price_usd' => 35.99,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductPricingTier::create([
            'product_id' => $product5->id,
            'tier_label' => '51-200 units',
            'min_qty' => 51,
            'max_qty' => 200,
            'moq' => 51,
            'factory_price_usd' => 31.99,
            'supplier_price_usd' => 31.99,
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }
}
