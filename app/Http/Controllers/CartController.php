<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index(Request $request): View
    {
        $cart = $this->cartService->forUser($request->user())->load('items.product.shop');

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $this->cartService->add($request->user(), $product, $data['quantity']);

        return back()->with('success', 'Added to your cart.');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $this->cartService->update($request->user(), $item->load('cart', 'product.shop'), $data['quantity']);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, CartItem $item): RedirectResponse
    {
        $this->cartService->remove($request->user(), $item->load('cart'));

        return back()->with('success', 'Item removed from your cart.');
    }
}
