<section id="register-modal" tabindex="-1" wire:ignore.self class="fixed hidden inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="w-full max-w-xl p-4">
        <!-- Modal content -->
        <div class="bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-xl font-semibold text-gray-900">
                    Create your account
                </h3>
                <button type="button"
                        class="close text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i class="fas fa-times text-sm"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">
                <form class="space-y-4" wire:submit.prevent="save">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Your name</label>
                        <input type="text" wire:model.blur="name" id="name" placeholder="John Doe" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-200 block w-full p-2.5"/>
                        @error('name')
                            <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Email -->
                    <div>
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Your email</label>
                        <input type="email" wire:model.blur="email" id="email" placeholder="name@company.com" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-200 block w-full p-2.5"/>
                        @error('email')
                            <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Password & Confirm Password side by side -->
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password</label>
                            <input type="password" wire:model.blur="password" id="password" placeholder="••••••••" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-200 block w-full p-2.5"/>
                            @error('password')
                                <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="w-1/2">
                            <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-900">Password Confirmation</label>
                            <input type="password" wire:model.blur="password_confirmation" id="password_confirmation" placeholder="••••••••" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-200 block w-full p-2.5"/>
                            @error('password_confirmation')
                                <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Submit -->
                    <button type="submit" class="w-full text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Create account
                    </button>
                    <div class="text-sm font-medium text-gray-500">
                        Already have an account? <button data-switch="login-modal" class="inline text-blue-700 hover:underline">Sign in</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section> 