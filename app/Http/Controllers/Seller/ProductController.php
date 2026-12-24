<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        return view('seller.products.index', ['products' => $request->user()->shop->products()->with('category')->latest()->paginate(12)]);
    }

    public function create(): View
    {
        return view('seller.products.form', ['product' => new Product(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $request->user()->shop->products()->create($this->attributes($data));

        return redirect()->route('seller.products.index')->with('success', 'Product created.');
    }

    public function edit(Request $request, Product $product): View
    {
        $this->authorizeProduct($request, $product);

        return view('seller.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeProduct($request, $product);
        $data = $this->validated($request);
        $attributes = $this->attributes($data);

        if (isset($attributes['image_path']) && $product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        } else {
            unset($attributes['image_path']);
        }

        $product->update($attributes);

        return redirect()->route('seller.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeProduct($request, $product);
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    private function validated(Request $request): array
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

    private function attributes(array $data): array
    {
        $name = $data['name'];
        $slug = Str::slug($name).'-'.Str::lower(Str::random(6));

        return [
            'category_id' => $data['category_id'],
            'name' => $name,
            'slug' => $slug,
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image_path' => isset($data['image']) ? $data['image']->store('products', 'public') : null,
        ];
    }

    private function authorizeProduct(Request $request, Product $product): void
    {
        abort_unless($product->shop_id === $request->user()->shop?->id, 404);
    }
}
