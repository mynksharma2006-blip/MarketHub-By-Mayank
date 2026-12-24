<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function forUser(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    public function add(User $user, Product $product, int $quantity): CartItem
    {
        return DB::transaction(function () use ($user, $product, $quantity): CartItem {
            $cart = $this->forUser($user);
            $cart = Cart::whereKey($cart->id)->lockForUpdate()->firstOrFail();
            $product = Product::with('shop')->lockForUpdate()->findOrFail($product->id);

            if (! $product->is_active || ! $product->shop?->is_active) {
                throw ValidationException::withMessages(['product' => 'This product is not available.']);
            }

            $item = $cart->items()->where('product_id', $product->id)->lockForUpdate()->first();
            $newQuantity = (int) ($item?->quantity ?? 0) + $quantity;
            if ($newQuantity > $product->stock) {
                throw ValidationException::withMessages(['quantity' => 'There is not enough stock for that quantity.']);
            }

            if ($item) {
                $item->update(['quantity' => $newQuantity]);
            } else {
                $item = $cart->items()->create(['product_id' => $product->id, 'quantity' => $newQuantity]);
            }

            return $item->load('product.shop');
        });
    }

    public function update(User $user, CartItem $item, int $quantity): CartItem
    {
        return DB::transaction(function () use ($user, $item, $quantity): CartItem {
            $cart = Cart::whereKey($item->cart_id)->where('user_id', $user->id)->lockForUpdate()->firstOrFail();
            $item = CartItem::whereKey($item->id)->where('cart_id', $cart->id)->with('product')->lockForUpdate()->firstOrFail();
            $product = Product::with('shop')->lockForUpdate()->findOrFail($item->product_id);

            if (! $product->is_active || ! $product->shop?->is_active) {
                throw ValidationException::withMessages(['product' => 'This product is no longer available.']);
            }

            if ($quantity > $product->stock) {
                throw ValidationException::withMessages(['quantity' => 'There is not enough stock for that quantity.']);
            }

            $item->update(['quantity' => $quantity]);

            return $item->fresh('product.shop');
        });
    }

    public function remove(User $user, CartItem $item): void
    {
        DB::transaction(function () use ($user, $item): void {
            $cart = Cart::whereKey($item->cart_id)->where('user_id', $user->id)->lockForUpdate()->firstOrFail();
            CartItem::whereKey($item->id)->where('cart_id', $cart->id)->lockForUpdate()->firstOrFail()->delete();
        });
    }
}
