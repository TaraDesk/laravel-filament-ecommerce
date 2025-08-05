<header class="sticky top-0 z-50">
    {{-- Navigation Bar --}}
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-screen-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center p-3">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/home" wire:navigate title="Home">
                        <img src="/images/logo.webp" class="h-8" alt="Taras Logo" />
                    </a>
                </div>
    
                <!-- Search -->
                <div class="flex-1 md:max-w-md lg:max-w-xl mx-4 hidden md:block">
                    <form class="relative" wire:submit.prevent="search">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input wire:model.blur="query" type="text"
                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-full bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            placeholder="Search">
                        <button type="submit" class="hidden"></button>
                    </form>
                </div>
    
                <!-- Desktop Icons -->
                <div class="hidden md:flex items-center space-x-4">
                    <button data-toggle="notification-modal" title="Notification" class="cursor-pointer text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium" aria-label="Notifications">
                        <i class="fa-solid fa-bell w-4 h-4"></i>
                    </button>
    
                    <a href="/carts" wire:navigate title="Shopping Cart" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium" aria-label="Cart">
                        <i class="fa-solid fa-shopping-cart w-4 h-4"></i>
                    </a>
    
                    <!-- User Dropdown -->
                    <div class="relative">
                        <button id="user-menu-button" class="cursor-pointer flex items-center space-x-2 focus:outline-none"
                            aria-haspopup="true" aria-expanded="false">
                            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                @if ($customer->avatar)
                                    <img src="/storage/{{ $customer->avatar }}" alt="Profile Image"
                                        class="w-full h-full object-cover rounded-full" />
                                @else
                                    <i class="fas fa-user text-green-600 text-sm"></i>
                                @endif
                            </div>
                            <span class="hidden md:inline-block text-sm font-medium text-gray-700">
                                {{ $customer->name }}
                            </span>
                            <i class="fas fa-chevron-down hidden md:inline-block text-gray-500 text-sm"></i>
                        </button>
    
                        <!-- Dropdown Menu -->
                        <div id="user-menu" class="hidden absolute right-0 mt-4 w-56 bg-white rounded-md shadow-lg py-2 z-10 border border-gray-200 space-y-1 text-sm">
                            <a href="/profile" wire:navigate class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 transition rounded-md">
                                <i class="fa-solid fa-user w-4 h-4 mr-3 text-gray-500"></i>
                                <span>Profile</span>
                            </a>
                            <a href="/wishlists" wire:navigate class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 transition rounded-md">
                                <i class="fa-solid fa-heart w-4 h-4 mr-3 text-gray-500"></i>
                                <span>Wishlists</span>
                            </a>
                            <a href="/transactions" wire:navigate class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 transition rounded-md">
                                <i class="fa-solid fa-money-bill w-4 h-4 mr-3 text-gray-500"></i>
                                <span>Transactions</span>
                            </a>

                            <div class="border-t border-gray-200 my-2"></div>

                            <button type="button" wire:click="logout"
                                class="cursor-pointer flex items-center w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 transition rounded-md">
                                <i class="fa-solid fa-right-from-bracket w-4 h-4 mr-3 text-red-500"></i>
                                <span class="text-red-500">Sign out</span>
                            </button>
                        </div>

                    </div>
                </div>
    
                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="cursor-pointer text-gray-500 hover:text-gray-900 focus:outline-none" aria-label="Toggle menu">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden absolute top-16 left-0 w-full bg-white border-t border-gray-200 shadow-lg z-40">
            <div class="px-4 pt-4 pb-6 space-y-6">
                <!-- Search Section -->
                <div>
                    <form class="relative" wire:submit.prevent="search">
                        <input type="text" wire:model.blur="query"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-sm"
                            placeholder="Search">
                        <button type="submit" class="hidden"></button>
                    </form>
                </div>
            
                <!-- Profile Section -->
                <div>
                    <h3 class="text-xs font-semibold text-gray-400 uppercase mb-2">Account</h3>
                    <a href="/profile" wire:navigate class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">Profile</a>
                    <button data-toggle="notification-modal" class="block w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">Notifications</button>
                </div>
            
                <!-- Shopping Section -->
                <div>
                    <h3 class="text-xs font-semibold text-gray-400 uppercase mb-2">Shopping</h3>
                    <a href="/carts" wire:navigate class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">Cart</a>
                    <a href="/wishlists" wire:navigate class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">Wishlists</a>
                    <a href="/transactions" wire:navigate class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">Transactions</a>
                </div>
            
                <!-- Action Section -->
                <div class="pt-2 border-t border-gray-200">
                    <button wire:click="logout"
                        class="cursor-pointer block w-full text-left px-3 py-2 text-sm font-medium text-red-500 hover:bg-red-100 hover:text-red-600 rounded-md">
                        Sign out
                    </button>
                </div>
            </div>            
        </div>
    </nav>

    {{-- Notification Modal --}}
    <div id="notification-modal" tabindex="-1" wire:ignore.self class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="relative p-4 w-full max-w-lg max-h-full">
            <div class="relative bg-white rounded-xl shadow-lg">
                <div class="flex items-center justify-between p-4 md:p-5 border-b border-gray-200 rounded-t-lg">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Notification
                    </h3>
                    <button type="button" class="close text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm h-8 w-8 flex items-center justify-center">
                        <i class="fas fa-xmark w-4 h-4" aria-hidden="true"></i>
                        <span class="sr-only">Close</span>
                    </button>                    
                </div>
    
                <div class="p-4 md:p-5 space-y-4 max-h-[60vh] overflow-y-auto">
                    @if ($messages->isNotEmpty())
                        @foreach ($messages as $n)
                        <div class="flex items-start justify-between border border-gray-100 rounded-md p-3 hover:bg-gray-50 transition gap-4">
                            <div class="flex space-x-3">
                                <i class="fas fa-info-circle text-gray-300 mt-1"></i>
                                <div>
                                    <p class="text-sm font-medium">{{ $n->message }}</p>
                                    <time class="block text-xs mt-0.5">{{ $n->created_at->diffForHumans() }}</time>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                    <div class="flex items-start justify-between border border-dashed border-gray-200 rounded-md p-3 bg-gray-50 text-gray-400">
                        <div class="flex space-x-3">
                            <i class="fas fa-bell-slash text-gray-300 mt-1"></i>
                            <div>
                                <p class="text-sm font-medium">There are no notifications.</p>
                                <time class="block text-xs mt-0.5">—</time>
                            </div>
                        </div>
                    </div>                    
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>
