<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_lists_products_from_active_shops(): void
    {
        $seller = User::create(['name' => 'Seller', 'email' => 'seller@test.local', 'password' => 'password', 'role' => 'seller']);
        $shop = Shop::create(['user_id' => $seller->id, 'name' => 'Good Shop', 'slug' => 'good-shop']);
        $category = Category::create(['name' => 'Home', 'slug' => 'home']);
        Product::create([
            'shop_id' => $shop->id,
            'category_id' => $category->id,
            'name' => 'Test mug',
            'slug' => 'test-mug',
            'description' => 'A useful mug.',
            'price' => 12,
            'stock' => 3,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Test mug');
    }

    public function test_customer_cannot_open_seller_product_manager(): void
    {
        $customer = User::create(['name' => 'Customer', 'email' => 'customer@test.local', 'password' => 'password', 'role' => 'customer']);

        $this->actingAs($customer)
            ->get('/seller/products')
            ->assertForbidden();
    }

    public function test_seller_cannot_edit_another_sellers_product(): void
    {
        $owner = User::create(['name' => 'Owner', 'email' => 'owner@test.local', 'password' => 'password', 'role' => 'seller']);
        $other = User::create(['name' => 'Other', 'email' => 'other@test.local', 'password' => 'password', 'role' => 'seller']);
        Shop::create(['user_id' => $owner->id, 'name' => 'Owner Shop', 'slug' => 'owner-shop']);
        Shop::create(['user_id' => $other->id, 'name' => 'Other Shop', 'slug' => 'other-shop']);
        $category = Category::create(['name' => 'Home', 'slug' => 'home']);
        $product = $owner->shop->products()->create([
            'category_id' => $category->id,
            'name' => 'Owner product',
            'slug' => 'owner-product',
            'description' => 'A product.',
            'price' => 10,
            'stock' => 2,
        ]);

        $this->actingAs($other)
            ->get(route('seller.products.edit', $product))
            ->assertNotFound();
    }

    public function test_customer_registration_creates_a_hashed_password(): void
    {
        $this->post('/register', [
            'name' => 'New customer',
            'email' => 'new@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'customer',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', ['email' => 'new@example.test', 'role' => 'customer']);
        $this->assertDatabaseMissing('users', ['email' => 'new@example.test', 'password' => 'Password123!']);
    }

    public function test_checkout_places_one_order_for_products_from_multiple_sellers(): void
    {
        $customer = User::create(['name' => 'Buyer', 'email' => 'buyer@test.local', 'password' => 'password', 'role' => 'customer']);
        $category = Category::create(['name' => 'Home', 'slug' => 'home']);
        $products = collect(['one', 'two'])->map(function (string $suffix) use ($category): Product {
            $seller = User::create(['name' => 'Seller '.$suffix, 'email' => $suffix.'@seller.test', 'password' => 'password', 'role' => 'seller']);
            $shop = Shop::create(['user_id' => $seller->id, 'name' => 'Shop '.$suffix, 'slug' => 'shop-'.$suffix]);

            return $shop->products()->create([
                'category_id' => $category->id,
                'name' => 'Product '.$suffix,
                'slug' => 'product-'.$suffix,
                'description' => 'A sample product.',
                'price' => $suffix === 'one' ? 10 : 7.25,
                'stock' => 5,
            ]);
        });
        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $products[0]->id, 'quantity' => 2]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $products[1]->id, 'quantity' => 1]);

        $this->actingAs($customer)
            ->post('/checkout', ['shipping_address' => '10 Main Street'])
            ->assertRedirect();

        $order = Order::with('items')->firstOrFail();
        $this->assertCount(2, $order->items);
        $this->assertSame(27.25, (float) $order->total);
        $this->assertSame(2, $order->items->pluck('shop_id')->unique()->count());
        $this->assertSame(3, (int) Product::findOrFail($products[0]->id)->stock);
        $this->assertDatabaseCount('cart_items', 0);
    }
}
