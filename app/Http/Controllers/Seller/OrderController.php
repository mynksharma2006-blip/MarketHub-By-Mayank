<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $items = OrderItem::with('order.user', 'product')
            ->where('shop_id', $request->user()->shop->id)
            ->latest()->paginate(20);

        return view('seller.orders.index', compact('items'));
    }

    public function update(Request $request, OrderItem $item): RedirectResponse
    {
        abort_unless($item->shop_id === $request->user()->shop?->id, 404);
        $data = $request->validate(['status' => ['required', Rule::in(['processing', 'shipped', 'delivered'])]]);
        $allowed = [
            'placed' => ['processing'],
            'processing' => ['shipped'],
            'shipped' => ['delivered'],
            'delivered' => [],
            'cancelled' => [],
        ];
        abort_unless(in_array($data['status'], $allowed[$item->status] ?? [], true), 422, 'Invalid order status transition.');

        $item->update(['status' => $data['status']]);
        $order = $item->order;
        $statuses = $order->items()->pluck('status');
        $orderStatus = $statuses->every(fn ($status) => $status === 'delivered') ? 'delivered'
            : ($statuses->contains('shipped') ? 'shipped' : ($statuses->contains('processing') ? 'processing' : 'placed'));
        $order->update(['status' => $orderStatus]);

        return back()->with('success', 'Order item status updated.');
    }
}
