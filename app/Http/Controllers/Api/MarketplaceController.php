<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Sanctum\PersonalAccessToken;

class MarketplaceController extends Controller
{
    public function __construct(private readonly CartService $cartService, private readonly CheckoutService $checkoutService)
    {
    }

    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'role' => ['sometimes', Rule::in(['customer', 'seller'])],
            'shop_name' => ['required_if:role,seller', 'nullable', 'string', 'max:120'],
        ]);
        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'] ?? 'customer',
            ]);
            if ($user->role === 'seller') {
                Shop::create(['user_id' => $user->id, 'name' => $data['shop_name'], 'slug' => Str::slug($data['shop_name']).'-'.$user->id]);
            }

            return $user;
        });

        return response()->json([
            'user' => $user,
            'token' => $user->createToken('marketplace-api')->plainTextToken,
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'The provided credentials are invalid.'], 422);
        }

        return response()->json(['user' => $user, 'token' => $user->createToken('marketplace-api')->plainTextToken]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();
        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json(['message' => 'Logged out.']);
    }

    public function products(Request $request): JsonResponse
    {
        $products = Product::with(['shop:id,name,slug', 'category:id,name,slug'])
            ->where('is_active', true)
            ->whereHas('shop', fn ($query) => $query->where('is_active', true))
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->get('sort') === 'price_low', fn ($query) => $query->orderBy('price'))
            ->paginate(12);

        return response()->json($products);
    }

    public function product(Product $product): JsonResponse
    {
        abort_unless($product->is_active && $product->shop?->is_active, 404);

        return response()->json($product->load(['shop', 'category']));
    }

    public function createProduct(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'seller' && $request->user()->shop?->is_active, 403);
        $data = $this->validatedProduct($request);
        $product = $request->user()->shop->products()->create($this->productAttributes($data));

        return response()->json($product->load('category'), 201);
    }

    public function updateProduct(Request $request, Product $product): JsonResponse
    {
        $this->authorizeProduct($request, $product);
        $data = $this->validatedProduct($request);
        $attributes = $this->productAttributes($data);
        if (! isset($data['image'])) {
            unset($attributes['image_path']);
        } elseif ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->update($attributes);

        return response()->json($product->fresh('category'));
    }

    public function deleteProduct(Request $request, Product $product): JsonResponse
    {
        $this->authorizeProduct($request, $product);
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();

        return response()->json(['message' => 'Product deleted.']);
    }

    public function cart(Request $request): JsonResponse
    {
        $cart = $this->cartService->forUser($request->user())->load('items.product.shop');

        return response()->json([
            'items' => $cart->items,
            'total' => round($cart->items->sum(fn ($item) => (float) $item->product->price * $item->quantity), 2),
        ]);
    }

    public function addCartItem(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $item = $this->cartService->add($request->user(), $product, $data['quantity']);

        return response()->json($item, 201);
    }

    public function updateCartItem(Request $request, \App\Models\CartItem $item): JsonResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        return response()->json($this->cartService->update($request->user(), $item->load('cart', 'product.shop'), $data['quantity']));
    }

    public function deleteCartItem(Request $request, \App\Models\CartItem $item): JsonResponse
    {
        $this->cartService->remove($request->user(), $item->load('cart'));

        return response()->json(['message' => 'Item removed.']);
    }

    public function checkout(Request $request): JsonResponse
    {
        $data = $request->validate(['shipping_address' => ['required', 'string', 'max:2000']]);

        return response()->json($this->checkoutService->placeOrder($request->user(), $data['shipping_address']), 201);
    }

    public function orders(Request $request): JsonResponse
    {
        return response()->json($request->user()->orders()->with('items.shop')->latest()->paginate(15));
    }

    public function order(Request $request, Order $order): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->role === 'admin', 404);

        return response()->json($order->load('items.shop'));
    }

    public function sellerOrders(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'seller' && $request->user()->shop, 403);

        return response()->json(OrderItem::with('order.user', 'product')
            ->where('shop_id', $request->user()->shop->id)
            ->latest()->paginate(20));
    }

    public function updateSellerOrder(Request $request, OrderItem $item): JsonResponse
    {
        abort_unless($request->user()->role === 'seller' && $item->shop_id === $request->user()->shop?->id, 404);
        $data = $request->validate(['status' => ['required', Rule::in(['processing', 'shipped', 'delivered'])]]);
        $allowed = ['placed' => ['processing'], 'processing' => ['shipped'], 'shipped' => ['delivered'], 'delivered' => [], 'cancelled' => []];
        abort_unless(in_array($data['status'], $allowed[$item->status] ?? [], true), 422, 'Invalid order status transition.');
        $item->update(['status' => $data['status']]);
        $statuses = $item->order->items()->pluck('status');
        $orderStatus = $statuses->every(fn ($status) => $status === 'delivered') ? 'delivered'
            : ($statuses->contains('shipped') ? 'shipped' : ($statuses->contains('processing') ? 'processing' : 'placed'));
        $item->order->update(['status' => $orderStatus]);

        return response()->json($item->fresh());
    }

    private function validatedProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:10000'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function productAttributes(array $data): array
    {
        return [
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(6)),
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image_path' => isset($data['image']) ? $data['image']->store('products', 'public') : null,
        ];
    }

    private function authorizeProduct(Request $request, Product $product): void
    {
        abort_unless($request->user()->role === 'seller' && $product->shop_id === $request->user()->shop?->id, 404);
    }
}
