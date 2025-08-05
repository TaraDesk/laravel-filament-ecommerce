<x-slot:title>
    {{ $product->name }} | Taras Store
</x-slot>

<main>
    {{-- Navigation & Notification --}}
    <livewire:app.navigation />

    {{-- Product Details --}}
    <section class="bg-white py-12">
        <div class="max-w-screen-3xl mx-auto px-4 sm:px-6 lg:px-12">
            <!-- Back button with hover animation -->
            <div class="mb-8">
                <a href="/explore" wire:navigate class="inline-flex items-center group">
                    <span class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full mr-2 group-hover:bg-gray-200 transition-all duration-300">
                        <i class="fas fa-arrow-left text-gray-600 group-hover:text-gray-900"></i>
                    </span>
                    <span class="text-gray-600 group-hover:text-gray-900 font-medium transition-colors duration-300">Back to Explore</span>
                </a>
            </div>
    
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <!-- Image Section with subtle hover effect -->
                <div class="relative group">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-2xl bg-gray-50 shadow-lg">
                        <img src="/storage/{{ $product->image }}" alt="{{ $product->name }}"
                            class="w-full h-full object-contain object-center p-8 transition-transform duration-500 group-hover:scale-105" />
                    </div>
                    
                    <!-- Floating stats -->
                    <div class="absolute top-4 left-4 flex space-x-2">
                        @if ($product->completedTransactions->count() > 0)
                            <span class="px-2.5 py-2 rounded-full bg-green-100/90 text-green-800 text-xs font-bold flex items-center">
                                <i class="fas fa-shopping-bag mr-1 text-xs"></i>
                                {{ $product->completedTransactions->count() }} bought
                            </span>
                        @endif
                        @if ($product->wishlists->count() > 0)
                            <span class="px-2.5 py-2 rounded-full bg-pink-100/90 text-pink-800 text-xs font-bold flex items-center">
                                <i class="fas fa-heart mr-1 text-xs"></i>
                                {{ $product->wishlists->count() }} wishlisted
                            </span>
                        @endif
                        @if ($product->ratings->avg('rating') > 0)
                        <span class="px-2.5 py-2 rounded-full bg-yellow-100/90 text-yellow-800 text-xs font-bold flex items-center">
                            <i class="fas fa-star text-xs mr-1"></i>
                            {{ $product->ratings->avg('rating') }} Star
                        </span>
                        @endif
                    </div>
                </div>
                
                <!-- Product Details -->
                <div class="sticky top-8">
                    <!-- Category with animated underline -->
                    <div class="mb-3">
                        <span class="text-xs font-bold tracking-wider text-gray-500 uppercase relative inline-block pb-1">
                            {{ $product->category->name }}
                            <span class="absolute bottom-0 left-0 w-1/2 h-0.5 bg-gradient-to-r from-green-400 to-blue-500 rounded-full transition-all duration-500"></span>
                        </span>
                    </div>
                    
                    <div class="flex items-start justify-between mb-4">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900">{{ $product->name }}</h1>
                        <button wire:click="toggleWishlist" 
                            class="cursor-pointer ml-4 p-2 rounded-full transition-all duration-300
                            {{ $wishlist ? 'text-rose-500 bg-rose-50' : 'text-gray-400 hover:text-rose-500 hover:bg-rose-50' }}">
                            <i class="fas fa-heart text-xl"></i>
                        </button>
                    </div>
                    
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        {{ $product->description }}
                    </p>
                    
                    <!-- Order Panel -->
                    <div class="space-y-6">
                        <!-- Size Selection -->
                        <div>
                            <h4 class="text-sm font-semibold text-gray-500 mb-3">SELECT SIZE</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($product->sizes as $s)
                                    <button wire:click="setSize('{{ $s->size }}')" @disabled($s->unit == 0)
                                        class="px-4 py-2 text-sm rounded-lg font-medium border transition-all duration-200
                                        {{ $size === $s->size 
                                            ? 'bg-gray-900 text-white border-gray-900 scale-105 shadow-md' 
                                            : 'bg-white text-gray-700 border-gray-300 hover:border-gray-900 hover:text-gray-900' }}
                                        disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed">
                                        {{ $s->size }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Quantity -->
                        <div>
                            <h4 class="text-sm font-semibold text-gray-500 mb-3">QUANTITY</h4>
                            <div class="inline-flex items-center border border-gray-300 rounded-lg overflow-hidden shadow-sm">
                                <button type="button" wire:click="decreaseQuantity"
                                    class="w-10 h-10 text-gray-700 hover:bg-gray-100 text-lg font-bold transition-colors duration-200">−</button>
                                <input type="number" wire:model="quantity" min="1" readonly style="-moz-appearance: textfield;"
                                    class="w-12 text-center bg-white text-gray-800 text-sm border-0 focus:ring-0" />
                                <button type="button" wire:click="increaseQuantity"
                                    class="w-10 h-10 text-gray-700 hover:bg-gray-100 text-lg font-bold transition-colors duration-200">+</button>
                            </div>
                        </div>
                        
                        <!-- Total Price -->
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-medium text-gray-600">Total</div>
                                </div>
                                <div class="text-2xl font-bold text-green-600">€{{ $total }}</div>
                            </div>
                        </div>
                        
                        <!-- Add to Cart Button -->
                        <button wire:click="addToCart"
                            @disabled(!$size || !$quantity)
                            class="w-full flex items-center justify-center gap-2 py-3.5 text-sm font-semibold text-white rounded-lg transition-all duration-300
                            bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 
                            shadow-md hover:shadow-lg disabled:opacity-70 disabled:cursor-not-allowed">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    {{-- Comments --}}
    @if (!$comments->isEmpty())
    <section class="py-12">
        <div class="max-w-screen-lg mx-auto px-4 sm:px-6 lg:px-12">
            <h2 class="text-2xl text-center font-bold text-gray-900 mb-2">Customer Reviews</h2>
            
            <p class="text-center text-gray-600 mb-12 max-w-2xl mx-auto">
                Read what our customers have to say about this product. Your feedback helps us improve and helps other customers make informed decisions.
            </p>
            
            <div class="space-y-6">
                @foreach ($comments as $comment)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center mb-4">
                                <!-- User Profile Picture or Icon -->
                                @if(isset($comment->customerLive) && $comment->customerLive->avatar)
                                    <img src="/storage/{{ $comment->customerLive->avatar }}" alt="{{ $comment->customer->name ?? 'Customer' }}" class="w-10 h-10 rounded-full mr-3">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-gray-600"></i>
                                    </div>
                                @endif
                                
                                <div>
                                    <div class="font-medium text-gray-900">
                                        {{ $comment->customer->name ?? 'Anonymous' }}
                                    </div>
                                    <div class="flex items-center mt-1">
                                        <!-- Star Rating with Font Awesome -->
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $comment->rating)
                                                <i class="fas fa-star text-yellow-400 text-sm"></i>
                                            @else
                                                <i class="far fa-star text-gray-300 text-sm"></i>
                                            @endif
                                        @endfor
                                        <span class="ml-2 text-sm text-gray-600">{{ $comment->rating }}.0</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Button -->
                            @if (Auth::guard('customer')->user()->is_admin)
                            <button type="button" class="text-red-500 hover:text-red-700" wire:click="deleteComment({{ $comment->id }})">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            @endif
                        </div>
                        
                        <!-- Comment Content -->
                        @if($comment->comment)
                            <div class="mt-4 text-gray-700 bg-gray-50 rounded-lg p-4">
                                {{ $comment->comment }}
                            </div>
                        @else
                            <div class="mt-4 text-gray-500 italic">
                                No comment provided
                            </div>
                        @endif
                        
                        <!-- Date -->
                        <div class="mt-4 text-sm text-gray-500">
                            {{ $comment->created_at->format('M d, Y') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Contact Us --}}
    <x-layouts.jumbotron>
        <h2 class="text-gray-900 text-4xl md:text-5xl font-bold tracking-tight mb-4">
            Have Questions? Get in Touch.
        </h2>
        <p class="max-w-2xl mx-auto text-center text-lg text-gray-600 mb-8">
            Our team is here to help. Whether it's about a product, your order, or our services — don’t hesitate to reach out.
        </p>
        <a href="/" target="_blank" class="inline-flex items-center justify-center px-6 py-3 text-base font-medium text-white bg-green-600 rounded-lg shadow-sm hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-300 transition">
            Contact Us
            <i class="fa-solid fa-paper-plane ms-2 ml-2"></i>
        </a>
    </x-layouts.jumbotron>

    {{-- Footer --}}
    <x-layouts.footer />

    {{-- Required Menu --}}
    <livewire:menu.required />
</main>