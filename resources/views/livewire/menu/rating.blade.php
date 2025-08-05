<section id="rating-modal" wire:ignore.self tabindex="-1" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4 sm:p-8">
    <div class="w-full max-w-2xl max-h-[95vh] overflow-y-auto bg-white rounded-2xl shadow-2xl">
        @if ($transaction)
        <div class="sticky top-0 bg-white px-6 py-4 rounded-t-2xl flex items-center justify-between border-b border-gray-100">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Rate Your Experience</h3>
                <p class="text-sm text-gray-500">Transaction #{{ $transaction->id }}</p>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="px-6 py-4 space-y-6">
            <div class="bg-gray-50 rounded-xl px-4 py-4 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                        @if(isset($transaction->productLive->image))
                            <img src="/storage/{{ $transaction->productLive->image }}" alt="Product Image"
                                class="w-full h-full object-cover rounded-md">
                        @else
                            <i class="fas fa-box text-gray-500"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">{{ $transaction->product->name ?? $transaction->productMirror->name ?? 'Unknown Product' }}</p>
                        <p class="text-sm text-gray-500">Quantity: {{ $transaction->quantity }}</p>
                    </div>
                </div>
            </div>

            <form class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm" wire:submit.prevent="save">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">How was your experience?</h4>
            
                <div class="mb-6">
                    <p class="text-sm text-gray-600 mb-3">Tap to rate:</p>
                    <div class="flex justify-center space-x-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button" wire:click="changeRating({{ $i }})"
                                class="text-3xl {{ $rating >= $i ? 'text-yellow-400' : 'text-gray-300 hover:text-yellow-400' }} transition-colors duration-300">
                                <i class="fas fa-star"></i>
                            </button>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Review Text -->
                <div class="mb-4">
                    <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">
                        Share your feedback (optional)
                    </label>
                    <textarea id="comment" name="comment" wire:model.blur="comment" rows="3"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="What did you like or dislike?"></textarea>
                    @error('comment')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>


                <!-- Submit Button -->
                <button type="submit" @disabled(!$rating)
                    class="mt-2 w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 px-4 rounded-lg transition duration-200 
                        disabled:bg-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed disabled:hover:bg-gray-300">
                    {{ $hasRating ? 'Change Rating' : 'Submit Rating' }} 
                </button>
            </form>

            <!-- Transaction Info -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Transaction Details</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Date</p>
                        <p class="text-gray-900">{{ $transaction->created_at->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Amount</p>
                        <p class="text-gray-900">€{{ number_format($transaction->total, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="text-gray-900">{{ ucfirst($transaction->status) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Method</p>
                        <p class="text-gray-900">{{ $transaction->method === 'credit' ? 'Credit Card' : 'Cash' }}</p>
                    </div>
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