<x-slot:title>
    Profile | Taras Store
</x-slot>

<main>
    {{-- Navigation & Notification --}}
    <livewire:app.navigation />  

    {{-- Banner --}}
    <x-layouts.banner 
        icon="fas fa-user-circle" title="Your Profile"
        description="Manage your account details, preferences, and personal information all in one place." />

    {{-- Profile Content --}}
    <div class="max-w-screen-3xl mx-auto px-6 lg:px-12 my-12">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
            <!-- Profile Image -->
            <div class="flex flex-col items-center lg:items-start">
                <div class="relative group">
                    <div class="absolute -inset-1.5 bg-gradient-to-br from-emerald-100 to-green-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:scale-105"></div>
                    
                    <div class="relative overflow-hidden rounded-xl shadow-md z-10 bg-white p-1">
                        @if ($user->avatar)
                        <img src="/storage/{{ $user->avatar }}" alt="Profile Avatar" 
                            class="w-48 h-48 rounded-lg object-cover">
                        @else
                        <div class="w-48 h-48 rounded-lg bg-gray-100 flex items-center justify-center">
                            <i class="fas fa-user-circle text-7xl text-emerald-400/80"></i>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="flex-1">
                <div class="space-y-8">
                    <!-- User Info Section -->
                    <div class="space-y-5">
                        <!-- Name -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 pt-0.5 text-emerald-500">
                                <i class="fas fa-user-circle text-base"></i>
                            </div>
                            <div class="ml-4 pb-3 flex-1">
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Full Name</h3>
                                <p class="text-lg font-normal text-gray-800 mt-1">{{ $user->name }}</p>
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 pt-0.5 text-emerald-500">
                                <i class="fas fa-envelope text-base"></i>
                            </div>
                            <div class="ml-4 pb-3 flex-1">
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Email Address</h3>
                                <p class="text-lg font-normal text-gray-800 mt-1">{{ $user->email }}</p>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 pt-0.5 text-emerald-500">
                                <i class="fas fa-mobile-alt text-base"></i>
                            </div>
                            <div class="ml-4 pb-3 flex-1">
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Phone Number</h3>
                                <p class="text-lg font-normal text-gray-800 mt-1">{{ $user->phone ?? '-'}}</p>
                            </div>
                        </div>
                        
                        <!-- Address -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 pt-0.5 text-emerald-500">
                                <i class="fas fa-map-marker-alt text-base"></i>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Address</h3>
                                <p class="text-lg font-normal text-gray-800 mt-1">{{ $user->address ?? '-'}}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="pt-4 border-t border-gray-100">
                        <div class="flex flex-wrap gap-3">
                            <button data-toggle="edit-modal" class="flex items-center px-4 py-2 bg-white text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 border border-gray-200 text-sm font-medium">
                                <i class="fas fa-user-edit mr-2 text-sm"></i> Edit Profile
                            </button>
                            <button data-toggle="change-password-modal" class="flex items-center px-4 py-2 bg-white text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 border border-gray-200 text-sm font-medium">
                                <i class="fas fa-key mr-2 text-sm"></i> Change Password
                            </button>
                            <button data-toggle="delete-modal" class="flex items-center px-4 py-2 bg-white text-red-600 rounded-lg hover:bg-red-50 transition-colors duration-200 border border-red-200 text-sm font-medium">
                                <i class="fas fa-trash-alt mr-2 text-sm"></i> Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div id="edit-modal" tabindex="-1" wire:ignore.self class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="w-full max-w-3xl p-4">
            <div class="bg-white rounded-xl shadow-lg">
                <div class="p-4 md:p-5 border-b border-gray-200 rounded-t-xl">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold text-gray-900">Edit Your Profile</h3>
                        <button type="button" class="close text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 flex items-center justify-center">
                            <i class="fas fa-times text-sm"></i>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        Update your personal information to keep your account up to date. Make sure your email and phone number are accurate.
                    </p>
                </div>
                       
                <div class="p-4 md:p-5">
                    <form wire:submit.prevent="update" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="md:col-span-2">
                            <label for="avatar" class="block mb-2 text-sm font-medium text-gray-900">Profile Image</label>
                            <div class="flex items-center gap-4">
                                @if ($user->avatar)
                                    <div class="relative">
                                        <img src="/storage/{{ $user->avatar }}" alt="Current" class="w-16 h-16 rounded-full object-cover">
                                        <button type="button"
                                            wire:click="removeAvatar"
                                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                @else
                                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                                        <i class="fas fa-user text-xl"></i>
                                    </div>
                                @endif
                        
                                <input type="file" wire:model="avatar" id="avatar" accept="image/*"
                                    class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100"/>
                            </div>
                        
                            @error('avatar') 
                                <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>                                            
  
                        <div class="relative">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Name</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" wire:model.blur="name" id="name" placeholder="John Doe" required
                                    class="pl-10 pr-4 py-2.5 w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-200 focus:outline-none"/>
                            </div>
                            @error('name') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                      
                        <div class="relative">
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" wire:model.blur="email" id="email" placeholder="name@example.com" required
                                    class="pl-10 pr-4 py-2.5 w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-200 focus:outline-none"/>
                            </div>
                            @error('email') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                      
                        <div class="relative">
                            <label for="phone" class="block mb-2 text-sm font-medium text-gray-900">Phone</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input type="tel" wire:model.blur="phone" id="phone" placeholder="+1 555 123 4567" required
                                    class="pl-10 pr-4 py-2.5 w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-200 focus:outline-none"/>
                            </div>
                            @error('phone') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                      
                        <div class="relative">
                            <label for="address" class="block mb-2 text-sm font-medium text-gray-900">Address</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                    <i class="fas fa-location-dot"></i>
                                </span>
                                <input type="text" wire:model.blur="address" id="address" placeholder="123 Main St, City, Country" required
                                    class="pl-10 pr-4 py-2.5 w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-200 focus:outline-none"/>
                            </div>
                            @error('address') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                      
                        <div class="md:col-span-2 mt-4">
                            <button type="submit"
                                class="w-full text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                Save Changes
                            </button>
                        </div>
                    </form>  
                </div>
            </div>
        </div>
    </div>
    
    {{-- Change Password Modal --}}
    <div id="change-password-modal" tabindex="-1" wire:ignore.self class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="w-full max-w-md p-4">
            <div class="bg-white rounded-xl shadow-lg">
                <div class="p-4 md:p-5 border-b border-gray-200 rounded-t-xl">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold text-gray-900">Change Password</h3>

                        <button type="button" class="close text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 flex items-center justify-center">
                            <i class="fas fa-times text-sm"></i>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>

                    <p class="mt-1 text-sm text-gray-500">Make sure your new password is strong and something you haven't used before.</p>
                </div>
        
                <div class="p-4 md:p-5">
                    <form wire:submit.prevent="changePassword" class="space-y-4">
                        <div class="relative">
                            <label for="current_password" class="block mb-2 text-sm font-medium text-gray-900">Current Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" wire:model.blur="current_password" id="current_password" placeholder="••••••••" required
                                    class="pl-10 pr-4 py-2.5 w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-200 focus:outline-none" />
                            </div>
                            @error('current_password') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
        
                        <div class="relative">
                            <label for="password" class="block mb-2 text-sm font-medium text-gray-900">New Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input type="password" wire:model.blur="password" id="password" placeholder="••••••••" required
                                    class="pl-10 pr-4 py-2.5 w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-200 focus:outline-none" />
                            </div>
                            @error('password') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
            
                        <div class="relative">
                            <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-900">Confirm New Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                <input type="password" wire:model.blur="password_confirmation" id="password_confirmation" placeholder="••••••••" required
                                    class="pl-10 pr-4 py-2.5 w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-200 focus:outline-none" />
                            </div>
                            @error('password_confirmation') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
            
                        <button type="submit"
                            class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
      
    {{-- Delete Modal --}}
    <div id="delete-modal" tabindex="-1" wire:ignore.self class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <div class="relative bg-white rounded-xl shadow-lg">
                <div class="flex items-center justify-between p-4 md:p-5 border-b border-gray-200 rounded-t-lg">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Delete Your Account
                    </h3>
                    <button type="button" class="close text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm h-8 w-8 flex items-center justify-center">
                        <i class="fas fa-xmark w-4 h-4" aria-hidden="true"></i>
                        <span class="sr-only">Close</span>
                    </button>
                </div>
        
                <div class="p-4 md:p-5 space-y-4 max-h-[60vh] overflow-y-auto">
                    <p class="text-gray-700 text-sm">
                        Are you sure you want to delete your account? This action is <strong class="text-red-600">permanent</strong> and cannot be undone.
                    </p>
                    <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                        <li>Your access to the platform will be revoked immediately.</li>
                        <li>Any associated content or settings will be deleted.</li>
                    </ul>
                </div>
        
                <div class="flex justify-end gap-3 p-4 md:p-5 border-t border-gray-200 rounded-b-lg">
                    <button type="button" class="close px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                        Cancel
                    </button>
                    <button wire:click="delete" type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg">
                        Yes, Delete My Account
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <x-layouts.footer />
</main>