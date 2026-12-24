@extends('layouts.app')
@section('title', 'Discover products')
@section('content')
<section class="hero rounded-4 p-4 p-lg-5 mb-5">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <span class="badge text-bg-light mb-3">Independent shops. One marketplace.</span>
            <h1 class="display-5 fw-bold mb-3">Find something <span class="text-primary">wonderful.</span></h1>
            <p class="lead text-secondary mb-4">Explore thoughtful products from sellers who care about what they make.</p>
            <a href="#products" class="btn btn-primary btn-lg">Explore products</a>
        </div>
        <div class="col-lg-5 d-none d-lg-flex justify-content-center"><div class="hero-art"><span>✦</span><span>✧</span><span>✿</span></div></div>
    </div>
</section>
<section id="products">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
        <div><p class="eyebrow mb-1">THE MARKETPLACE</p><h2 class="h3 mb-0">{{ request('q') ? 'Search results' : 'Made for your everyday' }}</h2></div>
        <form class="d-flex gap-2" method="GET" action="{{ route('home') }}">
            @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
            <select class="form-select" name="category" aria-label="Filter by category" onchange="this.form.submit()">
                <option value="">All categories</option>
                @foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>@endforeach
            </select>
            <select class="form-select" name="sort" aria-label="Sort products" onchange="this.form.submit()">
                <option value="">Newest</option><option value="price_low" @selected(request('sort') === 'price_low')>Price: low to high</option><option value="price_high" @selected(request('sort') === 'price_high')>Price: high to low</option>
            </select>
        </form>
    </div>
    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-6 col-lg-3">
                <article class="card product-card h-100 border-0 shadow-sm">
                    <a href="{{ route('products.show', $product) }}" class="product-image">
                        @if($product->image_path)<img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@else<img src="{{ asset('images/products/'.($product->category->slug ?? 'home-living').'.svg') }}" alt="Illustration for {{ $product->name }}">@endif
                    </a>
                    <div class="card-body d-flex flex-column">
                        <div class="small text-muted mb-1">{{ $product->category->name }} · {{ $product->shop->name }}</div>
                        <h3 class="h6"><a class="product-link" href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
                        <div class="mt-auto pt-2 d-flex align-items-center justify-content-between"><strong>${{ number_format($product->price, 2) }}</strong><span class="small {{ $product->stock ? 'text-success' : 'text-danger' }}">{{ $product->stock ? 'In stock' : 'Sold out' }}</span></div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="empty-state"><div class="display-6 mb-2">⌕</div><h3 class="h5">No products found</h3><p class="text-muted mb-0">Try another search or category.</p></div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</section>
@endsection
