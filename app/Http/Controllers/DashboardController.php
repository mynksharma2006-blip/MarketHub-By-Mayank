<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $data = match ($user->role) {
            'admin' => [
                'users' => User::count(),
                'sellers' => User::where('role', 'seller')->count(),
                'products' => Product::count(),
                'orders' => Order::count(),
                'sales' => Order::whereNotIn('status', ['cancelled'])->sum('total'),
                'recentOrders' => Order::with('user')->latest()->take(8)->get(),
            ],
            'seller' => [
                'shop' => $user->shop,
                'products' => $user->shop?->products()->count() ?? 0,
                'stock' => $user->shop?->products()->sum('stock') ?? 0,
                'sales' => OrderItem::where('shop_id', $user->shop?->id)->whereNotIn('status', ['cancelled'])->sum('line_total'),
                'orders' => OrderItem::where('shop_id', $user->shop?->id)->distinct('order_id')->count('order_id'),
                'recentItems' => OrderItem::with('order.user')->where('shop_id', $user->shop?->id)->latest()->take(8)->get(),
            ],
            default => ['orders' => $user->orders()->with('items')->latest()->take(10)->get()],
        };

        return view('dashboard.index', ['role' => $user->role, 'data' => $data]);
    }

    public function order(Request $request, Order $order): View
    {
        abort_unless($request->user()->role === 'admin' || $order->user_id === $request->user()->id, 404);

        return view('orders.show', ['order' => $order->load('items.shop', 'user')]);
    }
}
