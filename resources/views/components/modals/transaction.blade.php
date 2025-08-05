<section id="transaction-details-{{ $transaction->id }}-modal" tabindex="-1"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4 sm:p-8">
    <div class="w-full max-w-2xl max-h-[95vh] overflow-y-auto bg-white rounded-2xl shadow-2xl">
        
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white px-6 py-4 rounded-t-2xl flex items-center justify-between border-b border-gray-100">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Transaction Details</h3>
                <p class="text-sm text-gray-500">Transaction #{{ $transaction->id }}</p>
            </div>
            <button class="close text-gray-400 hover:text-gray-500 transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="px-6 py-4 space-y-6">

            <div class="text-sm text-gray-700 text-center sm:text-left">
                <div class="bg-gray-50 rounded-xl px-4 py-4 shadow-sm space-y-4">
                    
                    <!-- Payment Method & Total Paid -->
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4">
                        
                        <!-- Left: Payment Method & Status -->
                        <div class="flex flex-col items-center sm:items-start space-y-2">
                            <div class="flex items-center gap-2">
                                <div class="w-9 h-9 bg-white rounded-lg border border-gray-200 flex items-center justify-center">
                                    <i class="fas fa-credit-card text-gray-500"></i>
                                </div>
                                <p class="font-medium text-gray-900">
                                    {{ $transaction->method === 'credit' ? 'Credit Card' : 'Cash' }}
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                @if($transaction->status === 'paid') bg-green-100 text-green-800
                                @elseif($transaction->status === 'completed') bg-yellow-100 text-yellow-800
                                @elseif($transaction->status === 'rejected') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                <i class="fas fa-circle text-[6px] mr-2"></i>
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
            
                        <!-- Right: Amount -->
                        <div class="flex flex-col items-center sm:items-end space-y-1 sm:space-y-2">
                            <div>
                                <p class="text-xs text-gray-500">Total Paid</p>
                                <p class="text-base font-semibold text-gray-900">
                                    €{{ number_format($transaction->total, 2) }}
                                </p>
                            </div>
                            <!-- Date -->
                            <div class="text-xs text-gray-500 text-center sm:text-right leading-snug">
                                {{ $transaction->created_at->format('M d, Y \a\t h:i A') }}
                            </div>
                        </div>
            
                    </div>
            
                </div>
            </div>     

            <!-- Section: Customer Info -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Customer Information</h4>
                <div class="space-y-1 text-sm text-gray-700">
                    <p><span class="text-gray-500">Name:</span> {{ $transaction->customer->name }}</p>
                    <p><span class="text-gray-500">Email:</span> {{ $transaction->customer->email }}</p>
                    <p><span class="text-gray-500">Phone:</span> {{ $transaction->customer->phone }}</p>
                </div>
            </div>

            <!-- Section: Product Info -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Product Information</h4>
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                        @if(isset($transaction->productLive->image))
                            <img src="/storage/{{ $transaction->productLive->image }}" alt="Product Image"
                                class="w-full h-full object-cover rounded-md">
                        @else
                            <i class="fas fa-box text-gray-500"></i>
                        @endif
                    </div>
                    <div class="flex-1 space-y-1 text-sm text-gray-700">
                        <p class="font-medium text-gray-900">{{ $transaction->product->name }}</p>
                        <p><span class="text-gray-500">Quantity:</span> {{ $transaction->quantity }}</p>
                        <p><span class="text-gray-500">Size:</span> {{ $transaction->size }}</p>
                        <p><span class="text-gray-500">Unit Price:</span> €{{ number_format($transaction->total / max($transaction->quantity, 1), 2) }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
