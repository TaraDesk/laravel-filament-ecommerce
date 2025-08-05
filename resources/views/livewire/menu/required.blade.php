<section>
    @if ($isOpen)
        <!-- Overlay -->
        <div wire:transition.opacity
            class="fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center transition-opacity duration-300"
            aria-modal="true"
            role="dialog"
        >
            <!-- Modal Container -->
            <div 
                class="relative w-full max-w-3xl max-h-[90vh] mx-auto p-4"
                x-data
                x-trap="true"
                x-on:keydown.escape.window="$wire.closeModal()"
            >
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden h-full flex flex-col">
                    <!-- Header -->
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-900">Complete Your Profile</h2>
                        <p class="text-xs text-gray-500 mt-1">To start ordering, please fill in your details.</p>
                        
                        <!-- User Info Display -->
                        <div class="mt-4 flex items-center gap-3 px-3 py-5 bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                <i class="fas fa-user text-indigo-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $user->name ?? 'User Name' }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email ?? 'user@example.com' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Container - Scrollable -->
                    <div class="flex-1 overflow-y-auto">
                        <form wire:submit.prevent="save" class="p-6 space-y-5">
                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400 text-sm"></i>
                                    </div>
                                    <input 
                                        type="tel" 
                                        id="phone" 
                                        wire:model="phone"
                                        class="w-full pl-10 px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                        placeholder="+1 (555) 123-4567"
                                    >
                                </div>
                                @error('phone') 
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> 
                                @enderror
                            </div>

                            <!-- Address -->
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1.5">Address</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-map-marker-alt text-gray-400 text-sm"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        id="address" 
                                        wire:model="address"
                                        class="w-full pl-10 px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                        placeholder="123 Main Street"
                                    >
                                </div>
                                @error('address') 
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> 
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end pt-4">
                                <button type="submit" class="px-4 py-2.5 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 flex items-center gap-2">
                                    <i class="fas fa-save"></i>
                                    Save & Continue
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</section>