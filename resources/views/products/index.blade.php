<x-layouts.app title="Products Marketplace - Supermarket@Home">
    <div class="bg-gray-100 py-3 border-b border-gray-200">
        <div class="container mx-auto px-4 text-sm text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-primary">Home</a>
            <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
            <span class="text-gray-900 font-medium">All Products</span>
        </div>
    </div>

    <main class="container mx-auto px-4 py-8 flex flex-col lg:flex-row gap-8">
        <details open data-product-filters class="group w-full lg:w-1/4 bg-white rounded-2xl shadow-sm border border-gray-100 h-fit">
            <summary class="flex items-center justify-between p-4 font-bold text-gray-900 cursor-pointer list-none lg:hidden">
                Filters
                <i class="fas fa-chevron-down text-xs transition-transform group-open:rotate-180"></i>
            </summary>
            <div class="p-4 sm:p-6 space-y-8">
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-4 border-b pb-2">Categories</h3>
                    <div class="space-y-3">
                        <a href="{{ route('products.index') }}" class="block text-sm font-semibold {{ !request('category') ? 'text-primary' : 'text-gray-600 hover:text-primary' }}">All Categories</a>
                        @foreach($categories as $category)
                            <a href="{{ route('products.index', array_merge(request()->query(), ['category' => $category['slug']])) }}" class="block text-sm font-semibold {{ request('category') === $category['slug'] ? 'text-primary' : 'text-gray-600 hover:text-primary' }}">{{ $category['name'] }}</a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-4 border-b pb-2">Price Range</h3>
                    <form action="{{ route('products.index') }}" method="GET" class="space-y-4">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <label for="max-price" class="sr-only">Maximum price</label>
                        <input id="max-price" type="range" name="max_price" min="500" max="{{ $maxProductPrice }}" step="100" value="{{ min($maxPrice, $maxProductPrice) }}" data-price-range class="w-full accent-primary">
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>₦500</span>
                            <output for="max-price" data-price-output aria-live="polite">{{ request()->has('max_price') ? 'Up to ₦'.number_format($maxPrice) : 'Any price' }}</output>
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="submit" class="bg-primary hover:bg-secondary text-white font-semibold text-sm px-4 py-2 rounded-lg transition">Apply price</button>
                            @if(request()->has('max_price'))
                                <a href="{{ route('products.index', request()->except('max_price')) }}" class="text-sm text-gray-600 hover:text-primary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </details>

        <section class="flex-1">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-3">
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-gray-900">Products Marketplace</h1>
                    @if(request('search'))
                        <p class="text-xs text-gray-400 mt-1">Search results for "{{ request('search') }}"</p>
                    @else
                        <p class="text-xs text-gray-400 mt-1">{{ $products->total() }} products available.</p>
                    @endif
                </div>
                <span class="text-xs font-bold bg-white border border-gray-200 rounded-full px-4 py-2">Sort: Popular first</span>
            </div>

            <div class="grid grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="col-span-2 xl:col-span-3 bg-white rounded-2xl border border-gray-100 p-10 text-center">
                        <h2 class="font-black text-gray-900">No products found</h2>
                        <a href="{{ route('products.index') }}" class="text-primary font-bold text-sm mt-3 inline-block">Clear filters</a>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
</x-layouts.app>
