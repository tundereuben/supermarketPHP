@props(['product'])

<div class="bg-white rounded-lg shadow-sm hover:shadow-lg transition overflow-hidden">
    <!-- Image -->
    <div class="relative overflow-hidden bg-gray-100 aspect-square">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition">
        @if($product->is_featured)
            <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-xs font-bold">
                Featured
            </div>
        @endif
        
        <!-- Wishlist Button (Auth Only) -->
        @auth
            <div class="absolute top-3 left-3">
                @php
                    $isWishlisted = \App\Models\Wishlist::where('user_id', auth()->id())
                        ->where('product_id', $product->id)
                        ->exists();
                @endphp
                @if($isWishlisted)
                    <form action="{{ route('wishlist.remove', $isWishlisted ? \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->first()->id : '#') }}" method="POST" class="inline" onsubmit="event.preventDefault(); this.submit();">
                        @csrf
                        @method('POST')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-full transition" title="Remove from wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                    </form>
                @else
                    <form action="{{ route('wishlist.add', $product->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-white hover:bg-gray-100 text-gray-400 hover:text-red-500 p-2 rounded-full transition border border-gray-200" title="Add to wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                    </form>
                @endif
            </div>
        @endauth
    </div>

    <!-- Details -->
    <div class="p-4">
        <p class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</p>
        <h3 class="font-semibold text-gray-900 line-clamp-2 mb-2 h-14">{{ $product->name }}</h3>
        
        <!-- Price -->
        <div class="flex items-baseline space-x-2 mb-3">
            <span class="text-lg font-bold text-primary">₦{{ number_format($product->price) }}</span>
            <span class="text-xs text-gray-500">{{ $product->unit }}</span>
        </div>

        <!-- Stock Status -->
        <div class="mb-3">
            @if($product->stock > 0)
                <span class="text-xs text-green-600 font-medium">{{ $product->stock }} in stock</span>
            @else
                <span class="text-xs text-red-600 font-medium">Out of stock</span>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-1 sm:gap-2">
            <a href="{{ route('products.show', $product->slug) }}" class="min-w-0 flex-1 bg-gray-100 hover:bg-gray-200 text-gray-900 px-1 sm:px-2 py-2 rounded-lg text-xs sm:text-sm font-medium transition text-center whitespace-nowrap">
                View
            </a>
            <form action="{{ route('cart.add', $product->slug) }}" method="POST" class="min-w-0 flex-1">
                @csrf
                <button type="submit" class="w-full bg-primary hover:bg-secondary text-white px-1 sm:px-2 py-2 rounded-lg text-xs sm:text-sm font-medium transition whitespace-nowrap" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                    <i class="fas fa-plus mr-0.5 sm:mr-1"></i> Cart
                </button>
            </form>
        </div>
    </div>
</div>
