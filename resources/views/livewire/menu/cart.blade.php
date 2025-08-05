<div class="flex flex-col sm:flex-row bg-white border border-gray-200 rounded-xl shadow-sm transition-all duration-300 hover:shadow-md w-full overflow-hidden">
    <!-- Image Section -->
    <div class="relative w-full sm:w-48 flex items-center justify-center p-4 bg-gray-50">
        <img src="/storage/{{ $cart->product->image }}" alt="{{ $cart->product->name }}"
            class="rounded-lg object-contain w-full h-32 transition-transform duration-300 hover:scale-105">
    </div>

    <!-- Content Section -->
    <div class="flex flex-col justify-between p-5 w-full">
        <!-- Product Info + Total -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <!-- Left: Product Info -->
            <div class="space-y-3">
                <h3 class="text-base font-semibold text-gray-900 line-clamp-2">
                    {{ $cart->product->name }}
                </h3>
                <div class="flex flex-wrap gap-x-4 gap-y-2 text-sm text-gray-600">
                    <div class="flex items-center">
                        <i class="fas fa-ruler-vertical text-xs text-gray-400 mr-1.5"></i>
                        <span>Size: <span class="font-medium text-gray-800">{{ $cart->size }}</span></span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-tag text-xs text-gray-400 mr-1.5"></i>
                        <span>Price: <span class="font-medium text-gray-800">€{{ $price }}</span></span>
                    </div>
                </div>
            </div>

            <!-- Right: Total Price -->
            <div class="text-right sm:text-left min-w-[100px] flex flex-col justify-center">
                <p class="text-xs font-medium text-gray-500">TOTAL</p>
                <p class="text-lg font-bold text-green-600">€{{ $total }}</p>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="mt-5 pt-4 border-t border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <!-- Quantity Selector -->
                <div class="flex items-center">
                    <span class="text-xs font-medium text-gray-500 mr-3 hidden xs:block">QTY:</span>
                    <div class="inline-flex items-center rounded-lg border border-gray-300 overflow-hidden">
                        <button wire:click="decreaseQuantity"
                            class="w-8 h-8 text-gray-600 hover:bg-gray-100 transition duration-150">
                            <i class="fas fa-minus text-xs"></i>
                        </button>
                        <input type="number" wire:model="quantity" readonly min="1" style="-moz-appearance: textfield;"
                            class="w-12 text-center text-sm text-gray-800 border-none bg-transparent focus:outline-none">
                        <button wire:click="increaseQuantity"
                            class="w-8 h-8 text-gray-600 hover:bg-gray-100 transition duration-150">
                            <i class="fas fa-plus text-xs"></i>
                        </button>
                    </div>
                </div>
            
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-2">
                    <button wire:click="remove" 
                        class="w-full sm:w-auto px-3 py-2 flex items-center justify-center sm:justify-start text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200 text-sm font-medium">
                        <i class="fas fa-trash-alt mr-1.5 text-xs"></i>
                        <span>Remove</span>
                    </button>
            
                    <button data-toggle="payment-modal" wire:click="checkout" @disabled(!$available)
                        class="w-full sm:w-auto px-4 py-2 flex items-center justify-center sm:justify-start text-sm font-medium text-white rounded-lg transition-all
                        {{ $available ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-300 cursor-not-allowed' }}
                        focus:ring-2 focus:ring-green-500 focus:ring-offset-1">
                        <i class="fas {{ $available ? 'fa-credit-card' : 'fa-ban' }} mr-2 text-xs"></i>
                        <span>{{ $available ? 'Checkout' : 'Unavailable' }}</span>
                    </button>
                </div>
            </div>
            
        </div>
    </div>
</div>
