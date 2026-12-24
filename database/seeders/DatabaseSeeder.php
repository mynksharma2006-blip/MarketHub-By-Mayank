<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'MarketHub Admin',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $seller = User::updateOrCreate(['email' => 'seller@example.com'], [
            'name' => 'Jordan Seller',
            'password' => 'Password123!',
            'role' => 'seller',
        ]);
        $customer = User::updateOrCreate(['email' => 'customer@example.com'], [
            'name' => 'Casey Customer',
            'password' => 'Password123!',
            'role' => 'customer',
        ]);

        $shop = Shop::updateOrCreate(['user_id' => $seller->id], [
            'name' => 'Northstar Goods',
            'slug' => 'northstar-goods',
            'description' => 'Useful, thoughtfully selected everyday goods.',
            'is_active' => true,
        ]);
        $categoryNames = ['Home & Living', 'Accessories', 'Electronics', 'Outdoor'];
        $categories = collect($categoryNames)->mapWithKeys(function (string $name): array {
            $category = Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);

            return [$name => $category];
        });

        $examples = [
            ['Ceramic Morning Mug', 'A durable stoneware mug for your daily coffee ritual.', 24.00, 32, 'Home & Living'],
            ['Everyday Canvas Tote', 'A sturdy reusable cotton canvas bag with reinforced handles.', 18.50, 45, 'Accessories'],
            ['Desk Companion Lamp', 'A compact, warm-light desk lamp with a minimal profile.', 39.00, 14, 'Electronics'],
            ['Trail Day Bottle', 'A double-wall stainless steel bottle for long walks and commutes.', 28.00, 20, 'Outdoor'],
        ];

        foreach ($examples as [$name, $description, $price, $stock, $categoryName]) {
            Product::updateOrCreate(['slug' => Str::slug($name).'-sample'], [
                'shop_id' => $shop->id,
                'category_id' => $categories[$categoryName]->id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'is_active' => true,
            ]);
        }
    }
}
