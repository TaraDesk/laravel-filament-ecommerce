<div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden text-sm text-gray-700">
    <!-- Header -->
    <div class="p-5 pb-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-base font-semibold text-gray-800">Payment Summary</h3>
                <p class="text-xs text-gray-500 mt-0.5">Transaction #{{ $transaction->id }}</p>
            </div>
            <div>
                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-xs font-semibold 
                    @if($transaction->status === 'paid') bg-green-50 text-green-600 
                    @elseif($transaction->status === 'completed') bg-yellow-50 text-yellow-600 
                    @elseif($transaction->status === 'rejected') bg-red-50 text-red-600 
                    @else bg-gray-50 text-gray-500 @endif">
                    <i class="fas fa-circle text-[6px] mr-1.5"></i>
                    {{ ucfirst($transaction->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Body -->
    <div class="px-5 pb-5 space-y-6">
        <!-- Product Info -->
        <div class="bg-gray-50 rounded-md p-4">
            <p class="text-sm font-semibold text-gray-800 mb-3">Product Info</p>
            <div class="flex justify-between items-start">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-md bg-white border border-gray-200 flex items-center justify-center overflow-hidden mr-4">
                        @if(isset($transaction->productLive->image))
                            <img src="/storage/{{ $transaction->productLive->image }}" alt="Product Image" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-box text-gray-400 text-sm"></i>
                        @endif
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">
                            {{ $transaction->product->name ?? $transaction->productMirror->name ?? 'Unknown Product' }}
                        </p>
                        <p class="text-xs text-gray-500 mt-0.5">Quantity: {{ $transaction->quantity }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500">Unit Price</p>
                    <p class="font-medium text-gray-900">€{{ number_format($transaction->total / max($transaction->quantity, 1), 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Payment Method + Amount Paid -->
        <div class="bg-gray-50 rounded-md p-4">
            <p class="text-sm font-semibold text-gray-800 mb-3">Payment Details</p>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-md bg-white border border-gray-200 flex items-center justify-center mr-4">
                        <i class="fas fa-credit-card text-gray-400 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-gray-900">
                            {{ $transaction->method === 'credit' ? 'Credit Card' : 'Cash' }}
                        </p>
                        <p class="text-xs text-gray-500 mt-0.5">Payment Method</p>
                    </div>
                </div>

                <div class="text-right">
                    <p class="text-xs text-gray-500">Amount Paid</p>
                    <p class="text-lg font-bold text-green-600">€{{ number_format($transaction->total, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="text-center pt-2 space-y-3">
            <p class="text-xs text-gray-400 mb-2">Completed on {{ $transaction->created_at->format('M d, Y') }}</p>
            
            <!-- View Receipt Button -->
            <button data-toggle="transaction-details-{{ $transaction->id }}-modal"
                class="cursor-pointer w-full flex items-center justify-center gap-2 p-4 rounded-md bg-gray-50 hover:bg-gray-100 text-gray-700 text-md font-medium transition">
                <i class="fas fa-receipt text-md"></i>
                View Detailed Receipt
            </button>

            <!-- Rating Button -->
            <button @disabled($transaction->status != 'completed') data-toggle="rating-modal" wire:click="sendTransactionProduct"
                class="cursor-pointer w-full flex items-center justify-center gap-2 p-4 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-600 text-md font-medium transition disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-400">
                <i class="fas fa-star text-md"></i>
                @if ($transaction->rating)
                    Change This Rating
                @elseif ($transaction->status == 'completed')
                    Rate This Transaction
                @else
                    Rating Unavailable
                @endif
            </button>
        </div>
    </div>
</div>
