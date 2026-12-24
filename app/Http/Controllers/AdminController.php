<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function users(): View
    {
        return view('admin.users', ['users' => User::whereIn('role', ['seller', 'customer'])->with('shop')->latest()->paginate(20)]);
    }

    public function products(): View
    {
        return view('admin.products', ['products' => Product::with('shop', 'category')->latest()->paginate(20)]);
    }

    public function orders(): View
    {
        return view('admin.orders', ['orders' => Order::with('user')->withCount('items')->latest()->paginate(20)]);
    }

    public function shop(Request $request, Shop $shop): RedirectResponse
    {
        $shop->update(['is_active' => $request->boolean('active')]);

        return back()->with('success', 'Shop access updated.');
    }

    public function product(Request $request, Product $product): RedirectResponse
    {
        $product->update(['is_active' => $request->boolean('active')]);

        return back()->with('success', 'Product visibility updated.');
    }

    public function order(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['processing', 'shipped', 'delivered', 'cancelled'])]]);
        $order->update(['status' => $data['status']]);
        $order->items()->update(['status' => $data['status']]);

        return back()->with('success', 'Order status updated.');
    }
}
