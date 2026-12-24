<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cartService, private readonly CheckoutService $checkoutService)
    {
    }

    public function show(Request $request): View
    {
        return view('checkout.index', ['cart' => $this->cartService->forUser($request->user())->load('items.product')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['shipping_address' => ['required', 'string', 'max:2000']]);
        $order = $this->checkoutService->placeOrder($request->user(), $data['shipping_address']);

        return redirect()->route('orders.show', $order)->with('success', 'Order '.$order->order_number.' placed successfully.');
    }
}
