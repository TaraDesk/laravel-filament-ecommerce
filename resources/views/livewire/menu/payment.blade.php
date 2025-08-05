<section id="payment-modal" tabindex="-1" wire:ignore.self wire:click.self="close"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="w-full max-w-3xl max-h-[95vh] overflow-y-auto bg-white rounded-xl shadow-xl">
        @if ($cart)
        <!-- Modal Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="text-xl font-semibold text-gray-900">Confirm Your Payment</h3>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Payment Instructions -->
            <div class="space-y-6">
                <p class="text-sm text-gray-600">
                    Upload your payment receipt to verify your order and expedite processing.
                </p>
        
                <div class="p-5 bg-gray-50 rounded-lg border border-gray-200 space-y-5">
                    <!-- Payment Icon -->
                    <div class="flex justify-center text-green-500 text-3xl">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
        
                    <!-- Instructions -->
                    <div class="text-sm text-gray-700 text-center font-medium">
                        Please transfer your payment to:
                    </div>
        
                    <!-- Bank Card -->
                    <div class="px-4 py-3 bg-white border border-green-200 rounded-lg text-center shadow-xs">
                        <div class="text-gray-900 font-bold text-lg tracking-wider">
                            1234 5678 9012 3456
                        </div>
                        <div class="text-xs text-gray-500 mt-1">Taras Boutique</div>
                        <div class="text-xs text-gray-500 mt-2">Bank Name: Example Bank</div>
                    </div>

                    <div class="p-3 bg-amber-50 border border-amber-100 rounded-lg text-sm text-amber-800 flex items-center">
                        <i class="fas fa-shield-alt mr-2"></i>
                        <p>For security, all payments are manually verified by our team.</p>
                    </div>
                </div>
        
                <!-- Help Text -->
                <div class="flex items-start text-xs text-gray-500">
                    <i class="fas fa-info-circle text-gray-400 mr-2 mt-0.5"></i>
                    <span>Immediate payment confirmation helps us reserve your items before they sell out.</span>
                </div>
            </div>
        
            <!-- Order Details & Upload -->
            <div class="flex flex-col space-y-6">
                <!-- Order Summary -->
                <div class="space-y-4 p-5 bg-gray-50 rounded-lg border border-gray-200">
                    <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Order Summary</h4>
                    <div class="text-sm text-gray-600 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Product:</span>
                            <span class="font-medium text-gray-800">{{ $cart->product->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Size:</span>
                            <span class="font-medium text-gray-800">{{ $cart->size }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Quantity:</span>
                            <span class="font-medium text-gray-800">{{ $cart->quantity }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-gray-200">
                            <span class="text-gray-500">Total Amount:</span>
                            <span class="font-bold text-green-600">€{{ $total }}</span>
                        </div>
                    </div>

                    @if(!$available)
                    <div class="mt-3 p-2 bg-red-50 rounded text-xs text-red-600 flex items-start">
                        <i class="fas fa-exclamation-triangle mr-2 mt-0.5"></i>
                        <span>Low stock - please complete payment immediately to secure your order</span>
                    </div>
                    @endif
                </div>
            
                <!-- Payment Upload -->
                <form class="space-y-5" wire:submit.prevent="sendPayment">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload Payment Receipt</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col w-full min-h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-gray-400 transition-all duration-200 overflow-hidden">
                                <div class="flex flex-col items-center justify-center p-5 w-full h-full">
                                    @if ($nota)
                                        <!-- Image Preview -->
                                        <div class="relative w-full h-full flex items-center justify-center">
                                            <img src="{{ $nota->temporaryUrl() }}" 
                                                 class="max-h-64 object-contain rounded-lg border border-gray-200">
                                            <div class="absolute inset-0 bg-black/10 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                                                <span class="bg-white/90 text-gray-800 px-3 py-1 rounded-full text-xs font-medium shadow-sm">
                                                    <i class="fas fa-sync-alt mr-1"></i> Change Image
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Upload Prompt -->
                                        <div class="text-center space-y-2">
                                            <div class="inline-flex items-center justify-center bg-gray-100 rounded-full p-4 mb-2">
                                                <i class="fas fa-cloud-upload-alt text-2xl text-gray-500"></i>
                                            </div>
                                            <p class="text-sm text-gray-600">
                                                <span class="font-medium text-gray-800">Upload payment receipt</span>
                                            </p>
                                            <p class="text-xs text-gray-400 mt-2">
                                                Supported: JPEG, PNG (Max 5MB)
                                            </p>
                                        </div>
                                    @endif
                                </div>
                                <input type="file" accept="image/*" wire:model="nota" name="nota" class="hidden" />
                            </label>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" wire:loading.attr="disabled" 
                        class="w-full flex items-center justify-center gap-2 py-3 px-4
                               text-white text-sm font-semibold rounded-lg transition
                               bg-green-600 hover:bg-green-700 focus:ring-2 focus:ring-green-500
                               disabled:bg-gray-300 disabled:cursor-not-allowed"
                        @disabled(!$nota)>
                        <i class="fas fa-paper-plane"></i> Submit Payment Proof
                    </button> 
                </form>                 
            </div>
        </div>
        @else
        <!-- Loading State -->
        <div class="flex flex-col items-center justify-center h-96 text-center text-gray-500">
            <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-green-500 mb-4"></div>
            <h3 class="text-xl font-semibold mb-2">Loading Order Details</h3>
            <p class="text-sm text-gray-400 max-w-md">
                We're preparing your payment information...
            </p>
        </div>
        @endif
    </div>
</section>