<section id="order-modal" tabindex="-1" wire:ignore.self wire:click.self="close"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-8">
    <div class="w-full max-w-3xl max-h-[95vh] overflow-y-auto p-6 bg-white rounded-2xl shadow-2xl">
        @if ($product)
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Order Product</h2>
        </div>

        <!-- Main Content -->
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Product Image (Left) -->
            <div class="w-full md:w-2/5">
                <img 
                    src="/storage/{{ $product->image }}" alt="{{ $product->name }} image"
                    class="w-full h-auto max-h-80 object-contain rounded-xl shadow-sm" />
            </div>

            <!-- Product Details (Right) -->
            <div class="w-full md:w-3/5">
                <!-- Product Info -->
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-gray-800">{{ $product->name }}</h3>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-lg font-semibold text-gray-900">€{{ $price }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-3">
                        {{ $product->description }}
                    </p>
                </div>

                <!-- Size & Quantity -->
                <div class="mb-6">
                    <!-- Size Selector -->
                    <div class="mb-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Select Size</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($product->sizes as $s)
                            <button wire:click="setSize('{{ $s->size }}')" @disabled($s->unit == 0)
                                class="px-4 py-2 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-400 focus:outline-none transition
                                disabled:bg-gray-200 disabled:text-gray-500 disabled:border-gray-200 disabled:cursor-not-allowed disabled:hover:border-gray-200 disabled:hover:text-gray-500 
                                {{ $size == $s->size ? 'bg-gray-800 text-white hover:bg-gray-700' : 'hover:border-gray-800 hover:text-gray-900'}}">
                                {{ $s->size }}
                            </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Quantity Selector -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Quantity</h4>
                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-full max-w-[140px]">
                            <button type="button" wire:click="decreaseQuantity"
                                class="w-10 h-10 text-gray-700 hover:bg-gray-100 text-lg transition">−</button>
                            <input type="number" wire:model="quantity" min="1" readonly
                                class="w-full text-center text-sm bg-white text-gray-800 border-0 focus:ring-0"
                                style="-moz-appearance: textfield;" />
                            <button type="button" wire:click="increaseQuantity"
                                class="w-10 h-10 text-gray-700 hover:bg-gray-100 text-lg transition">+</button>
                        </div>
                    </div>
                </div>

                <!-- Total Price -->
                <div class="mb-6 p-3 bg-gray-50 rounded-lg">
                    <div class="flex justify-between items-center">
                        <span class="text-base font-medium text-gray-700">Total:</span>
                        <span class="text-lg font-bold text-green-600">€{{ $total }}</span>
                    </div>
                </div>

                <!-- Add to Cart Button -->
                <div class="pt-4 border-t border-gray-200">
                    <button wire:click="addToCart"
                        @disabled(!$size || !$quantity)
                        class="w-full py-3 rounded-lg font-semibold text-white bg-green-600 hover:bg-green-700 focus:ring-2 focus:ring-green-400 focus:outline-none transition duration-300
                            disabled:bg-green-300 disabled:text-white disabled:cursor-not-allowed disabled:hover:bg-green-300">
                        <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                    </button>
                </div>
            </div>
        </div> 
        @else
        <div class="flex flex-col items-center justify-center h-96 text-center text-gray-500">
            <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-green-500 mb-4"></div>
            <h3 class="text-xl font-semibold mb-2">Loading Product Details</h3>
            <p class="text-sm text-gray-400 max-w-md">
                Please be patient while we retrieve the product information.
            </p>
        </div>
        @endif
    </div>
</section>