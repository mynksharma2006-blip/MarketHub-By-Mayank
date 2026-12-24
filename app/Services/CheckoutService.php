<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function placeOrder(User $user, string $address): Order
    {
        return DB::transaction(function () use ($user, $address): Order {
            $cart = $user->cart()->lockForUpdate()->first();
            $items = $cart?->items()->with('product.shop')->get() ?? collect();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $products = $items->pluck('product')->sortBy('id')->values();
            $lockedProducts = [];
            foreach ($products as $product) {
                $lockedProducts[$product->id] = $product->newQuery()->lockForUpdate()->findOrFail($product->id);
            }

            $subtotal = 0;
            foreach ($items as $item) {
                $product = $lockedProducts[$item->product_id];
                if (! $product->is_active || ! $product->shop()->where('is_active', true)->exists()) {
                    throw ValidationException::withMessages(['cart' => "{$product->name} is no longer available."]);
                }
                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages(['cart' => "Insufficient stock for {$product->name}."]);
                }
                $subtotal += (int) round((float) $product->price * 100) * $item->quantity;
            }

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'MH-'.Str::upper((string) Str::ulid()),
                'status' => 'placed',
                'subtotal' => $subtotal / 100,
                'total' => $subtotal / 100,
                'shipping_address' => $address,
            ]);

            foreach ($items as $item) {
                $product = $lockedProducts[$item->product_id];
                $lineTotal = (int) round((float) $product->price * 100) * $item->quantity;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'shop_id' => $product->shop_id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $item->quantity,
                    'line_total' => $lineTotal / 100,
                    'status' => 'placed',
                ]);
                $product->decrement('stock', $item->quantity);
            }

            $cart->items()->delete();

            return $order->load('items.shop');
        });
    }
}
