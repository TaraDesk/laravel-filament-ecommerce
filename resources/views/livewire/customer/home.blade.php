<x-slot:title>
    Home | Taras Store
</x-slot>

<main>
    {{-- Navigation & Notification --}}
    <livewire:app.navigation />

    {{-- CTA --}}
    <x-layouts.jumbotron>
        <h2 class="text-gray-900 text-4xl md:text-5xl font-bold tracking-tight mb-4">
            Discover Refined Boutique Fashion
        </h2>
        <p class="max-w-2xl mx-auto text-center text-lg text-gray-600 mb-8">
            Explore a curated collection of clothing, pants, and fashion pieces designed to elevate your everyday style. Effortless shopping, timeless looks.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="#popular"
               class="inline-flex items-center justify-center px-6 py-3 text-base font-medium text-white bg-green-600 rounded-lg shadow-sm hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-300 transition">
                View Our Popular Products
            </a>
            <a href="/explore" wire:navigate
               class="inline-flex items-center justify-center px-6 py-3 text-base font-medium text-green-700 border border-green-600 rounded-lg hover:bg-green-50 focus:outline-none focus:ring-4 focus:ring-green-200 transition">
                Browse Collection
            </a>
        </div>
    </x-layouts.jumbotron>    
    
    {{-- Features --}}
    <section class="max-w-screen-3xl mx-auto mb-16 px-6 lg:px-12 py-12 grid gap-12 md:grid-cols-2 lg:grid-cols-4 text-center">
        <!-- Feature 1 -->
        <div class="flex flex-col items-center gap-4">
            <div class="text-green-600 text-4xl p-4 border-4 border-green-400 rounded-full hover:shadow-lg transition-all duration-300 ease-in-out">
                <i class="fas fa-gem"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900">Curated Quality</h3>
            <p class="text-gray-600 leading-relaxed text-base">
                Every piece is handpicked for its timeless elegance, refined detail, and lasting craftsmanship.
            </p>
        </div>
    
        <!-- Feature 2 -->
        <div class="flex flex-col items-center gap-4">
            <div class="text-green-600 text-4xl p-4 border-4 border-green-400 rounded-full hover:shadow-lg transition-all duration-300 ease-in-out">
                <i class="fas fa-seedling"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900">Eco-Conscious Materials</h3>
            <p class="text-gray-600 leading-relaxed text-base">
                We prioritize sustainable fabrics and eco-friendly packaging across every collection.
            </p>
        </div>
    
        <!-- Feature 3 -->
        <div class="flex flex-col items-center gap-4">
            <div class="text-green-600 text-4xl p-4 border-4 border-green-400 rounded-full hover:shadow-lg transition-all duration-300 ease-in-out">
                <i class="fas fa-lock"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900">Secure Shopping</h3>
            <p class="text-gray-600 leading-relaxed text-base">
                Enjoy peace of mind with safe checkout and complete privacy protection at every step.
            </p>
        </div>
    
        <!-- Feature 4 -->
        <div class="flex flex-col items-center gap-4">
            <div class="text-green-600 text-4xl p-4 border-4 border-green-400 rounded-full hover:shadow-lg transition-all duration-300 ease-in-out">
                <i class="fas fa-star"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900">Loved Worldwide</h3>
            <p class="text-gray-600 leading-relaxed text-base">
                Thousands trust Taras for its distinctive style, quality service, and personal approach.
            </p>
        </div>
    </section>    

    {{-- Popular --}}
    <x-layouts.containers heading="Best Sellers Everyone Loves" id="popular">
        @foreach ($populars as $product)
            <livewire:menu.product :product="$product" />
        @endforeach
    </x-layouts.containers>

    {{-- Latest --}}
    <x-layouts.containers heading="New Arrivals for Your Wardrobe">
        @foreach ($products as $product)
            <livewire:menu.product :product="$product" />
        @endforeach
        <div class="max-w-sm pattern border border-gray-200 rounded-lg shadow transition-transform duration-300 hover:shadow-md hover:-translate-y-1 flex items-center justify-center h-full min-h-[350px]">
            <a href="/explore" wire:navigate class="relative z-10 flex flex-col items-center justify-center text-center gap-3 px-6 py-8">
                <i class="fas fa-arrow-circle-right text-4xl text-green-600"></i>
                <h2 class="text-lg font-semibold text-green-800">See More Products</h2>
                <p class="text-sm text-green-600">Discover more interesting options</p>
                <span class="mt-2 inline-flex items-center gap-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 px-5 py-2.5 rounded-lg transition-colors duration-200">
                    <i class="fas fa-arrow-right"></i>
                    Explore All
                </span>
            </a>
        </div>
    </x-layouts.containers>

    {{-- Testimonials --}}
    <x-layouts.containers heading="What Our Customers Say">
        <div class="bg-white/70 backdrop-blur-sm border border-gray-200 rounded-xl p-6 shadow-md hover:shadow-lg transition">
            <div class="flex items-center gap-4 mb-4">
                <img src="/images/avatar-1.jpg" alt="Jane Doe"
                     class="w-12 h-12 rounded-full object-cover">
                <div>
                    <h4 class="text-sm font-semibold text-gray-900">Jane Doe</h4>
                    <p class="text-xs text-gray-500">Elegant Linen Shirt • July 10, 2025</p>
                </div>
            </div>

            <!-- Rating Stars -->
            <div class="flex items-center text-yellow-400 text-sm mb-3">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
                <span class="ml-2 text-gray-500 text-xs">(4.5)</span>
            </div>

            <!-- Comment -->
            <p class="text-gray-700 text-sm leading-relaxed line-clamp-4">
                Absolutely love the quality of this shirt. The fabric feels premium and fits perfectly.
                I've already gotten compliments every time I wear it!
            </p>
        </div>
        
        <div class="bg-white/70 backdrop-blur-sm border border-gray-200 rounded-xl p-6 shadow-md hover:shadow-lg transition">
            <div class="flex items-center gap-4 mb-4">
                <img src="/images/avatar-1.jpg" alt="Jane Doe"
                     class="w-12 h-12 rounded-full object-cover">
                <div>
                    <h4 class="text-sm font-semibold text-gray-900">Jane Doe</h4>
                    <p class="text-xs text-gray-500">Elegant Linen Shirt • July 10, 2025</p>
                </div>
            </div>

            <!-- Rating Stars -->
            <div class="flex items-center text-yellow-400 text-sm mb-3">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
                <span class="ml-2 text-gray-500 text-xs">(4.5)</span>
            </div>

            <!-- Comment -->
            <p class="text-gray-700 text-sm leading-relaxed line-clamp-4">
                Absolutely love the quality of this shirt. The fabric feels premium and fits perfectly.
                I've already gotten compliments every time I wear it!
            </p>
        </div>

        <div class="bg-white/70 backdrop-blur-sm border border-gray-200 rounded-xl p-6 shadow-md hover:shadow-lg transition">
            <div class="flex items-center gap-4 mb-4">
                <img src="/images/avatar-1.jpg" alt="Jane Doe"
                     class="w-12 h-12 rounded-full object-cover">
                <div>
                    <h4 class="text-sm font-semibold text-gray-900">Jane Doe</h4>
                    <p class="text-xs text-gray-500">Elegant Linen Shirt • July 10, 2025</p>
                </div>
            </div>

            <!-- Rating Stars -->
            <div class="flex items-center text-yellow-400 text-sm mb-3">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
                <span class="ml-2 text-gray-500 text-xs">(4.5)</span>
            </div>

            <!-- Comment -->
            <p class="text-gray-700 text-sm leading-relaxed line-clamp-4">
                Absolutely love the quality of this shirt. The fabric feels premium and fits perfectly.
                I've already gotten compliments every time I wear it!
            </p>
        </div>

        <div class="bg-white/70 backdrop-blur-sm border border-gray-200 rounded-xl p-6 shadow-md hover:shadow-lg transition">
            <div class="flex items-center gap-4 mb-4">
                <img src="/images/avatar-1.jpg" alt="Jane Doe"
                     class="w-12 h-12 rounded-full object-cover">
                <div>
                    <h4 class="text-sm font-semibold text-gray-900">Jane Doe</h4>
                    <p class="text-xs text-gray-500">Elegant Linen Shirt • July 10, 2025</p>
                </div>
            </div>

            <!-- Rating Stars -->
            <div class="flex items-center text-yellow-400 text-sm mb-3">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
                <span class="ml-2 text-gray-500 text-xs">(4.5)</span>
            </div>

            <!-- Comment -->
            <p class="text-gray-700 text-sm leading-relaxed line-clamp-4">
                Absolutely love the quality of this shirt. The fabric feels premium and fits perfectly.
                I've already gotten compliments every time I wear it!
            </p>
        </div>
    </x-layouts.containers>
    
    {{-- Contact Us --}}
    <x-layouts.jumbotron>
        <h2 class="text-gray-900 text-4xl md:text-5xl font-bold tracking-tight mb-4">
            Have Questions? Get in Touch.
        </h2>
        <p class="max-w-2xl mx-auto text-center text-lg text-gray-600 mb-8">
            Our team is here to help. Whether it's about a product, your order, or our services — don’t hesitate to reach out.
        </p>
        <a href="/" target="_blank" class="inline-flex items-center justify-center px-6 py-3 text-base font-medium text-white bg-green-600 rounded-lg shadow-sm hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-300 transition">
            Contact Us
            <i class="fa-solid fa-paper-plane ms-2 ml-2"></i>
        </a>
    </x-layouts.jumbotron>

    {{-- Footer --}}
    <x-layouts.footer />

    {{-- Order Menu --}}
    <livewire:menu.order />

    {{-- Required Menu --}}
    <livewire:menu.required />
</main>
