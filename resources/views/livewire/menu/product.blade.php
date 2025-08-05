<div class="relative max-w-sm bg-white border border-gray-200 rounded-xl shadow-sm transition-transform duration-300 hover:shadow-md hover:-translate-y-1" data-category="{{ $product->category->name }}">
    <button wire:click="toggleWishlist" class="cursor-pointer absolute top-3 right-3 z-10 bg-white bg-opacity-90 rounded-full px-2 py-1 text-gray-400 shadow-sm transition" aria-label="Add to Wishlist">
        @if ($wishlist)
            <i class="fas fa-heart text-rose-500"></i>
        @else
            <i class="fas fa-heart hover:text-rose-500"></i>
        @endif
    </button>

    <a href="/explore/{{ $product->id }}" wire:navigate>
        <div class="h-72 overflow-hidden rounded-t-xl">
            <img src="/storage/{{ $product->image }}" alt="Elegant Linen Shirt"
                 class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
        </div>
    </a>

    <!-- Product Info -->
    <div class="p-5">
        <p class="text-sm text-gray-500 mb-1">{{ $product->category->name }}</p>

        <a href="/explore/{{ $product->id }}" wire:navigate>
            <h2 class="text-lg font-semibold text-gray-900 hover:underline">
                {{ $product->name }}
            </h2>
        </a>

        <p class="mt-2 text-sm text-gray-600 line-clamp-3">
            {{ $product->description }}
        </p>

        <!-- Stats -->
        <div class="mt-4 flex items-center justify-between gap-6 text-sm text-gray-500">
            @if ($product->completedTransactions->count() > 0)
            <div class="flex items-center gap-2">
                <i class="fas fa-shopping-bag text-green-500"></i>
                <span><strong>{{ $product->completedTransactions->count() }}</strong> bought</span>
            </div>
            @endif
            
            @if ($product->ratings->avg('rating') > 0)
            <div class="flex items-center gap-1 ml-auto">
                <span>Rated <strong>{{ $product->ratings->avg('rating') }}</strong></span>
                <i class="fas fa-star text-yellow-500"></i>
            </div>
            @endif
        </div>

        <!-- Price & CTA -->
        <div class="mt-5 flex items-center justify-between">
            <span class="text-lg font-bold text-gray-900">€ {{ $product->sizes->min('price') }}</span>

            <button data-toggle="order-modal" wire:click="sendProductData" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 text-sm font-medium transition-colors duration-200 text-white rounded-lg bg-green-600 hover:bg-green-700 transition disabled:bg-gray-300 
            disabled:text-gray-500 disabled:cursor-not-allowed" wire:click="sendProductData" @disabled(!$available)>
                <i class="fas {{ !$available ? 'fa-ban' : 'fa-shopping-cart' }}"></i>
                {{ !$available ? 'Out of Stock' : 'Order' }}
            </button>
        </div>
    </div>
</div>


