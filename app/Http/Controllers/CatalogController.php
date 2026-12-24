<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['shop', 'category'])
            ->where('is_active', true)
            ->whereHas('shop', fn ($query) => $query->where('is_active', true))
            ->when($request->filled('q'), fn ($query) => $query->where(function ($search) use ($request): void {
                $search->where('name', 'like', '%'.$request->string('q').'%')
                    ->orWhere('description', 'like', '%'.$request->string('q').'%');
            }))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->get('sort') === 'price_low', fn ($query) => $query->orderBy('price'))
            ->when($request->get('sort') === 'price_high', fn ($query) => $query->orderByDesc('price'))
            ->when(! in_array($request->get('sort'), ['price_low', 'price_high'], true), fn ($query) => $query->latest())
            ->paginate(12)->withQueryString();

        return view('catalog.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active && $product->shop?->is_active, 404);

        return view('catalog.show', ['product' => $product->load(['shop', 'category'])]);
    }
}
